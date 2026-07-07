<?php
session_start();
require '../config/db.php';

function redirectCompanyRegister(): void {
    header('Location: company_register.php');
    exit();
}

function setCompanyRegisterError(string $message, array $old = []): void {
    $_SESSION['company_register_error'] = $message;
    $_SESSION['company_register_old'] = [
        'company_name' => $old['company_name'] ?? '',
        'fullname'     => $old['fullname'] ?? '',
        'email'        => $old['email'] ?? '',
        'username'     => $old['username'] ?? '',
        'field'        => $old['field'] ?? '',
        'location'     => $old['location'] ?? '',
        'description'  => $old['description'] ?? '',
    ];
    redirectCompanyRegister();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectCompanyRegister();
}

$csrfToken = $_POST['csrf_token'] ?? '';
if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $csrfToken)
) {
    setCompanyRegisterError('Güvenlik doğrulaması başarısız. Lütfen tekrar deneyin.');
}
unset($_SESSION['csrf_token']);

$company_name = trim($_POST['company_name'] ?? '');
$fullname     = trim($_POST['fullname'] ?? '');
$email        = trim($_POST['email'] ?? '');
$username     = trim($_POST['username'] ?? '');
$passwordRaw  = $_POST['password'] ?? '';
$field        = trim($_POST['field'] ?? '');
$location     = trim($_POST['location'] ?? '');
$description  = trim($_POST['description'] ?? '');

$old = [
    'company_name' => $company_name,
    'fullname'     => $fullname,
    'email'        => $email,
    'username'     => $username,
    'field'        => $field,
    'location'     => $location,
    'description'  => $description,
];

if ($company_name === '' || $fullname === '' || $email === '' || $username === '' || $passwordRaw === '' || $field === '' || $location === '') {
    setCompanyRegisterError('Lütfen tüm zorunlu alanları doldurunuz.', $old);
}

if (
    mb_strlen($company_name) > 150 ||
    mb_strlen($fullname) > 100 ||
    mb_strlen($email) > 120 ||
    mb_strlen($username) > 50 ||
    mb_strlen($field) > 120 ||
    mb_strlen($location) > 150 ||
    mb_strlen($description) > 1000
) {
    setCompanyRegisterError('Girdiğiniz bilgiler izin verilen uzunluğu aşıyor.', $old);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    setCompanyRegisterError('Lütfen geçerli bir email adresi giriniz.', $old);
}

if (!preg_match('/^[a-zA-Z0-9_\.]{3,50}$/', $username)) {
    setCompanyRegisterError('Kullanıcı adı 3-50 karakter olmalı ve sadece harf, rakam, nokta veya alt çizgi içermelidir.', $old);
}

if (strlen($passwordRaw) < 6) {
    setCompanyRegisterError('Şifre en az 6 karakter olmalıdır.', $old);
}

try {
    $check = $db->prepare('SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1');
    $check->execute([$email, $username]);

    if ($check->fetch(PDO::FETCH_ASSOC)) {
        setCompanyRegisterError('Bu email veya kullanıcı adı zaten kullanılmaktadır.', $old);
    }

    $db->beginTransaction();

    $password = password_hash($passwordRaw, PASSWORD_DEFAULT);

    $stmt = $db->prepare("
        INSERT INTO users
        (fullname, email, username, password, role, status)
        VALUES (?, ?, ?, ?, 'company', 'pending')
    ");

    $stmt->execute([
        $fullname,
        $email,
        $username,
        $password
    ]);

    $user_id = $db->lastInsertId();

    $stmt = $db->prepare("
        INSERT INTO companies
        (user_id, company_name, field, location, description, status)
        VALUES (?, ?, ?, ?, ?, 'pending')
    ");

    $stmt->execute([
        $user_id,
        $company_name,
        $field,
        $location,
        $description
    ]);

    $db->commit();

    $_SESSION['company_register_success'] = 'Şirket kaydınız başarıyla alındı. Admin onayından sonra giriş yapabilirsiniz.';
    unset($_SESSION['company_register_old']);

    redirectCompanyRegister();

} catch (PDOException $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }

    error_log('Company register error: ' . $e->getMessage());

    setCompanyRegisterError('Beklenmeyen bir hata oluştu. Lütfen daha sonra tekrar deneyiniz.', $old);
}
