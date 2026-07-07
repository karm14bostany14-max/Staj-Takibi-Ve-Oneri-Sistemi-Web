<?php
session_start();

$success = $_SESSION['company_register_success'] ?? '';
$error   = $_SESSION['company_register_error'] ?? '';
$old     = $_SESSION['company_register_old'] ?? [];

unset($_SESSION['company_register_success'], $_SESSION['company_register_error'], $_SESSION['company_register_old']);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Şirket Kaydı | Staj Pusulası</title>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="register.css">

  <style>
    .alert-success-custom,
    .alert-error-custom{
      padding:14px 16px;
      border-radius:14px;
      margin-bottom:18px;
      font-weight:700;
      line-height:1.5;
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

    textarea.input{
      min-height:105px;
      resize:vertical;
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
      <a class="menu__link" href="../index.php">Ana Sayfa</a>
      <a class="menu__link" href="login.php">Giriş</a>
      <a class="menu__link" href="register.php">Öğrenci Kaydı</a>
    </nav>

    <button class="hamburger" id="hamburgerBtn" type="button" aria-label="Menüyü Aç/Kapat">☰</button>
  </div>

  <div class="mobile-menu" id="mobileMenu">
    <a class="mobile-menu__link" href="../index.php">Ana Sayfa</a>
    <a class="mobile-menu__link" href="login.php">Giriş</a>
    <a class="mobile-menu__link" href="register.php">Öğrenci Kaydı</a>
  </div>
</header>

<main class="main">
  <div class="container">
    <section class="auth">

      <div class="auth__left">
        <div class="kicker">
          <span class="kicker__dot"></span>
          Şirket Başvurusu
        </div>

        <h1 class="title">Şirket Kaydı</h1>
        <p class="subtitle">Şirket hesabınız admin onayından sonra aktif olur.</p>

        <div class="info-card">
          <p class="info-text">
            Şirket bilgilerinizi eksiksiz doldurun. Başvurunuz admin tarafından incelendikten sonra hesabınız aktif edilecektir.
          </p>
        </div>
      </div>

      <div class="auth__right">
        <div class="card">
          <div class="card__head">
            <div class="card__icon">🏢</div>
            <div>
              <div class="card__title">Yeni şirket kaydı</div>
              <div class="card__desc">Bilgileri eksiksiz doldurun.</div>
            </div>
          </div>

          <?php if ($success): ?>
            <div class="alert-success-custom"><?= e($success) ?></div>
          <?php endif; ?>

          <?php if ($error): ?>
            <div class="alert-error-custom"><?= e($error) ?></div>
          <?php endif; ?>

          <form class="form" method="POST" action="company_register_action.php" autocomplete="on" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] = bin2hex(random_bytes(32))) ?>">

            <label class="label" for="company_name">Şirket Adı</label>
            <input id="company_name" class="input" name="company_name" value="<?= e($old['company_name'] ?? '') ?>" placeholder="örn: Scramble Bit" maxlength="150" required>

            <label class="label" for="fullname">Yetkili Ad Soyad</label>
            <input id="fullname" class="input" name="fullname" value="<?= e($old['fullname'] ?? '') ?>" placeholder="örn: Khaled Rukhyess" maxlength="100" required>

            <label class="label" for="email">Email</label>
            <input id="email" class="input" type="email" name="email" value="<?= e($old['email'] ?? '') ?>" placeholder="örn: info@company.com" maxlength="120" required>

            <label class="label" for="username">Kullanıcı Adı</label>
            <input id="username" class="input" name="username" value="<?= e($old['username'] ?? '') ?>" placeholder="örn: company_admin" maxlength="50" required>

            <label class="label" for="password">Şifre</label>
            <input id="password" class="input" type="password" name="password" placeholder="En az 6 karakter" minlength="6" required>

            <label class="label" for="field">Alan</label>
            <input id="field" class="input" name="field" value="<?= e($old['field'] ?? '') ?>" placeholder="örn: Yazılım ve Teknoloji" maxlength="120" required>

            <label class="label" for="location">Konum</label>
            <input id="location" class="input" name="location" value="<?= e($old['location'] ?? '') ?>" placeholder="örn: İstanbul / Türkiye" maxlength="150" required>

            <label class="label" for="description">Açıklama</label>
            <textarea id="description" class="input" name="description" placeholder="Şirket hakkında kısa açıklama" maxlength="1000"><?= e($old['description'] ?? '') ?></textarea>

            <button class="btn btn--primary btn--full" type="submit">
              Şirket Kaydı Gönder
            </button>

            <div class="divider">
              <span>zaten hesabın var mı?</span>
            </div>

            <button type="button" class="btn btn--ghost btn--full" onclick="window.location.href='login.php'">
              Giriş Yap
            </button>
          </form>
        </div>
      </div>

    </section>
  </div>
</main>

<script>
  const hamburgerBtn = document.getElementById('hamburgerBtn');
  const mobileMenu = document.getElementById('mobileMenu');

  if (hamburgerBtn && mobileMenu) {
    hamburgerBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('mobile-menu--open');
    });
  }
</script>
</body>
</html>
