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

/* =========================
   APPROVE / REJECT COMPANY
========================= */
if (isset($_GET['action'], $_GET['id'])) {

    $company_id = (int)$_GET['id'];
    $action = $_GET['action'];

    if ($action === 'approve') {
        $status = 'approved';
    } elseif ($action === 'reject') {
        $status = 'rejected';
    } else {
        die('Geçersiz işlem.');
    }

    /* الشركة من جدول companies */
    $stmt = $db->prepare("
        SELECT id, user_id
        FROM companies
        WHERE id = ?
        LIMIT 1
    ");
    $stmt->execute([$company_id]);
    $company = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$company) {
        die('Şirket bulunamadı.');
    }

    $user_id = $company['user_id'];

    /* تحديث جدول companies */
    $stmt = $db->prepare("
        UPDATE companies
        SET status = ?
        WHERE id = ?
    ");
    $stmt->execute([$status, $company_id]);

    /* تحديث جدول users المرتبط بالشركة */
    if (!empty($user_id)) {
        $stmt = $db->prepare("
            UPDATE users
            SET status = ?
            WHERE id = ? AND role = 'company'
        ");
        $stmt->execute([$status, $user_id]);
    }

    header('Location: pending_companies.php');
    exit();
}

/* =========================
   GET PENDING COMPANIES
========================= */
$stmt = $db->query("
    SELECT 
        c.id,
        c.company_name,
        c.field,
        c.location,
        c.description,
        c.status,
        c.created_at,
        c.user_id,
        u.email,
        u.username,
        u.status AS user_status
    FROM companies c
    LEFT JOIN users u ON u.id = c.user_id
    WHERE c.status = 'pending'
       OR u.status = 'pending'
    ORDER BY c.id DESC
");

$companies = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Şirket Onayları</title>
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

        .card{
            background:linear-gradient(180deg, var(--card), var(--card2));
            border:1px solid var(--border);
            border-radius:22px;
            box-shadow:0 24px 70px rgba(0,0,0,.30);
            padding:20px;
        }

        .card h3{
            margin:0 0 16px;
            font-size:22px;
        }

        table{
            width:100%;
            border-collapse:separate;
            border-spacing:0 10px;
            min-width:1180px;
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
            vertical-align:middle;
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

        .badge-status-approved{
            background:rgba(34,197,94,.14);
            color:#bbf7d0;
        }

        .badge-status-pending{
            background:rgba(245,158,11,.14);
            color:#fde68a;
        }

        .badge-status-rejected{
            background:rgba(239,68,68,.14);
            color:#fecaca;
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
            margin:3px;
        }

        .btn:hover{
            transform:translateY(-1px);
            filter:brightness(1.06);
        }

        .accept{
            background:linear-gradient(135deg, var(--green), #16a34a);
            border-color:rgba(34,197,94,.35);
        }

        .reject{
            background:linear-gradient(135deg, #ef4444, #dc2626);
            border-color:rgba(239,68,68,.35);
        }

        .desc-cell{
            max-width:260px;
            line-height:1.5;
            color:rgba(234,240,255,.78);
        }

        .empty{
            text-align:center;
            color:var(--muted);
            padding:28px;
            font-weight:900;
        }

        @media(max-width:1100px){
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
        }
    </style>
</head>

<body>

<div class="container">

    <div class="sidebar">
        <h2>Admin</h2>
        <a href="admin_dashboard.php">Başvurular</a>
        <a class="active" href="pending_companies.php">Şirket Onayları</a>
        <a href="companies_manage.php">Şirketler</a>
        <a href="users.php">Kullanıcılar</a>
        <a href="../auth/logout.php">Çıkış</a>
    </div>

    <div class="content">

        <div class="page-head">
            <h1>Şirket Onayları</h1>
        </div>

        <div class="card">

            <h3>Onay Bekleyen Şirketler</h3>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Şirket</th>
                    <th>Kullanıcı</th>
                    <th>Email</th>
                    <th>Alan</th>
                    <th>Konum</th>
                    <th>Şirket Durumu</th>
                    <th>Kullanıcı Durumu</th>
                    <th>Açıklama</th>
                    <th>İşlem</th>
                </tr>

                <?php if (count($companies) > 0): ?>

                    <?php foreach ($companies as $c): ?>

                        <tr>
                            <td><?= e($c['id']) ?></td>

                            <td><?= e($c['company_name']) ?></td>

                            <td><?= e($c['username'] ?? '-') ?></td>

                            <td><?= e($c['email'] ?? '-') ?></td>

                            <td><?= e($c['field']) ?></td>

                            <td><?= e($c['location']) ?></td>

                            <td>
                                <span class="badge badge-status-<?= e($c['status']) ?>">
                                    <?= e($c['status']) ?>
                                </span>
                            </td>

                            <td>
                                <span class="badge badge-status-<?= e($c['user_status'] ?? 'pending') ?>">
                                    <?= e($c['user_status'] ?? '-') ?>
                                </span>
                            </td>

                            <td class="desc-cell"><?= e($c['description']) ?></td>

                            <td>
                                <a 
                                    class="btn accept"
                                    href="pending_companies.php?action=approve&id=<?= e($c['id']) ?>"
                                >
                                    Onayla
                                </a>

                                <a 
                                    class="btn reject"
                                    href="pending_companies.php?action=reject&id=<?= e($c['id']) ?>"
                                    onclick="return confirm('Bu şirketi reddetmek istediğine emin misin?');"
                                >
                                    Reddet
                                </a>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="10" class="empty">Onay bekleyen şirket yok.</td>
                    </tr>

                <?php endif; ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>