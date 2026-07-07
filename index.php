
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Staj Pusulası</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">

<style>
:root{
  --bg:#070A14;
  --bg2:#0B1024;
  --card:rgba(255,255,255,.075);
  --card2:rgba(255,255,255,.045);
  --border:rgba(255,255,255,.13);
  --text:#EAF0FF;
  --muted:rgba(234,240,255,.68);
  --blue:#31A7FF;
  --orange:#FF8A1F;
  --green:#22c55e;
}

*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{
  margin:0;
  font-family:Inter,Arial,sans-serif;
  color:var(--text);
  background:
    radial-gradient(900px 600px at 15% 10%, rgba(49,167,255,.20), transparent 55%),
    radial-gradient(800px 540px at 90% 15%, rgba(255,138,31,.18), transparent 55%),
    linear-gradient(180deg,var(--bg),var(--bg2));
  overflow-x:hidden;
}
a{text-decoration:none;color:inherit}
img{max-width:100%;display:block}
.container{width:min(1180px,calc(100% - 36px));margin:auto}

/* HEADER */
.header{
  position:sticky;
  top:0;
  z-index:50;
  background:rgba(7,10,20,.78);
  border-bottom:1px solid var(--border);
  backdrop-filter:blur(18px);
}
.nav{
  min-height:82px;
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:20px;
}
.brand{
  display:flex;
  align-items:center;
  gap:12px;
  font-size:23px;
  font-weight:900;
}
.brand__logo{width:46px;height:46px;object-fit:contain}
.brand b{color:var(--orange)}
.menu,.nav__actions{display:flex;align-items:center;gap:10px}
.menu a{
  color:var(--muted);
  padding:12px 15px;
  border-radius:14px;
  font-weight:800;
  transition:.2s;
}
.menu a:hover{
  color:white;
  background:rgba(255,255,255,.07);
}
.btn{
  min-height:46px;
  padding:12px 18px;
  border-radius:15px;
  border:1px solid var(--border);
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:8px;
  font-weight:900;
  color:white;
  background:rgba(255,255,255,.06);
  transition:.25s;
}
.btn:hover{transform:translateY(-2px);filter:brightness(1.08)}
.btn--primary{
  background:linear-gradient(135deg,var(--orange),#ff5a00);
  border-color:rgba(255,138,31,.35);
  box-shadow:0 14px 40px rgba(255,138,31,.22);
}
.btn--ghost{
  background:rgba(49,167,255,.08);
  border-color:rgba(49,167,255,.30);
}
.hamburger{
  display:none;
  width:46px;
  height:46px;
  border-radius:14px;
  border:1px solid var(--border);
  background:rgba(255,255,255,.07);
  color:white;
  font-size:24px;
  cursor:pointer;
}
.mobile-menu{
  display:none;
  padding:12px 18px 18px;
  border-top:1px solid var(--border);
}
.mobile-menu.open{display:block}
.mobile-menu a{
  display:block;
  padding:13px;
  border-radius:14px;
  color:var(--muted);
  font-weight:800;
}
.mobile-menu a:hover{
  color:white;
  background:rgba(255,255,255,.07);
}

/* HERO */
.hero{padding:80px 0 45px}
.hero__grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:46px;
  align-items:center;
}
.kicker{
  width:fit-content;
  display:flex;
  align-items:center;
  gap:9px;
  padding:9px 13px;
  border-radius:999px;
  color:#93c5fd;
  font-weight:900;
  font-size:14px;
  background:rgba(49,167,255,.10);
  border:1px solid rgba(49,167,255,.28);
  margin-bottom:20px;
}
.kicker__dot{
  width:10px;
  height:10px;
  border-radius:50%;
  background:var(--blue);
  box-shadow:0 0 24px var(--blue);
}
.hero__title{
  margin:0;
  font-size:clamp(42px,6vw,72px);
  line-height:1.03;
  letter-spacing:-2px;
  font-weight:900;
}
.accent{color:var(--blue)}
.orange{color:var(--orange)}
.hero__lead{
  max-width:620px;
  color:var(--muted);
  font-size:18px;
  line-height:1.8;
  margin:24px 0 28px;
  font-weight:600;
}
.hero__actions{display:flex;gap:14px;flex-wrap:wrap}
.hero__visual{position:relative}
.hero__image{
  position:relative;
  overflow:hidden;
  border-radius:28px;
  border:1px solid rgba(49,167,255,.30);
  box-shadow:0 25px 80px rgba(0,0,0,.38);
  background:rgba(255,255,255,.05);
}
.hero__image img{
  width:100%;
  height:455px;
  object-fit:cover;
}
.hero__image::after{
  content:"";
  position:absolute;
  inset:0;
  background:linear-gradient(90deg,rgba(7,10,20,.42),transparent);
}
.float{
  position:absolute;
  background:rgba(7,10,20,.75);
  border:1px solid rgba(255,255,255,.16);
  backdrop-filter:blur(14px);
  border-radius:20px;
  padding:18px 20px;
  box-shadow:0 20px 60px rgba(0,0,0,.35);
}
.float strong{
  display:block;
  font-size:34px;
  color:#4ade80;
}
.float span{
  color:var(--muted);
  font-weight:800;
}
.float.one{top:28px;right:28px}
.float.two{left:28px;bottom:28px}
.float.two strong{color:var(--orange)}

