/* ==========================================================
   index.js
   - Sayfa içi yumuşak kaydırma (smooth scroll)
   - Mobil menü aç/kapat
   - "Chatbotu Aç" butonuna şimdilik bilgi mesajı
   ========================================================== */

/* 1) Sayfa içi linklere (anchor) yumuşak kaydırma ekliyoruz */
document.querySelectorAll('a[href^="#"]').forEach(link => {
  link.addEventListener('click', (e) => {
    const id = link.getAttribute('href');
    if (!id || id === "#") return;

    const target = document.querySelector(id);
    if (!target) return;

    // Default davranışı iptal edip smooth scroll yapıyoruz
    e.preventDefault();
    target.scrollIntoView({ behavior: "smooth", block: "start" });

    // Mobil menü açıksa tıklayınca kapansın
    closeMobileMenu();
  });
});

/* 2) Mobil menü aç/kapat */
const hamburgerBtn = document.getElementById("hamburgerBtn");
const mobileMenu = document.getElementById("mobileMenu");

function toggleMobileMenu(){
  if (!mobileMenu) return;
  mobileMenu.classList.toggle("mobile-menu--open");
}

function closeMobileMenu(){
  if (!mobileMenu) return;
  mobileMenu.classList.remove("mobile-menu--open");
}

if(hamburgerBtn){
  hamburgerBtn.addEventListener("click", toggleMobileMenu);
}

/* 3) Chatbot butonu (şimdilik demo) */
const openChatBtn = document.getElementById("openChatBtn");
if(openChatBtn){
  openChatBtn.addEventListener("click", (e) => {
    e.preventDefault();
    alert("Chatbot sayfasını bir sonraki adımda yapacağız: chatbot.php + API bağlantısı.");
  });
}

/* 4) Dışarı tıklayınca mobil menüyü kapat (kullanışlı UX) */
document.addEventListener("click", (e) => {
  // Menü açık değilse veya mobil menü yoksa işlem yapma
  if (!mobileMenu || !mobileMenu.classList.contains("mobile-menu--open")) return;

  const clickedInsideMenu = mobileMenu.contains(e.target);
  const clickedHamburger = hamburgerBtn && hamburgerBtn.contains(e.target);

  if(!clickedInsideMenu && !clickedHamburger){
    closeMobileMenu();
  }
});
