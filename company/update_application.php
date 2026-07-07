<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'company') {
    header('Location: ../auth/login.php');
    exit();
}

$application_id = (int)($_GET['id'] ?? 0);
$action = $_GET['action'] ?? '';

if ($application_id <= 0) {
    $_SESSION['alert'] = 'Geçersiz başvuru.';
    $_SESSION['alert_type'] = 'error';
    header('Location: company_dashboard.php');
    exit();
}

if ($action === 'accept') {
    $status = 'Kabul Edildi';
    $message = 'Başvuru başarıyla kabul edildi.';
} elseif ($action === 'reject') {
    $status = 'Reddedildi';
    $message = 'Başvuru başarıyla reddedildi.';
} else {
    $_SESSION['alert'] = 'Geçersiz işlem.';
    $_SESSION['alert_type'] = 'error';
    header('Location: company_dashboard.php');
    exit();
}

$stmt = $db->prepare("SELECT id FROM companies WHERE user_id = ? LIMIT 1");
$stmt->execute([$_SESSION['user_id']]);
$company = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$company) {
    $_SESSION['alert'] = 'Şirket bulunamadı.';
    $_SESSION['alert_type'] = 'error';
    header('Location: company_dashboard.php');
    exit();
}

$stmt = $db->prepare("
    SELECT id 
    FROM applications 
    WHERE id = ? AND company_id = ?
    LIMIT 1
");
$stmt->execute([$application_id, $company['id']]);
$application = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$application) {
    $_SESSION['alert'] = 'Bu başvuru size ait değil veya bulunamadı.';
    $_SESSION['alert_type'] = 'error';
    header('Location: company_dashboard.php');
    exit();
}

$stmt = $db->prepare("
    UPDATE applications
    SET status = ?
    WHERE id = ? AND company_id = ?
");
$stmt->execute([$status, $application_id, $company['id']]);

$_SESSION['alert'] = $message;
$_SESSION['alert_type'] = 'success';

header('Location: company_dashboard.php');
exit();