/* STATS */
.stats{
  margin-top:35px;
  display:grid;
  grid-template-columns:repeat(4,1fr);
  gap:18px;
  padding:24px;
  border-radius:26px;
  background:linear-gradient(180deg,var(--card),var(--card2));
  border:1px solid var(--border);
  box-shadow:0 25px 80px rgba(0,0,0,.30);
}
.stat{
  text-align:center;
  padding:22px 10px;
  border-radius:20px;
  background:rgba(255,255,255,.04);
}
.stat__num{font-size:36px;font-weight:900}
.stat__lbl{color:var(--muted);font-weight:800;margin-top:6px}

/* SECTION */
.section{padding:58px 0}
.section__title{
  text-align:center;
  margin:0 0 12px;
  font-size:clamp(30px,4vw,44px);
  font-weight:900;
}
.section__sub{
  text-align:center;
  max-width:720px;
  margin:0 auto 34px;
  color:var(--muted);
  line-height:1.7;
  font-weight:600;
}

/* FEATURES */
.features{
  display:grid;
  grid-template-columns:repeat(4,1fr);
  gap:18px;
}
.card{
  overflow:hidden;
  border-radius:24px;
  background:linear-gradient(180deg,var(--card),var(--card2));
  border:1px solid var(--border);
  box-shadow:0 18px 55px rgba(0,0,0,.24);
  transition:.25s;
}
.card:hover{
  transform:translateY(-6px);
  border-color:rgba(49,167,255,.34);
}
.card img{
  width:100%;
  height:165px;
  object-fit:cover;
  opacity:.88;
}
.card h3{
  margin:18px 18px 8px;
  font-size:21px;
}
.card p{
  margin:0 18px 20px;
  color:var(--muted);
  line-height:1.65;
  font-weight:600;
}

/* STEPS */
.steps{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:20px;
}
.step{
  padding:28px;
  border-radius:24px;
  background:linear-gradient(180deg,var(--card),var(--card2));
  border:1px solid var(--border);
  box-shadow:0 18px 55px rgba(0,0,0,.24);
}
.step__num{
  width:48px;
  height:48px;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  font-weight:900;
  background:linear-gradient(135deg,var(--blue),#2563eb);
  margin-bottom:18px;
}
.step h3{margin:0 0 8px;font-size:22px}
.step p{margin:0;color:var(--muted);line-height:1.65;font-weight:600}

/* CHATBOX */
.chatbox{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:28px;
  align-items:center;
  overflow:hidden;
  border-radius:28px;
  border:1px solid rgba(49,167,255,.25);
  background:
    radial-gradient(600px 300px at 90% 20%, rgba(49,167,255,.18), transparent 55%),
    linear-gradient(180deg,var(--card),var(--card2));
  box-shadow:0 25px 80px rgba(0,0,0,.34);
}
.chatbox img{
  width:100%;
  height:360px;
  object-fit:cover;
}
.chatbox__content{padding:34px}
.chatbox__content h2{
  margin:0 0 14px;
  font-size:36px;
  line-height:1.15;
}
.chatbox__content p{
  color:var(--muted);
  line-height:1.75;
  font-weight:600;
}
.chatbox__actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:22px}

