<?php
session_start();
require '../config/db.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'student') {
    echo json_encode(['ok' => false, 'message' => 'Giriş yapmalısın']);
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'list') {
    $city = trim($_GET['city'] ?? '');
    $dept = trim($_GET['department'] ?? '');

    $sql = "SELECT * FROM companies WHERE status = 'approved' AND location LIKE ?";
    $params = ["%$city%"];

    if ($dept !== '') {
        $sql .= " AND (field LIKE ? OR description LIKE ?)";
        $params[] = "%$dept%";
        $params[] = "%$dept%";
    }

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    echo json_encode(['ok' => true, 'companies' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
    exit;
}

if ($action === 'apply') {
    try {
        $user_id = $_SESSION['user_id'];
        $username = $_SESSION['username'];
        $fullname = $_SESSION['fullname'];
        $email = $_SESSION['email'];

        $company_id = (int)($_POST['company_id'] ?? 0);
        $phone = trim($_POST['phone'] ?? '');
        $identity_no = trim($_POST['identity_no'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $university = trim($_POST['university'] ?? '');
        $department = trim($_POST['department'] ?? '');
        $class_year = trim($_POST['class_year'] ?? '');
        $internship_type = trim($_POST['internship_type'] ?? '');
        $start = trim($_POST['internship_start'] ?? '');
        $end = trim($_POST['internship_end'] ?? '');
        $notes = trim($_POST['notes'] ?? '');

        if (!$company_id || $phone === '' || $identity_no === '' || $city === '' || $address === '' || $university === '' || $department === '' || $class_year === '' || $internship_type === '' || $start === '' || $end === '') {
            echo json_encode(['ok' => false, 'message' => 'Zorunlu alanları doldurun']);
            exit;
        }

        $stmt = $db->prepare("SELECT company_name FROM companies WHERE id = ? AND status = 'approved'");
        $stmt->execute([$company_id]);
        $company = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$company) {
            echo json_encode(['ok' => false, 'message' => 'Şirket bulunamadı veya onaylı değil']);
            exit;
        }

        $check = $db->prepare('SELECT id FROM applications WHERE user_id = ? AND company_id = ? LIMIT 1');
        $check->execute([$user_id, $company_id]);
        if ($check->fetch()) {
            echo json_encode(['ok' => false, 'message' => 'Bu şirkete daha önce başvurdunuz']);
            exit;
        }

        if (!isset($_FILES['cv']) || $_FILES['cv']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['ok' => false, 'message' => 'CV gerekli']);
            exit;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES['cv']['tmp_name']);
        if ($mime !== 'application/pdf') {
            echo json_encode(['ok' => false, 'message' => 'Sadece PDF kabul edilir']);
            exit;
        }

        if ($_FILES['cv']['size'] > 5 * 1024 * 1024) {
            echo json_encode(['ok' => false, 'message' => 'CV en fazla 5MB olabilir']);
            exit;
        }

        $uploadDir = '../uploads/cvs/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $safeName = 'cv_' . $user_id . '_' . time() . '.pdf';
        $serverPath = $uploadDir . $safeName;
        $dbPath = 'uploads/cvs/' . $safeName;

        if (!move_uploaded_file($_FILES['cv']['tmp_name'], $serverPath)) {
            echo json_encode(['ok' => false, 'message' => 'CV yüklenemedi']);
            exit;
        }

        $stmt = $db->prepare("INSERT INTO applications (
            user_id, username, fullname, email, company_id, company_name,
            phone, identity_no, city, address, university, department, class_year,
            internship_type, internship_start, internship_end, cv_path, notes, status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Beklemede')");

        $stmt->execute([
            $user_id, $username, $fullname, $email, $company_id, $company['company_name'],
            $phone, $identity_no, $city, $address, $university, $department, $class_year,
            $internship_type, $start, $end, $dbPath, $notes
        ]);

        echo json_encode(['ok' => true, 'message' => 'Başvuru başarılı']);
    } catch (Exception $e) {
        echo json_encode(['ok' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

echo json_encode(['ok' => false, 'message' => 'Geçersiz işlem']);
