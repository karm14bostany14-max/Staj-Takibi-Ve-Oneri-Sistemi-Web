<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AI Chatbot | Staj Pusulası</title>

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

.container{
  width:min(1180px,calc(100% - 36px));
  margin:auto;
}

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

.brand__logo{
  width:46px;
  height:46px;
  object-fit:contain;
}

.brand b{color:var(--orange)}

.menu,
.nav__actions{
  display:flex;
  align-items:center;
  gap:10px;
}

.menu a{
  color:var(--muted);
  padding:12px 15px;
  border-radius:14px;
  font-weight:800;
  transition:.2s;
}

.menu a:hover,
.menu a.active{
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
  cursor:pointer;
}

.btn:hover{
  transform:translateY(-2px);
  filter:brightness(1.08);
}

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

/* PAGE HEAD */
.main{
  min-height:calc(100vh - 82px);
}

.hero-small{
  padding:54px 0 24px;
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
  margin-bottom:18px;
}

.kicker__dot{
  width:10px;
  height:10px;
  border-radius:50%;
  background:var(--blue);
  box-shadow:0 0 24px var(--blue);
}

.page-title{
  margin:0;
  font-size:clamp(36px,5vw,58px);
  line-height:1.05;
  font-weight:900;
  letter-spacing:-1.5px;
}

.page-title span{
  color:var(--orange);
}

.page-sub{
  max-width:720px;
  color:var(--muted);
  line-height:1.8;
  font-size:17px;
  font-weight:600;
  margin:18px 0 0;
}

/* CHAT */
.chat-section{
  padding:28px 0 70px;
}

.chat-container{
  width:100%;
  min-height:650px;
  height:calc(100vh - 280px);
  max-height:780px;
  display:flex;
  flex-direction:column;
  overflow:hidden;
  border-radius:30px;
  background:
    radial-gradient(600px 300px at 90% 0%, rgba(49,167,255,.17), transparent 55%),
    linear-gradient(180deg,var(--card),var(--card2));
  border:1px solid var(--border);
  box-shadow:0 30px 90px rgba(0,0,0,.42);
  backdrop-filter:blur(18px);
}

.chat-header{
  min-height:96px;
  padding:22px 24px;
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:18px;
  border-bottom:1px solid var(--border);
  background:rgba(0,0,0,.18);
}

.chat-title{
  display:flex;
  align-items:center;
  gap:15px;
}

