<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$success = $_SESSION['users_success'] ?? '';
$error   = $_SESSION['users_error'] ?? '';
unset($_SESSION['users_success'], $_SESSION['users_error']);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* =========================
   DELETE STUDENT ONLY
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_student') {
    $csrfToken = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $csrfToken)) {
        $_SESSION['users_error'] = 'Güvenlik doğrulaması başarısız. Lütfen tekrar deneyin.';
        header('Location: users.php');
        exit();
    }

    $studentId = (int)($_POST['student_id'] ?? 0);

    if ($studentId <= 0) {
        $_SESSION['users_error'] = 'Geçersiz öğrenci seçimi.';
        header('Location: users.php');
        exit();
    }

    try {
        $stmt = $db->prepare("SELECT id, role FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$studentId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || $user['role'] !== 'student') {
            $_SESSION['users_error'] = 'Sadece öğrenci hesapları silinebilir.';
            header('Location: users.php');
            exit();
        }

        $stmt = $db->prepare("DELETE FROM users WHERE id = ? AND role = 'student'");
        $stmt->execute([$studentId]);

        $_SESSION['users_success'] = 'Öğrenci başarıyla silindi.';
        header('Location: users.php');
        exit();

    } catch (PDOException $e) {
        error_log('Delete student error: ' . $e->getMessage());
        $_SESSION['users_error'] = 'Öğrenci silinemedi. Bağlı başvuru kayıtları olabilir.';
        header('Location: users.php');
        exit();
    }
}

/* =========================
   FILTERS
========================= */
$roleFilter   = $_GET['role'] ?? 'all';
$statusFilter = $_GET['status'] ?? 'all';
$search       = trim($_GET['q'] ?? '');

$allowedRoles = ['all', 'admin', 'student', 'company'];
$allowedStatuses = ['all', 'approved', 'pending', 'rejected'];

if (!in_array($roleFilter, $allowedRoles, true)) {
    $roleFilter = 'all';
}

if (!in_array($statusFilter, $allowedStatuses, true)) {
    $statusFilter = 'all';
}

$where = [];
$params = [];

if ($roleFilter !== 'all') {
    $where[] = 'role = ?';
    $params[] = $roleFilter;
}

if ($statusFilter !== 'all') {
    $where[] = 'status = ?';
    $params[] = $statusFilter;
}