/* FOOTER */
.footer{
  margin-top:50px;
  padding:34px 0;
  border-top:1px solid var(--border);
  background:rgba(0,0,0,.18);
}
.footer__grid{
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:20px;
  flex-wrap:wrap;
}
.footer__brand{font-size:20px;font-weight:900}
.footer__brand span{color:var(--muted);font-size:14px}
.footer__links{display:flex;gap:16px;flex-wrap:wrap}
.footer__links a{color:var(--muted);font-weight:800}
.footer__links a:hover{color:white}

/* RESPONSIVE */
@media(max-width:1050px){
  .hero__grid,.chatbox{grid-template-columns:1fr}
  .features{grid-template-columns:repeat(2,1fr)}
  .hero__image img{height:390px}
}
@media(max-width:820px){
  .menu,.nav__actions{display:none}
  .hamburger{display:block}
  .stats,.steps{grid-template-columns:1fr}
  .float{
    position:relative;
    top:auto!important;
    left:auto!important;
    right:auto!important;
    bottom:auto!important;
    margin-top:12px;
  }
  .hero__visual{display:grid;gap:12px}
}
@media(max-width:560px){
  .container{width:min(100% - 24px,1180px)}
  .features{grid-template-columns:1fr}
  .hero{padding:42px 0 30px}
  .hero__lead{font-size:16px}
  .hero__actions,.chatbox__actions{flex-direction:column}
  .btn{width:100%}
  .brand{font-size:20px}
  .brand__logo{width:40px;height:40px}
  .chatbox__content{padding:24px}
  .chatbox__content h2{font-size:28px}
  .section{padding:40px 0}
}
</style>
</head>

<body>

<header class="header">
  <div class="container nav">
    <a class="brand" href="#top">
      <img class="brand__logo" src="assets/images/logo.png" alt="Staj Pusulası Logo">
      <span>Staj <b>Pusulası</b></span>
    </a>

    <nav class="menu">
      <a href="#top">Ana Sayfa</a>
      <a href="student/companies.php">Stajlar</a>
      <a href="#chatbot">Chatbot</a>
    </nav>

    <div class="nav__actions">
      <a class="btn btn--ghost" href="auth/login.php">Giriş</a>
      <a class="btn btn--primary" href="auth/register.php">Kayıt Ol</a>
    </div>

    <button class="hamburger" id="hamburgerBtn">☰</button>
  </div>

  <div class="mobile-menu" id="mobileMenu">
    <a href="#top">Ana Sayfa</a>
    <a href="student/companies.php">Stajlar</a>
    <a href="#chatbot">Chatbot</a>
    <a href="auth/login.php">Giriş</a>
    <a href="auth/register.php">Kayıt Ol</a>
  </div>
</header>

<main id="top">

<section class="hero">
  <div class="container hero__grid">

    <div>
      <div class="kicker">
        <span class="kicker__dot"></span>
        AI Destekli Staj Platformu
      </div>

      <h1 class="hero__title">
        Geleceğine Uygun<br>
        <span class="accent">Staj Fırsatını</span><br>
        <span class="orange">Yapay Zeka</span> ile Bul
      </h1>

      <p class="hero__lead">
        Staj Pusulası; bölüm, konum, beceri ve başvuru bilgilerine göre sana en uygun staj fırsatlarını gösterir.
        Başvurularını tek panelden takip eder, AI asistan ile hızlıca bilgi alırsın.
      </p>

      <div class="hero__actions">
        <a class="btn btn--primary" href="student/companies.php">Staj Bul →</a>
        <a class="btn" href="#chatbot">Chatbot ile Sor</a>
      </div>
    </div>

    <div class="hero__visual">
      <div class="hero__image">
        <img src="https://images.pexels.com/photos/3184465/pexels-photo-3184465.jpeg?auto=compress&cs=tinysrgb&w=1000" alt="Staj platformu">
      </div>

      <div class="float one">
        <strong>%92</strong>
        <span>Uygunluk Skoru</span>
      </div>

      <div class="float two">
        <strong>AI</strong>
        <span>Akıllı Öneri</span>
      </div>
    </div>

  </div>

  <div class="container">
    <div class="stats">
      <div class="stat">
        <div class="stat__num">500+</div>
        <div class="stat__lbl">Öğrenci</div>
      </div>
      <div class="stat">
        <div class="stat__num">120+</div>
        <div class="stat__lbl">Şirket</div>
      </div>
      <div class="stat">
        <div class="stat__num">900+</div>
        <div class="stat__lbl">Başvuru</div>
      </div>
      <div class="stat">
        <div class="stat__num">%40</div>
        <div class="stat__lbl">Daha İyi Eşleşme</div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2 class="section__title">Neden Staj Pusulası?</h2>
    <p class="section__sub">Öğrenci, şirket ve admin süreçlerini modern ve kullanımı kolay tek platformda toplar.</p>

    <div class="features">
      <div class="card">
        <img src="https://images.pexels.com/photos/3184291/pexels-photo-3184291.jpeg?auto=compress&cs=tinysrgb&w=700" alt="AI öneri">
        <h3>AI Öneri Sistemi</h3>
        <p>Konum ve bölüm bilgilerine göre uygun şirketleri akıllı şekilde listeler.</p>
      </div>

      <div class="card">
        <img src="https://images.pexels.com/photos/3184360/pexels-photo-3184360.jpeg?auto=compress&cs=tinysrgb&w=700" alt="Başvuru takibi">
        <h3>Başvuru Takibi</h3>
        <p>Kabul, red ve bekleme durumlarını öğrenci panelinden takip edebilirsin.</p>
      </div>

      <div class="card">
        <img src="https://images.pexels.com/photos/3861969/pexels-photo-3861969.jpeg?auto=compress&cs=tinysrgb&w=700" alt="Chatbot">
        <h3>AI Chatbot</h3>
        <p>Staj süreciyle ilgili sorularına hızlı ve anlaşılır cevap alırsın.</p>
      </div>

      <div class="card">
        <img src="https://images.pexels.com/photos/3184460/pexels-photo-3184460.jpeg?auto=compress&cs=tinysrgb&w=700" alt="Yönetim paneli">
        <h3>Yönetim Paneli</h3>
        <p>Admin ve şirketler başvuruları kolayca inceleyip yönetebilir.</p>
      </div>
    </div>
  </div>
