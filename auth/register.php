<?php
session_start();

$success = $_SESSION['register_success'] ?? '';
$error   = $_SESSION['register_error'] ?? '';
$old     = $_SESSION['register_old'] ?? [];

unset($_SESSION['register_success'], $_SESSION['register_error'], $_SESSION['register_old']);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Kayıt Ol | Staj Pusulası</title>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="register.css"/>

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

    .input-error{
      border-color:rgba(239,68,68,.55) !important;
      box-shadow:0 0 0 4px rgba(239,68,68,.12) !important;
    }
  </style>
</head>

<body>
<header class="header">
  <div class="container nav">
    <a class="brand" href="../index.php" aria-label="Ana Sayfaya Git">
      <img class="brand__logo" src="../assets/images/logo.png" alt="Staj Pusulası Logo" onerror="this.style.display='none'">
      <span class="brand__text">Staj <b>Pusulası</b></span>
    </a>

    <nav class="menu" aria-label="Üst Menü">
      <a class="menu__link" href="../index.php">Ana Sayfa</a>
      <a class="menu__link" href="../student/companies.php">Stajlar</a>
      <a class="menu__link" href="../index.php#chatbot">Chatbot</a>
    </nav>

    <div class="nav__actions">
      <a class="btn btn--ghost" href="login.php">Giriş</a>
      <a class="btn btn--disabled" href="register.php" aria-current="page">Kayıt Ol</a>
    </div>

    <button class="hamburger" id="hamburgerBtn" type="button" aria-label="Menüyü Aç/Kapat">☰</button>
  </div>

  <div class="mobile-menu" id="mobileMenu">
    <a class="mobile-menu__link" href="../index.php">Ana Sayfa</a>
    <a class="mobile-menu__link" href="../student/companies.php">Stajlar</a>
    <a class="mobile-menu__link" href="../index.php#chatbot">Chatbot</a>
    <a class="mobile-menu__link" href="login.php">Giriş</a>
  </div>
</header>

<main class="main">
  <div class="container">
    <section class="auth">

      <div class="auth__left">
        <div class="kicker">
          <span class="kicker__dot"></span>
          Yeni Hesap Oluştur
        </div>

        <h1 class="title">Kayıt Ol</h1>
        <p class="subtitle">Lütfen bilgilerinizi doldurun.</p>

        <div class="info-card">
          <div class="info-row">
            <span class="pill">Kişisel Öneri</span>
            <span class="pill pill--blue">Staj Takip</span>
            <span class="pill pill--orange">AI Chatbot</span>
          </div>
          <p class="info-text">
            Hesabını oluşturduktan sonra profil bilgilerini girerek sana özel staj önerilerini görebilirsin.
          </p>
        </div>
      </div>

      <div class="auth__right">
        <div class="card">
          <div class="card__head">
            <div class="card__icon">📝</div>
            <div>
              <div class="card__title">Yeni kullanıcı kaydı</div>
              <div class="card__desc">Bilgilerini gir ve hesabını oluştur.</div>
            </div>
          </div>

          <?php if ($success): ?>
            <div class="alert-success-custom"><?= e($success) ?></div>
          <?php endif; ?>

          <?php if ($error): ?>
            <div class="alert-error-custom"><?= e($error) ?></div>
          <?php endif; ?>

          <form method="POST" action="register_action.php" class="form" autocomplete="on" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] = bin2hex(random_bytes(32))) ?>">

            <label class="label" for="fullname">Ad Soyad</label>
            <input id="fullname" class="input" type="text" name="fullname"
                   value="<?= e($old['fullname'] ?? '') ?>"
                   placeholder="örn: Ayham Assad" maxlength="100" required />

            <label class="label" for="email">Email</label>
            <input id="email" class="input" type="email" name="email"
                   value="<?= e($old['email'] ?? '') ?>"
                   placeholder="örn: ayham@gmail.com" maxlength="120" required />

            <label class="label" for="username">Kullanıcı Adı</label>
            <input id="username" class="input" type="text" name="username"
                   value="<?= e($old['username'] ?? '') ?>"
                   placeholder="örn: ayham_assad" maxlength="50" required />

            <label class="label" for="password">Şifre</label>
            <input id="password" class="input" type="password" name="password"
                   placeholder="En az 6 karakter" minlength="6" required />

            <button class="btn btn--primary btn--full" type="submit">
              Kayıt Ol
            </button>

            <div class="divider">
              <span>zaten hesabın var mı?</span>
            </div>

            <button type="button" class="btn btn--ghost btn--full" onclick="window.location.href='login.php'">
              Giriş Yap
            </button>

            <button type="button" class="btn btn--outline btn--full" onclick="window.location.href='company_register.php'">
              Şirket Kaydı
            </button>
          </form>

          <p class="small">
            Ana sayfaya dönmek için <a href="../index.php">tıkla</a>.
          </p>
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
