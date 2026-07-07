/* companies.js
  - Şehir gir -> companies_api.php?action=list&city=...
  - Kartları bas
  - Başvur -> modal aç
  - Gönder -> fetch POST companies.php?action=apply
*/

const filterForm   = document.getElementById("filterForm");
const studentCity  = document.getElementById("studentCity");
const filterMsg    = document.getElementById("filterMsg");
const companyGrid  = document.getElementById("companyGrid");

// Modal
const modal = document.getElementById("applyModal");
const modalCompanyName = document.getElementById("modalCompanyName");
const companyIdInput = document.getElementById("company_id");
const modalClose = document.getElementById("modalClose");
const xClose = document.getElementById("xClose");
const cancelBtn = document.getElementById("cancelBtn");
const applyForm = document.getElementById("applyForm");
const modalAlert = document.getElementById("modalAlert");

function showFilterMsg(text, ok=false){
  filterMsg.style.display = "block";
  filterMsg.textContent = (ok ? "✅ " : "❌ ") + text;
}

function escapeHtml(str){
  return String(str)
    .replaceAll("&","&amp;")
    .replaceAll("<","&lt;")
    .replaceAll(">","&gt;")
    .replaceAll('"',"&quot;")
    .replaceAll("'","&#039;");
}

function renderCompanies(companies){
  companyGrid.innerHTML = "";

  if (!companies || companies.length === 0){
    companyGrid.innerHTML = `<div class="alert">Bu konumda şirket bulunamadı.</div>`;
    return;
  }

  companies.forEach(c => {
    const el = document.createElement("article");
    el.className = "card";
    el.innerHTML = `
      <div class="card__top">
        <h2 class="card__title">${escapeHtml(c.company_name)}</h2>
        <span class="badge">${escapeHtml(c.field || "Staj")}</span>
      </div>
      <p class="meta"><b>Konum:</b> ${escapeHtml(c.location || "-")}</p>
      <p class="desc">${escapeHtml(c.description || "")}</p>
      <button class="btn btn--primary btn--full openApply"
        data-company-id="${c.id}"
        data-company-name="${escapeHtml(c.company_name)}">
        Başvur
      </button>
    `;
    companyGrid.appendChild(el);
  });

  // Başvur butonlarına tıklama
  document.querySelectorAll(".openApply").forEach(btn => {
    btn.addEventListener("click", () => {
      openModal(btn.dataset.companyId, btn.dataset.companyName);
    });
  });
}

async function readJsonResponse(res){
  const text = await res.text();

  try {
    return JSON.parse(text);
  } catch (e) {
    console.error("JSON yerine gelen cevap:", text);
    throw new Error("Sunucu JSON döndürmedi. API dosya yolu veya PHP hatası kontrol edilmeli.");
  }
}

async function fetchCompaniesByCity(city){
  const dept = document.getElementById("studentDept").value.trim();
  const url = `companies_api.php?action=list&city=${encodeURIComponent(city)}&department=${encodeURIComponent(dept)}`;
  const res = await fetch(url, { credentials: "same-origin" });
  const data = await readJsonResponse(res);

  if (!res.ok || !data.ok){
    throw new Error(data.message || "Şirketler alınamadı.");
  }
  return data.companies || [];
}

filterForm.addEventListener("submit", async (e) => {
  e.preventDefault();

  const city = studentCity.value.trim();
  if (!city){
    showFilterMsg("Şehir girmeniz gerekiyor.");
    return;
  }

  try{
    showFilterMsg("Şirketler getiriliyor...", true);
    const companies = await fetchCompaniesByCity(city);
    renderCompanies(companies);
    showFilterMsg(`${city} konumunda ${companies.length} şirket bulundu.`, true);
  }catch(err){
    showFilterMsg(err.message, false);
  }
});

function openModal(companyId, companyName){
  companyIdInput.value = companyId;
  modalCompanyName.textContent = "Şirket: " + companyName;

  modal.classList.add("show");
  modal.setAttribute("aria-hidden", "false");

  modalAlert.style.display = "none";
  modalAlert.textContent = "";

  // modal açılınca yukarıdan başlat (kullanıcı en üstü görsün)
  const content = modal.querySelector(".modal__content");
  if (content) content.scrollTop = 0;
}

function closeModal(){
  modal.classList.remove("show");
  modal.setAttribute("aria-hidden", "true");
}

modalClose.addEventListener("click", closeModal);
xClose.addEventListener("click", closeModal);
cancelBtn.addEventListener("click", closeModal);

// Başvuru gönder
applyForm.addEventListener("submit", async (e) => {
  e.preventDefault();

  // required alanlar dolu mu?
  if (!applyForm.checkValidity()){
    applyForm.reportValidity();
    return;
  }

  const formData = new FormData(applyForm);

  try{
    const res = await fetch("companies_api.php?action=apply", {
      method: "POST",
      body: formData,
      credentials: "same-origin"
    });

    const data = await readJsonResponse(res);

    if (!res.ok || !data.ok){
      modalAlert.style.display = "block";
      modalAlert.textContent = "❌ " + ((data && data.message) ? data.message : "Kayıt başarısız.");
      return;
    }

    modalAlert.style.display = "block";
    modalAlert.textContent = "✅ " + (data.message || "Başvuru kaydedildi.");

    // İstersen burada başvurulan şirket kartını pasif yapabiliriz
    setTimeout(() => closeModal(), 900);

  }catch(err){
    modalAlert.style.display = "block";
    modalAlert.textContent = "❌ " + (err.message || "Bağlantı hatası. companies_api.php çalışıyor mu kontrol et.");
  }
});
