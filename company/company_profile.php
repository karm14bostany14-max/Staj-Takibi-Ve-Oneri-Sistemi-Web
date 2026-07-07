<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'company') {
    header('Location: ../auth/login.php');
    exit();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$stmt = $db->prepare("SELECT * FROM companies WHERE user_id=? LIMIT 1");
$stmt->execute([$_SESSION['user_id']]);
$company = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$company) {
    die('Şirket kaydı bulunamadı.');
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_name = trim($_POST['company_name']);
    $field = trim($_POST['field']);
    $location = trim($_POST['location']);
    $description = trim($_POST['description']);

    try {
        $stmt = $db->prepare("
            UPDATE companies
            SET company_name=?, field=?, location=?, description=?
            WHERE id=? AND user_id=?
        ");
        $stmt->execute([
            $company_name,
            $field,
            $location,
            $description,
            $company['id'],
            $_SESSION['user_id']
        ]);

        $success = 'Şirket bilgileri başarıyla güncellendi.';

        $stmt = $db->prepare("SELECT * FROM companies WHERE user_id=? LIMIT 1");
        $stmt->execute([$_SESSION['user_id']]);
        $company = $stmt->fetch(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        $error = 'Güncelleme sırasında hata oluştu.';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Şirket Bilgileri</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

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

        .layout{
            display:flex;
            min-height:100vh;
        }

        .sidebar{
            width:260px;
            padding:24px 18px;
            background:rgba(0,0,0,.28);
            border-right:1px solid var(--border);
            backdrop-filter:blur(14px);
            box-sizing:border-box;
        }

        .sidebar h2,
        .sidebar h4{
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

        main{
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

        .top-badge{
            display:inline-flex;
            padding:9px 13px;
            border-radius:999px;
            font-size:13px;
            font-weight:900;
            background:rgba(255,138,31,.14);
            color:#fed7aa;
            border:1px solid rgba(255,138,31,.25);
        }

        .grid{
            display:grid;
            grid-template-columns:5fr 7fr;
            gap:20px;
        }

        .card{
            background:linear-gradient(180deg, var(--card), var(--card2));
            border:1px solid var(--border);
            border-radius:22px;
            box-shadow:0 24px 70px rgba(0,0,0,.30);
            padding:20px;
            height:fit-content;
        }

        .card h3{
            margin:0 0 16px;
            font-size:22px;
        }

        .info-title{
            font-size:24px;
            margin:0 0 18px;
            color:#fff;
        }

        .info-row{
            margin-bottom:14px;
            color:rgba(234,240,255,.86);
            font-weight:650;
            line-height:1.6;
        }

        .info-row b{
            color:#fff;
        }

        .description-box{
            margin-top:18px;
            padding:15px;
            border-radius:16px;
            background:rgba(0,0,0,.20);
            border:1px solid rgba(255,255,255,.08);
            color:rgba(234,240,255,.72);
            line-height:1.7;
            font-weight:650;
        }

        label{
            display:block;
            margin-bottom:8px;
            color:var(--muted);
            font-weight:800;
            font-size:14px;
        }

        .form-group{
            margin-bottom:15px;
        }

        input,
        textarea{
            width:100%;
            min-height:46px;
            border-radius:14px;
            border:1px solid var(--border);
            background:rgba(0,0,0,.25);
            color:var(--text);
            padding:0 14px;
            outline:none;
            font-weight:700;
            box-sizing:border-box;
        }

        textarea{
            min-height:130px;
            resize:vertical;
            padding:14px;
            line-height:1.6;
        }

        input:focus,
        textarea:focus{
            border-color:rgba(49,167,255,.45);
            box-shadow:0 0 0 4px rgba(49,167,255,.10);
        }

        .btn{
            min-height:42px;
            padding:10px 16px;
            border-radius:13px;
            border:1px solid rgba(255,138,31,.35);
            color:#fff;
            text-decoration:none;
            font-weight:900;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            cursor:pointer;
            transition:.2s;
            background:linear-gradient(135deg, var(--orange), #ff5a00);
        }

        .btn:hover{
            transform:translateY(-1px);
            filter:brightness(1.06);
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

        @media(max-width:1000px){
            .grid{
                grid-template-columns:1fr;
            }
        }

        @media(max-width:768px){
            .layout{
                flex-direction:column;
            }

            .sidebar{
                width:100%;
                border-right:0;
                border-bottom:1px solid var(--border);
            }

            main{
                padding:18px;
            }

            .page-head{
                align-items:flex-start;
                flex-direction:column;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <?php include 'company_sidebar.php'; ?>

    <main>

        <div class="page-head">
            <h1>Şirket Bilgileri</h1>
            <span class="top-badge">Profil</span>
        </div>

        <?php if ($success): ?>
            <div class="alert-success-custom"><?= e($success) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert-error-custom"><?= e($error) ?></div>
        <?php endif; ?>

        <div class="grid">

            <div class="card">
                <h3>Mevcut Bilgiler</h3>

                <h4 class="info-title"><?= e($company['company_name']) ?></h4>

                <div class="info-row">
                    <b>Alan:</b> <?= e($company['field']) ?>
                </div>

                <div class="info-row">
                    <b>Konum:</b> <?= e($company['location']) ?>
                </div>

                <div class="info-row">
                    <b>Durum:</b>
                    <span class="badge badge-status-<?= e($company['status']) ?>">
                        <?= e($company['status']) ?>
                    </span>
                </div>

                <div class="description-box">
                    <?= nl2br(e($company['description'])) ?>
                </div>
            </div>

            <div class="card">
                <h3>Bilgileri Düzenle</h3>

                <form method="POST">

                    <div class="form-group">
                        <label>Şirket Adı</label>
                        <input type="text" name="company_name" required
                               value="<?= e($company['company_name']) ?>">
                    </div>

                    <div class="form-group">
                        <label>Alan</label>
                        <input type="text" name="field"
                               value="<?= e($company['field']) ?>">
                    </div>

                    <div class="form-group">
                        <label>Konum</label>
                        <input type="text" name="location"
                               value="<?= e($company['location']) ?>">
                    </div>

                    <div class="form-group">
                        <label>Açıklama</label>
                        <textarea name="description"><?= e($company['description']) ?></textarea>
                    </div>

                    <button type="submit" class="btn">
                        Güncelle
                    </button>

                </form>
            </div>

        </div>

    </main>

</div>

</body>
</html>