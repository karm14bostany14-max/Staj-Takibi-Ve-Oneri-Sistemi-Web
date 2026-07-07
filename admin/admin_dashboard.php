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

$users = $db->query('SELECT COUNT(*) FROM users')->fetchColumn();
$companies = $db->query('SELECT COUNT(*) FROM companies')->fetchColumn();
$pendingCompanies = $db->query("SELECT COUNT(*) FROM companies WHERE status='pending'")->fetchColumn();
$applications = $db->query('SELECT COUNT(*) FROM applications')->fetchColumn();
$apps = $db->query('SELECT * FROM applications ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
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

        .stat-card strong,
        .stat{
            display:block;
            font-size:30px;
            margin-bottom:6px;
            font-weight:900;
            color:#fff;
        }

        .stat-card span,
        .stat-card p{
            color:var(--muted);
            font-weight:700;
            margin:0;
        }

        .card{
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

        .empty{
            text-align:center;
            color:var(--muted);
            padding:28px;
            font-weight:900;
        }

        @media(max-width:1100px){
            .cards{
                grid-template-columns:repeat(2, 1fr);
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
        <a class="active" href="admin_dashboard.php">Başvurular</a>
        <a href="pending_companies.php">Şirket Onayları</a>
        <a href="companies_manage.php">Şirketler</a>
        <a href="users.php">Kullanıcılar</a>
        <a href="../auth/logout.php">Çıkış</a>
    </div>

    <div class="content">

        <div class="page-head">
            <h1>Yönetim Paneli</h1>
        </div>

        <div class="cards">
            <div class="stat-card">
                <strong><?= e($users) ?></strong>
                <span>Kullanıcı</span>
            </div>

            <div class="stat-card">
                <strong><?= e($companies) ?></strong>
                <span>Şirket</span>
            </div>

            <div class="stat-card">
                <strong><?= e($pendingCompanies) ?></strong>
                <span>Onay Bekleyen Şirket</span>
            </div>

            <div class="stat-card">
                <strong><?= e($applications) ?></strong>
                <span>Başvuru</span>
            </div>
        </div>

        <div class="card">
            <h3>Tüm Başvurular</h3>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Öğrenci</th>
                    <th>Şirket</th>
                    <th>Bölüm</th>
                    <th>Staj</th>
                    <th>Durum</th>
                    <th>Tarih</th>
                </tr>

                <?php if (count($apps) > 0): ?>
                    <?php foreach($apps as $a): ?>
                        <tr>
                            <td><?= e($a['id']) ?></td>
                            <td><?= e($a['fullname']) ?></td>
                            <td><?= e($a['company_name']) ?></td>
                            <td><?= e($a['department']) ?></td>
                            <td><?= e($a['internship_type']) ?></td>
                            <td>
                                <span class="badge badge-status-<?= e($a['status']) ?>">
                                    <?= e($a['status']) ?>
                                </span>
                            </td>
                            <td><?= e($a['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="empty">Başvuru bulunamadı.</td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>

    </div>
</div>
</body>
</html>