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
$success = "";
$error = "";

$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $db->prepare("SELECT * FROM applications WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$user_id]);
$app = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);

    $phone = trim($_POST['phone']);
    $identity_no = trim($_POST['identity_no']);
    $city = trim($_POST['city']);
    $address = trim($_POST['address']);
    $university = trim($_POST['university']);
    $department = trim($_POST['department']);
    $class_year = trim($_POST['class_year']);
    $internship_type = trim($_POST['internship_type']);

    try {
        $stmt = $db->prepare("UPDATE users SET fullname=?, email=?, username=? WHERE id=?");
        $stmt->execute([$fullname, $email, $username, $user_id]);

        $stmt = $db->prepare("
            UPDATE applications 
            SET fullname=?, email=?, phone=?, identity_no=?, city=?, address=?, university=?, department=?, class_year=?, internship_type=?
            WHERE user_id=?
        ");
        $stmt->execute([
            $fullname,
            $email,
            $phone,
            $identity_no,
            $city,
            $address,
            $university,
            $department,
            $class_year,
            $internship_type,
            $user_id
        ]);

        $_SESSION['fullname'] = $fullname;
        $success = "Bilgileriniz başarıyla güncellendi.";

        $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt = $db->prepare("SELECT * FROM applications WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
        $stmt->execute([$user_id]);
        $app = $stmt->fetch(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        $error = "Güncelleme sırasında hata oluştu.";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Profilim</title>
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
        background:rgba(49,167,255,.14);
        color:#93c5fd;
        border:1px solid rgba(49,167,255,.25);
    }

    .card{
        background:linear-gradient(180deg, var(--card), var(--card2));
        border:1px solid var(--border);
        border-radius:22px;
        box-shadow:0 24px 70px rgba(0,0,0,.30);
        padding:22px;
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

    .profile-form{
        display:grid;
        grid-template-columns:repeat(2, minmax(0,1fr));
        gap:15px;
    }

    .form-group{
        display:flex;
        flex-direction:column;
        gap:8px;
    }

    .form-group.full{
        grid-column:1 / -1;
    }

    label{
        color:var(--muted);
        font-weight:800;
        font-size:14px;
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
        min-height:120px;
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
        min-height:44px;
        padding:11px 16px;
        border-radius:14px;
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

    .submit-row{
        grid-column:1 / -1;
        margin-top:8px;
    }

    .success-msg,
    .empty-msg{
        padding:14px 16px;
        border-radius:14px;
        margin:0 0 18px;
        font-weight:800;
    }

    .success-msg{
        background:rgba(34,197,94,.14);
        border:1px solid rgba(34,197,94,.35);
        color:#bbf7d0;
    }

    .empty-msg{
        background:rgba(239,68,68,.14);
        border:1px solid rgba(239,68,68,.35);
        color:#fecaca;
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

        .profile-form{
            grid-template-columns:1fr;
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
      <a class="menu__link" href="application_status.php">Başvuru Durumum</a>
      <a class="menu__link active" href="profile.php">Profilim</a>
      <a class="menu__link" href="../auth/logout.php">Çıkış</a>
    </nav>
  </div>
</header>

<main class="main">
<div class="container">

    <div class="page-head">
        <h1 class="title">Profilim</h1>
        <span class="badge">Öğrenci Profili</span>
    </div>

    <div class="card">

        <div class="card__top">
            <h2 class="card__title">Bilgilerimi Düzenle</h2>
        </div>

        <?php if ($success): ?>
            <p class="success-msg"><?= e($success) ?></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p class="empty-msg"><?= e($error) ?></p>
        <?php endif; ?>

        <form method="POST" class="profile-form">

            <div class="form-group">
                <label>Ad Soyad</label>
                <input type="text" name="fullname" required value="<?= e($user['fullname'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required value="<?= e($user['email'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Kullanıcı Adı</label>
                <input type="text" name="username" required value="<?= e($user['username'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Telefon</label>
                <input type="text" name="phone" value="<?= e($app['phone'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Kimlik No</label>
                <input type="text" name="identity_no" value="<?= e($app['identity_no'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Şehir</label>
                <input type="text" name="city" value="<?= e($app['city'] ?? '') ?>">
            </div>

            <div class="form-group full">
                <label>Adres</label>
                <textarea name="address"><?= e($app['address'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label>Üniversite</label>
                <input type="text" name="university" value="<?= e($app['university'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Bölüm</label>
                <input type="text" name="department" value="<?= e($app['department'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Sınıf</label>
                <input type="text" name="class_year" value="<?= e($app['class_year'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Staj Türü</label>
                <input type="text" name="internship_type" value="<?= e($app['internship_type'] ?? '') ?>">
            </div>

            <div class="submit-row">
                <button type="submit" class="btn">Bilgileri Güncelle</button>
            </div>

        </form>

    </div>
</div>
</main>

</body>
</html>