.bot-avatar{
  width:56px;
  height:56px;
  border-radius:18px;
  display:flex;
  align-items:center;
  justify-content:center;
  font-weight:900;
  color:#fff;
  background:linear-gradient(135deg,var(--orange),#ff5a00);
  box-shadow:0 14px 40px rgba(255,138,31,.25);
}

.chat-title h2{
  margin:0 0 5px;
  font-size:26px;
  font-weight:900;
  letter-spacing:-.5px;
}

.chat-title p{
  margin:0;
  color:var(--muted);
  line-height:1.5;
  font-weight:600;
}

.status-pill{
  padding:9px 13px;
  border-radius:999px;
  background:rgba(34,197,94,.13);
  border:1px solid rgba(34,197,94,.30);
  color:#bbf7d0;
  font-weight:900;
  font-size:13px;
  white-space:nowrap;
}

.chat-box{
  flex:1;
  padding:24px;
  overflow-y:auto;
  display:flex;
  flex-direction:column;
  gap:16px;
  scroll-behavior:smooth;
}

.chat-box::-webkit-scrollbar{width:8px}
.chat-box::-webkit-scrollbar-track{background:rgba(255,255,255,.04)}
.chat-box::-webkit-scrollbar-thumb{
  background:rgba(49,167,255,.35);
  border-radius:999px;
}

.message-row{
  display:flex;
  align-items:flex-start;
  gap:12px;
  max-width:82%;
}

.bot-row{align-self:flex-start}

.user-row{
  align-self:flex-end;
  flex-direction:row-reverse;
}

.message-avatar{
  width:40px;
  height:40px;
  flex:0 0 40px;
  border-radius:14px;
  display:flex;
  align-items:center;
  justify-content:center;
  background:rgba(49,167,255,.13);
  border:1px solid rgba(49,167,255,.25);
}

.bot-message,
.user-message{
  padding:15px 17px;
  border-radius:18px;
  line-height:1.7;
  font-weight:650;
  box-shadow:0 14px 34px rgba(0,0,0,.18);
}

.bot-message{
  background:rgba(255,255,255,.075);
  border:1px solid rgba(255,255,255,.11);
  color:rgba(234,240,255,.92);
  border-top-left-radius:6px;
}

.user-message{
  background:linear-gradient(135deg,var(--blue),#2563eb);
  color:#fff;
  border-top-right-radius:6px;
}

.chat-form{
  padding:18px;
  display:flex;
  align-items:center;
  gap:12px;
  border-top:1px solid var(--border);
  background:rgba(0,0,0,.20);
}

.chat-form input{
  flex:1;
  min-height:52px;
  border-radius:17px;
  border:1px solid var(--border);
  outline:none;
  background:rgba(0,0,0,.24);
  color:var(--text);
  padding:0 16px;
  font-size:15px;
  font-weight:700;
}

.chat-form input::placeholder{
  color:rgba(234,240,255,.42);
}

.chat-form input:focus{
  border-color:rgba(49,167,255,.45);
  box-shadow:0 0 0 4px rgba(49,167,255,.10);
}

.chat-form button{
  min-height:52px;
  padding:0 22px;
  border-radius:17px;
  border:1px solid rgba(255,138,31,.35);
  background:linear-gradient(135deg,var(--orange),#ff5a00);
  color:#fff;
  font-weight:900;
  cursor:pointer;
  transition:.25s;
  box-shadow:0 14px 40px rgba(255,138,31,.22);
}

.chat-form button:hover{
  transform:translateY(-2px);
  filter:brightness(1.08);
}

/* FOOTER */
.footer{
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

.footer__brand{
  font-size:20px;
  font-weight:900;
}

.footer__brand span{
  color:var(--muted);
  font-size:14px;
}

.footer__links{
  display:flex;
  gap:16px;
  flex-wrap:wrap;
}

.footer__links a{
  color:var(--muted);
  font-weight:800;
}

.footer__links a:hover{
  color:white;
}

/* RESPONSIVE */
@media(max-width:820px){
  .menu,
  .nav__actions{
    display:none;
  }

  .hamburger{
    display:block;
  }

  .chat-header{
    align-items:flex-start;
    flex-direction:column;
    min-height:auto;
  }

  .status-pill{
    width:100%;
    text-align:center;
  }

  .message-row{
    max-width:100%;
  }

  .chat-container{
    height:calc(100vh - 250px);
    min-height:600px;
  }
}

@media(max-width:560px){
  .container{
    width:min(100% - 24px,1180px);
  }

  .brand{
    font-size:20px;
  }

  .brand__logo{
    width:40px;
    height:40px;
  }

  .hero-small{
    padding:36px 0 18px;
  }

  .page-title{
    font-size:34px;
  }

  .page-sub{
    font-size:15px;
  }

  .chat-section{
    padding:18px 0 42px;
  }

  .chat-container{
    min-height:620px;
    height:calc(100vh - 210px);
    border-radius:22px;
  }

  .chat-title{
    align-items:flex-start;
  }

  .bot-avatar{
    width:48px;
    height:48px;
    border-radius:15px;
  }

  .chat-title h2{
    font-size:21px;
  }

  .chat-title p{
    font-size:14px;
  }

  .chat-box{
    padding:16px;
  }

  .chat-form{
    flex-direction:column;
    padding:14px;
  }

  .chat-form input,
  .chat-form button{
    width:100%;
  }

  .bot-message,
  .user-message{
    font-size:14px;
  }
}
</style>
</head>

<body>

<header class="header">
  <div class="container nav">
    <a class="brand" href="../index.php">
      <img class="brand__logo" src="../assets/images/logo.png" alt="Staj Pusulası Logo">
      <span>Staj <b>Pusulası</b></span>
    </a>

    <nav class="menu">
      <a href="../index.php">Ana Sayfa</a>
      <a href="../student/companies.php">Stajlar</a>
      <a class="active" href="chatbot.php">Chatbot</a>
    </nav>

    <div class="nav__actions">
      <a class="btn btn--ghost" href="../auth/login.php">Giriş</a>
      <a class="btn btn--primary" href="../auth/register.php">Kayıt Ol</a>
    </div>

    <button class="hamburger" id="hamburgerBtn">☰</button>
  </div>

  <div class="mobile-menu" id="mobileMenu">
    <a href="../index.php">Ana Sayfa</a>
    <a href="../student/companies.php">Stajlar</a>
    <a href="chatbot.php">Chatbot</a>
    <a href="../auth/login.php">Giriş</a>
    <a href="../auth/register.php">Kayıt Ol</a>
  </div>
</header>

<main class="main">

  <section class="hero-small">
    <div class="container">
      <div class="kicker">
        <span class="kicker__dot"></span>
        AI Asistan
      </div>

      <h1 class="page-title">
        AI <span>Staj Asistanı</span>
      </h1>

      <p class="page-sub">
        Staj başvuruları, şirketler, sistem kullanımı ve süreçlerle ilgili sorularını hızlıca sorabilirsin.
      </p>
    </div>
  </section>

  <section class="chat-section">
    <div class="container">

      <div class="chat-container">

        <div class="chat-header">
          <div class="chat-title">
            <div class="bot-avatar">AI</div>
            <div>
              <h2>AI Staj Asistanı</h2>
              <p>Staj başvuruları, şirketler ve sistem kullanımı hakkında yardımcı olur.</p>
            </div>
          </div>

          <div class="status-pill">Online</div>
        </div>

        <div class="chat-box" id="chatBox">
          <div class="message-row bot-row">
            <div class="message-avatar">🤖</div>
            <div class="bot-message">
              Merhaba 👋 Ben AI Staj Asistanı. Staj başvurusu, şirketler ve sistem kullanımı hakkında soru sorabilirsin.
            </div>
          </div>
        </div>

        <form class="chat-form" id="chatForm">
          <input 
            type="text" 
            id="userMessage" 
            placeholder="Mesajınızı yazın..."
            autocomplete="off"
            required
          >
          <button type="submit">Gönder</button>
        </form>

      </div>

    </div>
  </section>

</main>

<footer class="footer">
  <div class="container footer__grid">
    <div class="footer__brand">Staj Pusulası <span>© 2026</span></div>

    <div class="footer__links">
      <a href="../index.php">Ana Sayfa</a>
      <a href="../student/companies.php">Stajlar</a>
      <a href="chatbot.php">Chatbot</a>
      <a href="../auth/login.php">Giriş</a>
      <a href="../auth/register.php">Kayıt</a>
    </div>
  </div>
</footer>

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

<script src="chatbot.js"></script>
</body>
</html>