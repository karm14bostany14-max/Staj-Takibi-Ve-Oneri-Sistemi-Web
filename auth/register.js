/* register.js
   - Mobil menü aç/kapat
   - Dışarı tıklayınca menüyü kapat
*/

const hamburgerBtn = document.getElementById("hamburgerBtn");
const mobileMenu = document.getElementById("mobileMenu");

function toggleMobileMenu(){
  mobileMenu.classList.toggle("mobile-menu--open");
}
function closeMobileMenu(){
  mobileMenu.classList.remove("mobile-menu--open");
}

if (hamburgerBtn){
  hamburgerBtn.addEventListener("click", toggleMobileMenu);
}

document.addEventListener("click", (e) => {
  if (!mobileMenu.classList.contains("mobile-menu--open")) return;

  const clickedInsideMenu = mobileMenu.contains(e.target);
  const clickedHamburger = hamburgerBtn && hamburgerBtn.contains(e.target);

  if (!clickedInsideMenu && !clickedHamburger){
    closeMobileMenu();
  }
});