if ($search !== '') {
    $where[] = '(fullname LIKE ? OR email LIKE ? OR username LIKE ?)';
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

$sql = "
    SELECT id, fullname, email, username, role, status, created_at
    FROM users
";

if (!empty($where)) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

$sql .= ' ORDER BY id DESC';

$stmt = $db->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalUsers = (int)$db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalStudents = (int)$db->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
$totalCompanies = (int)$db->query("SELECT COUNT(*) FROM users WHERE role='company'")->fetchColumn();
$totalPending = (int)$db->query("SELECT COUNT(*) FROM users WHERE status='pending'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kullanıcılar</title>
    <link rel="stylesheet" href="admin_dashboard.css">

    <style>
        :root{
            --bg:#070A14;
            --bg2:#0B1024;
            --card:rgba(255,255,255,.07);
            --card2:rgba(255,255,255,.045);
            --border:rgba(255,255,255,.12);
            --text:#EAF0FF;
            --muted:rgba(234,240,255,.68);
            --blue:#31A7FF;
            --orange:#FF8A1F;
            --green:#22c55e;
            --red:#ef4444;
            --yellow:#f59e0b;
        }

        body{
            margin:0;
            min-height:100vh;
            background:
                radial-gradient(900px 600px at 20% 15%, rgba(49,167,255,.20), transparent 55%),
                radial-gradient(800px 540px at 90% 20%, rgba(255,138,31,.18), transparent 55%),
                linear-gradient(180deg, var(--bg), var(--bg2));
            color:var(--text);
            font-family:Inter, Arial, sans-serif;
        }

        .container{
            display:flex;
            min-height:100vh;
        }

        .sidebar{
            width:260px;
            padding:24px 18px;
            background:rgba(0,0,0,.28);
            border-right:1px solid var(--border);
            backdrop-filter:blur(14px);
        }

        .sidebar h2{
            margin:0 0 24px;
            color:var(--text);
            font-size:26px;
        }

        .sidebar a{
            display:block;
            color:var(--muted);
            text-decoration:none;
            padding:13px 14px;
            border-radius:14px;
            margin-bottom:8px;
            font-weight:800;
            transition:.2s;
        }

        .sidebar a:hover,
        .sidebar a.active{
            color:#fff;
            background:linear-gradient(135deg, rgba(49,167,255,.18), rgba(255,138,31,.14));
            border:1px solid var(--border);
        }

        .content{
            flex:1;
            padding:28px;
            overflow-x:auto;
        }

        .page-head{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:16px;
            margin-bottom:20px;
        }

        .page-head h1{
            margin:0;
            font-size:32px;
        }

        .cards{
            display:grid;
            grid-template-columns:repeat(4, minmax(0,1fr));
            gap:16px;
            margin-bottom:20px;
        }

        .stat-card,
        .card{
            background:linear-gradient(180deg, var(--card), var(--card2));
            border:1px solid var(--border);
            border-radius:22px;
            box-shadow:0 24px 70px rgba(0,0,0,.30);
        }

        .stat-card{
            padding:20px;
        }

        .stat-card strong{
            display:block;
            font-size:30px;
            margin-bottom:6px;
        }

        .stat-card span{
            color:var(--muted);
            font-weight:700;
        }

        .card{
            padding:20px;
        }

        .card h3{
            margin:0 0 16px;
            font-size:22px;
        }

        .filters{
            display:grid;
            grid-template-columns:2fr 1fr 1fr auto;
            gap:12px;
            margin-bottom:18px;
        }

        .input,
        .select{
            width:100%;
            min-height:46px;
            border-radius:14px;
            border:1px solid var(--border);
            background:rgba(0,0,0,.25);
            color:var(--text);
            padding:0 14px;
            outline:none;
            font-weight:700;
        }

        .select option{
            background:#0B1024;
            color:#fff;
        }

        .input::placeholder{
            color:rgba(234,240,255,.45);
        }

        .btn{
            min-height:42px;
            padding:10px 14px;
            border-radius:13px;
            border:1px solid var(--border);
            color:#fff;
            text-decoration:none;
            font-weight:900;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            cursor:pointer;
            transition:.2s;
        }

        .btn:hover{
            transform:translateY(-1px);
            filter:brightness(1.06);
        }

        .btn-filter{
            background:linear-gradient(135deg, var(--orange), #ff5a00);
            border-color:rgba(255,138,31,.35);
        }

        .btn-reset{
            background:rgba(49,167,255,.12);
            border-color:rgba(49,167,255,.25);
        }

        .btn-delete{
            background:linear-gradient(135deg, #ef4444, #dc2626);
            border:0;
        }

        table{
            width:100%;
            border-collapse:separate;
            border-spacing:0 10px;
            min-width:980px;
        }

        th{
            color:rgba(234,240,255,.62);
            text-align:left;
            font-size:13px;
            padding:0 12px 8px;
        }

        td{
            background:rgba(255,255,255,.055);
            border-top:1px solid rgba(255,255,255,.08);
            border-bottom:1px solid rgba(255,255,255,.08);
            padding:14px 12px;
            color:rgba(234,240,255,.90);
            font-weight:650;
        }

        tr td:first-child{
            border-left:1px solid rgba(255,255,255,.08);
            border-radius:14px 0 0 14px;
        }

        tr td:last-child{
            border-right:1px solid rgba(255,255,255,.08);
            border-radius:0 14px 14px 0;
        }

        .badge{
            display:inline-flex;
            padding:7px 10px;
            border-radius:999px;
            font-size:12px;
            font-weight:900;
            border:1px solid var(--border);
        }

        .badge-role-admin{background:rgba(168,85,247,.14); color:#d8b4fe;}
        .badge-role-student{background:rgba(49,167,255,.14); color:#93c5fd;}
        .badge-role-company{background:rgba(255,138,31,.14); color:#fed7aa;}

        .badge-status-approved{background:rgba(34,197,94,.14); color:#bbf7d0;}
        .badge-status-pending{background:rgba(245,158,11,.14); color:#fde68a;}
        .badge-status-rejected{background:rgba(239,68,68,.14); color:#fecaca;}

        .alert-success-custom,
        .alert-error-custom{
            padding:14px 16px;
            border-radius:14px;
            margin-bottom:18px;
            font-weight:800;
        }

        .alert-success-custom{
            background:rgba(34,197,94,.14);
            border:1px solid rgba(34,197,94,.35);
            color:#bbf7d0;
        }

        .alert-error-custom{
            background:rgba(239,68,68,.14);
            border:1px solid rgba(239,68,68,.35);
            color:#fecaca;
        }

        .empty{
            text-align:center;
            color:var(--muted);
            padding:28px;
            font-weight:900;
        }

        .delete-form{
            margin:0;
        }

        @media(max-width:1100px){
            .cards{
                grid-template-columns:repeat(2, 1fr);
            }

            .filters{
                grid-template-columns:1fr;
            }

            .sidebar{
                width:220px;
            }
        }

        @media(max-width:760px){
            .container{
                flex-direction:column;
            }

            .sidebar{
                width:100%;
                border-right:0;
                border-bottom:1px solid var(--border);
            }

            .content{
                padding:18px;
            }

            .cards{
                grid-template-columns:1fr;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="sidebar">
        <h2>Admin</h2>
        <a href="admin_dashboard.php">Başvurular</a>
        <a href="pending_companies.php">Şirket Onayları</a>
        <a href="companies_manage.php">Şirketler</a>
        <a class="active" href="users.php">Kullanıcılar</a>
        <a href="../auth/logout.php">Çıkış</a>
    </div>

    <div class="content">

        <div class="page-head">
            <h1>Kullanıcılar</h1>
        </div>

        <?php if ($success): ?>
            <div class="alert-success-custom"><?= e($success) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert-error-custom"><?= e($error) ?></div>
        <?php endif; ?>

        <div class="cards">
            <div class="stat-card">
                <strong><?= e($totalUsers) ?></strong>
                <span>Toplam Kullanıcı</span>
            </div>
            <div class="stat-card">
                <strong><?= e($totalStudents) ?></strong>
                <span>Öğrenci</span>
            </div>
            <div class="stat-card">
                <strong><?= e($totalCompanies) ?></strong>
                <span>Şirket</span>
            </div>
            <div class="stat-card">
                <strong><?= e($totalPending) ?></strong>
                <span>Bekleyen</span>
            </div>
        </div>

        <div class="card">
            <h3>Kullanıcı Listesi</h3>

            <form class="filters" method="GET" action="users.php">
                <input class="input" type="text" name="q" value="<?= e($search) ?>" placeholder="Ad, email veya kullanıcı adı ara...">

                <select class="select" name="role">
                    <option value="all" <?= $roleFilter === 'all' ? 'selected' : '' ?>>Tüm Roller</option>
                    <option value="student" <?= $roleFilter === 'student' ? 'selected' : '' ?>>Öğrenci</option>
                    <option value="company" <?= $roleFilter === 'company' ? 'selected' : '' ?>>Şirket</option>
                    <option value="admin" <?= $roleFilter === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>

                <select class="select" name="status">
                    <option value="all" <?= $statusFilter === 'all' ? 'selected' : '' ?>>Tüm Durumlar</option>
                    <option value="approved" <?= $statusFilter === 'approved' ? 'selected' : '' ?>>approved</option>
                    <option value="pending" <?= $statusFilter === 'pending' ? 'selected' : '' ?>>pending</option>
                    <option value="rejected" <?= $statusFilter === 'rejected' ? 'selected' : '' ?>>rejected</option>
                </select>

                <button class="btn btn-filter" type="submit">Filtrele</button>
            </form>

            <a class="btn btn-reset" href="users.php">Filtreyi Temizle</a>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Ad Soyad</th>
                    <th>Email</th>
                    <th>Kullanıcı Adı</th>
                    <th>Rol</th>
                    <th>Durum</th>
                    <th>Kayıt Tarihi</th>
                    <th>İşlem</th>
                </tr>

                <?php if (count($users) > 0): ?>
                    <?php foreach($users as $user): ?>
                        <tr>
                            <td><?= e($user['id']) ?></td>
                            <td><?= e($user['fullname']) ?></td>
                            <td><?= e($user['email']) ?></td>
                            <td><?= e($user['username']) ?></td>
                            <td>
                                <span class="badge badge-role-<?= e($user['role']) ?>">
                                    <?= e($user['role']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-status-<?= e($user['status']) ?>">
                                    <?= e($user['status']) ?>
                                </span>
                            </td>
                            <td><?= e($user['created_at']) ?></td>
                            <td>
                                <?php if ($user['role'] === 'student'): ?>
                                    <form class="delete-form" method="POST" action="users.php"
                                          onsubmit="return confirm('Bu öğrenciyi silmek istediğine emin misin? Bu işlem geri alınamaz.');">
                                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                        <input type="hidden" name="action" value="delete_student">
                                        <input type="hidden" name="student_id" value="<?= e($user['id']) ?>">
                                        <button class="btn btn-delete" type="submit">Öğrenciyi Sil</button>
                                    </form>
                                <?php else: ?>
                                    <span style="color:rgba(234,240,255,.45);font-weight:800;">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="empty">Sonuç bulunamadı.</td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>

    </div>
</div>
</body>
</html>
