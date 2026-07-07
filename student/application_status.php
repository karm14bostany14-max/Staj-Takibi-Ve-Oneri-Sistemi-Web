<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'student') {
    header('Location: ../auth/login.php');
    exit();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$user_id = $_SESSION['user_id'];
$stmt = $db->prepare("SELECT * FROM applications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Başvuru Durumum</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="companies.css">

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

    .header{
        background:rgba(0,0,0,.25);
        border-bottom:1px solid var(--border);
        backdrop-filter:blur(14px);
    }

    .container{
        width:min(1180px, calc(100% - 36px));
        margin:0 auto;
    }

    .nav{
        min-height:78px;
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:20px;
    }

    .brand{
        text-decoration:none;
        color:var(--text);
        font-size:24px;
        font-weight:900;
    }

    .brand__text b{
        color:var(--orange);
    }

    .menu{
        display:flex;
        align-items:center;
        gap:10px;
        flex-wrap:wrap;
    }

    .menu__link{
        color:var(--muted);
        text-decoration:none;
        padding:11px 13px;
        border-radius:14px;
        font-weight:800;
        transition:.2s;
    }

    .menu__link:hover,
    .menu__link.active{
        color:#fff;
        background:linear-gradient(135deg, rgba(49,167,255,.18), rgba(255,138,31,.14));
        border:1px solid var(--border);
    }

    .main{
        padding:34px 0;
    }

    .page-head{
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:16px;
        margin-bottom:20px;
    }

    .title{
        margin:0;
        font-size:36px;
        font-weight:900;
    }

    .badge{
        display:inline-flex;
        padding:9px 13px;
        border-radius:999px;
        font-size:13px;
        font-weight:900;
        border:1px solid var(--border);
    }

    .badge-page{
        background:rgba(49,167,255,.14);
        color:#93c5fd;
        border-color:rgba(49,167,255,.25);
    }

    .badge-status-approved,
    .badge-status-kabul{
        background:rgba(34,197,94,.14);
        color:#bbf7d0;
    }

    .badge-status-rejected,
    .badge-status-red{
        background:rgba(239,68,68,.14);
        color:#fecaca;
    }

    .badge-status-pending,
    .badge-status-beklemede{
        background:rgba(245,158,11,.14);
        color:#fde68a;
    }

    .card{
        background:linear-gradient(180deg, var(--card), var(--card2));
        border:1px solid var(--border);
        border-radius:22px;
        box-shadow:0 24px 70px rgba(0,0,0,.30);
        padding:22px;
        overflow:hidden;
    }

    .card__top{
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:14px;
        margin-bottom:18px;
    }

    .card__title{
        margin:0;
        font-size:22px;
        font-weight:900;
    }

    .table-wrapper{
        width:100%;
        overflow-x:auto;
        padding-bottom:6px;
    }

    table{
        width:100%;
        border-collapse:separate;
        border-spacing:0 10px;
        min-width:1250px;
    }

    th{
        color:rgba(234,240,255,.62);
        text-align:left;
        font-size:13px;
        padding:0 12px 8px;
        white-space:nowrap;
    }

    td{
        background:rgba(255,255,255,.055);
        border-top:1px solid rgba(255,255,255,.08);
        border-bottom:1px solid rgba(255,255,255,.08);
        padding:14px 12px;
        color:rgba(234,240,255,.90);
        font-weight:650;
        vertical-align:middle;
        white-space:nowrap;
    }

    tr td:first-child{
        border-left:1px solid rgba(255,255,255,.08);
        border-radius:14px 0 0 14px;
    }

    tr td:last-child{
        border-right:1px solid rgba(255,255,255,.08);
        border-radius:0 14px 14px 0;
    }

    .btn{
        min-height:38px;
        padding:9px 13px;
        border-radius:13px;
        border:1px solid rgba(49,167,255,.30);
        color:#bfdbfe;
        text-decoration:none;
        font-weight:900;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        cursor:pointer;
        transition:.2s;
        background:rgba(49,167,255,.14);
    }

    .btn:hover{
        transform:translateY(-1px);
        filter:brightness(1.06);
    }

    .muted{
        color:rgba(234,240,255,.45);
        font-weight:800;
    }

    .empty-msg{
        padding:20px;
        border-radius:16px;
        background:rgba(255,255,255,.055);
        border:1px solid rgba(255,255,255,.08);
        color:var(--muted);
        font-weight:900;
        text-align:center;
        margin:0;
    }

    @media(max-width:780px){
        .nav{
            align-items:flex-start;
            flex-direction:column;
            padding:18px 0;
        }

        .page-head{
            align-items:flex-start;
            flex-direction:column;
        }

        .title{
            font-size:30px;
        }
    }
</style>
</head>

<body>

<header class="header">
  <div class="container nav">
    <a class="brand" href="../index.php">
        <span class="brand__text">Staj <b>Pusulası</b></span>
    </a>

    <nav class="menu">
      <a class="menu__link" href="companies.php">Şirketler</a>
      <a class="menu__link active" href="application_status.php">Başvuru Durumum</a>
      <a class="menu__link" href="profile.php">Profilim</a>
      <a class="menu__link" href="../auth/logout.php">Çıkış</a>
    </nav>
  </div>
</header>

<main class="main">
<div class="container">

    <div class="page-head">
        <h1 class="title">Başvuru Durumum</h1>
        <span class="badge badge-page">Başvurularım</span>
    </div>

    <div class="card">

        <div class="card__top">
            <h2 class="card__title">Gönderilen Başvurular</h2>
        </div>

        <?php if (count($applications) > 0): ?>

            <div class="table-wrapper">
                <table>
                    <tr>
                        <th>Şirket</th>
                        <th>Ad Soyad</th>
                        <th>Email</th>
                        <th>Telefon</th>
                        <th>Üniversite</th>
                        <th>Bölüm</th>
                        <th>Sınıf</th>
                        <th>Staj</th>
                        <th>Başlangıç</th>
                        <th>Bitiş</th>
                        <th>CV</th>
                        <th>Durum</th>
                        <th>Tarih</th>
                    </tr>

                    <?php foreach ($applications as $row): ?>
                        <tr>
                            <td><?= e($row['company_name']) ?></td>
                            <td><?= e($row['fullname']) ?></td>
                            <td><?= e($row['email']) ?></td>
                            <td><?= e($row['phone']) ?></td>
                            <td><?= e($row['university']) ?></td>
                            <td><?= e($row['department']) ?></td>
                            <td><?= e($row['class_year']) ?></td>
                            <td><?= e($row['internship_type']) ?></td>
                            <td><?= e($row['internship_start']) ?></td>
                            <td><?= e($row['internship_end']) ?></td>
                            <td>
                                <?php if (!empty($row['cv_path'])): ?>
                                    <a class="btn" target="_blank" href="../<?= e($row['cv_path']) ?>">PDF</a>
                                <?php else: ?>
                                    <span class="muted">Yok</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row['status'] === 'Kabul Edildi'): ?>
                                    <span class="badge badge-status-kabul">Kabul Edildi</span>
                                <?php elseif ($row['status'] === 'Reddedildi'): ?>
                                    <span class="badge badge-status-red">Reddedildi</span>
                                <?php else: ?>
                                    <span class="badge badge-status-beklemede"><?= e($row['status']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?= e($row['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>

        <?php else: ?>

            <p class="empty-msg">Henüz hiçbir şirkete başvurmadınız.</p>

        <?php endif; ?>

    </div>
</div>
</main>

</body>
</html>