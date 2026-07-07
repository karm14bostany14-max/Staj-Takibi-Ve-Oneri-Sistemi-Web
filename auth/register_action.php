<?php
session_start();
require '../config/db.php';

function redirectRegister(): void {
    header('Location: register.php');
    exit();
}

function setRegisterError(string $message, array $old = []): void {
    $_SESSION['register_error'] = $message;
    $_SESSION['register_old'] = [
        'fullname' => $old['fullname'] ?? '',
        'email'    => $old['email'] ?? '',
        'username' => $old['username'] ?? '',
    ];
    redirectRegister();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectRegister();
}

$csrfToken = $_POST['csrf_token'] ?? '';
if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $csrfToken)
) {
    setRegisterError('Güvenlik doğrulaması başarısız. Lütfen tekrar deneyin.');
}
unset($_SESSION['csrf_token']);

$fullname    = trim($_POST['fullname'] ?? '');
$email       = trim($_POST['email'] ?? '');
$username    = trim($_POST['username'] ?? '');
$passwordRaw = $_POST['password'] ?? '';

$old = [
    'fullname' => $fullname,
    'email'    => $email,
    'username' => $username,
];

if ($fullname === '' || $email === '' || $username === '' || $passwordRaw === '') {
    setRegisterError('Lütfen tüm alanları doldurun.', $old);
}

if (mb_strlen($fullname) > 100 || mb_strlen($email) > 120 || mb_strlen($username) > 50) {
    setRegisterError('Girdiğiniz bilgiler izin verilen uzunluğu aşıyor.', $old);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    setRegisterError('Geçerli bir e-posta adresi giriniz.', $old);
}

if (!preg_match('/^[a-zA-Z0-9_\.]{3,50}$/', $username)) {
    setRegisterError('Kullanıcı adı 3-50 karakter olmalı ve sadece harf, rakam, nokta veya alt çizgi içermelidir.', $old);
}

if (strlen($passwordRaw) < 6) {
    setRegisterError('Şifre en az 6 karakter olmalıdır.', $old);
}

$password = password_hash($passwordRaw, PASSWORD_DEFAULT);

try {
    $check = $db->prepare('SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1');
    $check->execute([$email, $username]);

    if ($check->fetch(PDO::FETCH_ASSOC)) {
        setRegisterError('Bu email veya kullanıcı adı zaten kayıtlı.', $old);
    }

    $stmt = $db->prepare("
        INSERT INTO users
        (fullname, email, username, password, role, status)
        VALUES (?, ?, ?, ?, 'student', 'approved')
    ");

    $stmt->execute([
        $fullname,
        $email,
        $username,
        $password
    ]);

    $_SESSION['register_success'] = 'Kayıt başarılı. Şimdi giriş yapabilirsiniz.';
    unset($_SESSION['register_old']);

    redirectRegister();

} catch (PDOException $e) {
    error_log('Register error: ' . $e->getMessage());
    setRegisterError('Beklenmeyen bir hata oluştu. Lütfen daha sonra tekrar deneyiniz.', $old);
}
