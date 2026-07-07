<?php
session_start();

$error = $_SESSION['login_error'] ?? '';
$oldUsername = $_SESSION['login_old_username'] ?? '';

unset($_SESSION['login_error'], $_SESSION['login_old_username']);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="tr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Giriş Yap | Staj Pusulası</title>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="login.css" />

  <style>
    .alert-error-custom{
      background:rgba(239,68,68,.14);
      border:1px solid rgba(239,68,68,.35);
      color:#fecaca;
      padding:14px 16px;
      border-radius:14px;
      margin-bottom:18px;
      font-weight:700;
      line-height:1.5;
    }
  </style>
</head>

<body>
  <header class="header">
    <div class="container nav">
      <a class="brand" href="../index.php" aria-label="Ana Sayfaya Git">
        <img class="brand__logo" src="../assets/images/logo.png" alt="Staj Pusulası Logo"
          onerror="this.style.display='none'">
        <span class="brand__text">Staj <b>Pusulası</b></span>
      </a>

      <nav class="menu" aria-label="Üst Menü">
        <a class="menu__link" href="../index.php">Ana Sayfa</a>
        <a class="menu__link" href="../student/companies.php">Stajlar</a>
        <a class="menu__link" href="../index.php#chatbot">Chatbot</a>
      </nav>

      <div class="nav__actions">
        <a class="btn btn--disabled" href="login.php" aria-current="page">Giriş</a>
        <a class="btn btn--primary" href="register.php">Kayıt Ol</a>
      </div>

      <button class="hamburger" id="hamburgerBtn" type="button" aria-label="Menüyü Aç/Kapat">☰</button>
    </div>

    <div class="mobile-menu" id="mobileMenu">
      <a class="mobile-menu__link" href="../index.php">Ana Sayfa</a>
      <a class="mobile-menu__link" href="../student/companies.php">Stajlar</a>
      <a class="mobile-menu__link" href="../index.php#chatbot">Chatbot</a>
      <a class="mobile-menu__link" href="register.php">Kayıt Ol</a>
    </div>
  </header>

  <main class="main">
    <div class="container">
      <section class="auth">
        <div class="auth__left">
          <div class="kicker">
            <span class="kicker__dot"></span>
            Güvenli Giriş
          </div>

          <h1 class="title">Giriş Yap</h1>
          <p class="subtitle">Lütfen kullanıcı bilgilerinizi girin.</p>

          <div class="info-card">
            <div class="info-row">
              <span class="pill">RAG + GPT</span>
              <span class="pill pill--blue">AI Öneri</span>
              <span class="pill pill--orange">Staj Takip</span>
            </div>
            <p class="info-text">
              Staj Pusulası ile başvurularını tek panelden yönet, sana en uygun stajları anında gör.
            </p>
          </div>
        </div>

        <div class="auth__right">
          <div class="card">
            <div class="card__head">
              <div class="card__icon">🔐</div>
              <div>
                <div class="card__title">Hesabına giriş yap</div>
                <div class="card__desc">Kullanıcı adı ve şifreni gir.</div>
              </div>
            </div>

            <?php if ($error): ?>
              <div class="alert-error-custom"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="login_action.php" class="form" autocomplete="on" novalidate>
              <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] = bin2hex(random_bytes(32))) ?>">

              <label class="label" for="username">Kullanıcı Adı</label>
              <input id="username" class="input" type="text" name="username"
                     value="<?= e($oldUsername) ?>"
                     placeholder="örn: ayham_assad" maxlength="50" required />

              <label class="label" for="password">Şifre</label>
              <input id="password" class="input" type="password" name="password" placeholder="••••••••" required />

              <button class="btn btn--primary btn--full" type="submit">
                Giriş
              </button>

              <div class="divider">
                <span>veya</span>
              </div>

              <button type="button" class="btn btn--ghost btn--full" onclick="window.location.href='register.php'">
                Kayıt Ol
              </button>

              <button type="button" class="btn btn--outline btn--full"
                onclick="window.location.href='company_register.php'">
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
