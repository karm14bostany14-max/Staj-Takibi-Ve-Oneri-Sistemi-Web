<?php
session_start();
require '../config/db.php';

function redirectLogin(): void {
    header('Location: login.php');
    exit();
}

function setLoginError(string $message, string $username = ''): void {
    $_SESSION['login_error'] = $message;
    $_SESSION['login_old_username'] = $username;
    redirectLogin();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectLogin();
}

$csrfToken = $_POST['csrf_token'] ?? '';
if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $csrfToken)
) {
    setLoginError('Güvenlik doğrulaması başarısız. Lütfen tekrar deneyin.');
}
unset($_SESSION['csrf_token']);

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    setLoginError('Kullanıcı adı ve şifre gereklidir.', $username);
}

if (mb_strlen($username) > 50) {
    setLoginError('Kullanıcı adı çok uzun.', '');
}

try {
    $stmt = $db->prepare('
        SELECT id, fullname, email, username, password, role, status
        FROM users
        WHERE username = ?
        LIMIT 1
    ');
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password'])) {
        setLoginError('Kullanıcı adı veya şifre yanlış.', $username);
    }

    if (($user['status'] ?? 'approved') !== 'approved') {
        setLoginError('Hesabınız henüz admin tarafından onaylanmadı.', $username);
    }

    session_regenerate_id(true);

    $_SESSION['user_id']  = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['fullname'] = $user['fullname'];
    $_SESSION['email']    = $user['email'];
    $_SESSION['role']     = $user['role'];

    if ($user['role'] === 'admin') {
        header('Location: ../admin/admin_dashboard.php');
        exit();
    }

    if ($user['role'] === 'company') {
        header('Location: ../company/company_dashboard.php');
        exit();
    }

    header('Location:/student/companies.php');
    exit();

} catch (PDOException $e) {
    error_log('Login error: ' . $e->getMessage());
    setLoginError('Beklenmeyen bir hata oluştu. Lütfen daha sonra tekrar deneyiniz.', $username);
}