</section>

<section class="section" id="stajlar">
  <div class="container">
    <h2 class="section__title">3 Adımda Staj Başvurusu</h2>
    <p class="section__sub">Basit, hızlı ve takip edilebilir başvuru deneyimi.</p>

    <div class="steps">
      <div class="step">
        <div class="step__num">1</div>
        <h3>Profilini Oluştur</h3>
        <p>Bilgilerini gir ve başvuruya hazır hale gel.</p>
      </div>

      <div class="step">
        <div class="step__num">2</div>
        <h3>Şirketleri Gör</h3>
        <p>Konumuna ve bölümüne uygun şirketleri listele.</p>
      </div>

      <div class="step">
        <div class="step__num">3</div>
        <h3>Başvurunu Takip Et</h3>
        <p>Başvurularının durumunu tek panelden izle.</p>
      </div>
    </div>
  </div>
</section>

<section class="section" id="chatbot">
  <div class="container">
    <div class="chatbox">
      <div>
        <img src="https://images.pexels.com/photos/3861972/pexels-photo-3861972.jpeg?auto=compress&cs=tinysrgb&w=900" alt="AI asistan">
      </div>

      <div class="chatbox__content">
        <h2>AI Asistan ile Sorularını Sor</h2>
        <p>
          Staj süreci, başvuru adımları, şirket önerileri ve sistem kullanımı hakkında hızlıca bilgi al.
        </p>

        <div class="chatbox__actions">
          <a class="btn btn--primary" href="chatbot/chatbot.php">Chatbotu Aç</a>
          <a class="btn" href="auth/register.php">Hesap Oluştur</a>
        </div>
      </div>
    </div>
  </div>
</section>

<footer class="footer">
  <div class="container footer__grid">
    <div class="footer__brand">Staj Pusulası <span>© 2026</span></div>

    <div class="footer__links">
      <a href="#top">Ana Sayfa</a>
      <a href="student/companies.php">Stajlar</a>
      <a href="#chatbot">Chatbot</a>
      <a href="auth/login.php">Giriş</a>
      <a href="auth/register.php">Kayıt</a>
    </div>
  </div>
</footer>

</main>

<script>
const hamburgerBtn = document.getElementById("hamburgerBtn");
const mobileMenu = document.getElementById("mobileMenu");

if (hamburgerBtn && mobileMenu) {
  hamburgerBtn.addEventListener("click", () => {
    mobileMenu.classList.toggle("open");
  });

  document.querySelectorAll(".mobile-menu a").forEach(link => {
    link.addEventListener("click", () => {
      mobileMenu.classList.remove("open");
    });
  });
}
</script>

</body>
</html>
