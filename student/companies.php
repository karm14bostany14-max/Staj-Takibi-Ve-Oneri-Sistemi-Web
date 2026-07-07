<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'student') {
    header('Location: ../auth/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Stajlar | Staj Pusulası</title>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="companies.css"/>
</head>

<body>

<header class="header">
  <div class="container nav">
    
    <a class="brand" href="../index.php">
      <img class="brand__logo" src="../assets/images/logo.png" alt="Staj Pusulası Logo" />
      <span class="brand__text">Staj <b>Pusulası</b></span>
    </a>

    <nav class="menu">
      <a class="menu__link" href="../index.php">Ana Sayfa</a>
      <a class="menu__link active" href="companies.php">Stajlar</a>
      <a class="menu__link" href="../index.php#chatbot">Chatbot</a>
    </nav>

    <div class="nav__actions">
      <a class="btn btn--ghost" href="application_status.php">Başvuru Durumum</a>
      <a class="btn btn--outline" href="profile.php">Profile</a>
      <a class="btn btn--outline" href="../auth/logout.php">Çıkış</a>
    </div>
  </div>
</header>

<main class="main">
  <div class="container">

    <div class="page-head">
      <div class="kicker">
        <span class="kicker__dot"></span>
        Staj İlanları
      </div>

      <h1 class="title">Şirketler</h1>
      <p class="subtitle">
        Önce konumunu gir. Sistem o konumdaki stajyer arayan şirketleri göstersin.
      </p>
    </div>

    <section class="card profile-card">
      <div class="card__top">
        <h2 class="card__title">Konumuna Göre Şirket Bul</h2>
        <span class="badge">Filtre</span>
      </div>

      <form id="filterForm" class="form-lite">
        <div class="two">
          <div>
            <label class="label">Şehir *</label>
            <input class="input" id="studentCity" placeholder="örn: İstanbul" required>
          </div>

          <div>
            <label class="label">Bölüm (opsiyonel)</label>
            <input class="input" id="studentDept" placeholder="örn: Bilgisayar Müh.">
          </div>
        </div>

        <button class="btn btn--primary" type="submit">
          Yakındaki Şirketleri Getir
        </button>

        <div id="filterMsg" class="alert" style="display:none;"></div>
      </form>
    </section>

    <section class="grid" id="companyGrid"></section>

  </div>
</main>

<div class="modal" id="applyModal" aria-hidden="true">
  <div class="modal__backdrop" id="modalClose"></div>

  <div class="modal__content" role="dialog" aria-modal="true">
    <div class="modal__head">
      <div>
        <div class="modal__title">Başvuru Gönder</div>
        <div class="modal__sub" id="modalCompanyName">Şirket: -</div>
      </div>

      <button class="icon-btn" id="xClose" aria-label="Kapat">✕</button>
    </div>

    <div id="modalAlert" class="alert" style="display:none;"></div>

    <form id="applyForm" class="form" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="company_id" id="company_id" value="">

      <div class="two">
        <div>
          <label class="label">Telefon *</label>
          <input class="input" name="phone" placeholder="05xx xxx xx xx" required>
        </div>

        <div>
          <label class="label">Kimlik No *</label>
          <input class="input" name="identity_no" placeholder="TCKN / Pasaport" required>
        </div>
      </div>

      <div class="two">
        <div>
          <label class="label">Şehir *</label>
          <input class="input" name="city" placeholder="İstanbul" required>
        </div>

        <div>
          <label class="label">Adres *</label>
          <input class="input" name="address" placeholder="Açık adres" required>
        </div>
      </div>

      <div class="two">
        <div>
          <label class="label">Üniversite *</label>
          <input class="input" name="university" placeholder="..." required>
        </div>

        <div>
          <label class="label">Bölüm *</label>
          <input class="input" name="department" placeholder="Bilgisayar Müh." required>
        </div>
      </div>

      <div class="two">
        <div>
          <label class="label">Sınıf *</label>
          <input class="input" name="class_year" placeholder="3. Sınıf" required>
        </div>

        <div>
          <label class="label">Staj Türü *</label>
          <select class="input" name="internship_type" required>
            <option value="">Seç</option>
            <option>Yaz</option>
            <option>Dönem</option>
            <option>Zorunlu</option>
            <option>Gönüllü</option>
          </select>
        </div>
      </div>

      <div class="two">
        <div>
          <label class="label">Başlangıç Tarihi *</label>
          <input class="input" type="date" name="internship_start" required>
        </div>

        <div>
          <label class="label">Bitiş Tarihi *</label>
          <input class="input" type="date" name="internship_end" required>
        </div>
      </div>

      <div>
        <label class="label">CV (PDF) *</label>
        <input class="input" type="file" name="cv" accept="application/pdf" required>
        <div class="hint">Sadece PDF kabul edilir.</div>
      </div>

      <div>
        <label class="label">Not (opsiyonel)</label>
        <textarea class="input area" name="notes" placeholder="Kendiniz hakkında kısa not..."></textarea>
      </div>

      <div class="actions">
        <button type="button" class="btn btn--outline" id="cancelBtn">Vazgeç</button>
        <button type="submit" class="btn btn--primary">Başvuruyu Gönder</button>
      </div>
    </form>

  </div>
</div>

<script src="companies.js"></script>
</body>
</html>