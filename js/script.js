/**
 * Anggrek Bondowoso — Main Interactive Script
 */

function formatRupiah(amount) {
  return "Rp. " + Number(amount).toLocaleString("id-ID");
}

function initMobileMenu() {
  const toggle = document.querySelector(".navbar__toggle");
  const menu = document.querySelector(".navbar__menu");
  if (!toggle || !menu) return;

  toggle.addEventListener("click", () => {
    const isOpen = menu.classList.toggle("is-open");
    toggle.setAttribute("aria-expanded", String(isOpen));
  });

  menu.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => {
      menu.classList.remove("is-open");
      toggle.setAttribute("aria-expanded", "false");
    });
  });
}

/* ==========================================================================
   Beranda: Carousel Produk & FAQ
   ========================================================================== */

function initHomeCarousel() {
  const track = document.getElementById("homeCarouselTrack");
  const dotsWrap = document.getElementById("homeCarouselDots");
  const prevBtn = document.getElementById("homeCarouselPrev");
  const nextBtn = document.getElementById("homeCarouselNext");
  if (!track || !dotsWrap || !prevBtn || !nextBtn || typeof PRODUCTS_DATA === "undefined") {
    return;
  }

  const availableOpaque = PRODUCTS_DATA.filter((item) => item.available && !item.hasAlpha);
  const availableAlpha = PRODUCTS_DATA.filter((item) => item.available && item.hasAlpha);
  const featuredProducts = [];
  const pairCount = Math.min(availableOpaque.length, availableAlpha.length);

  // Pasangkan foto berlatar putih dengan kartu putih, dan foto transparan (RGBA) dengan kartu hijau tua (#2E3E31)
  for (let i = 0; i < pairCount; i++) {
    featuredProducts.push(availableOpaque[i], availableAlpha[i]);
  }
  if (featuredProducts.length === 0) {
    featuredProducts.push(...PRODUCTS_DATA.filter((item) => item.available).slice(0, 6));
  }

  let activeIndex = 0;

  function renderSlides() {
    track.innerHTML = "";
    const total = featuredProducts.length;

    const visibleCount = Math.min(4, total);
    for (let offset = 0; offset < visibleCount; offset++) {
      const idx = (activeIndex + offset) % total;
      const product = featuredProducts[idx];
      const isGreen = Boolean(product.hasAlpha);
      const isHighlighted = offset === 1;

      const slide = document.createElement("a");
      slide.href = `detail-produk.html?id=${encodeURIComponent(product.id)}`;
      slide.className = [
        "home-product-slide",
        isGreen ? "home-product-slide--green" : "home-product-slide--white",
        isHighlighted ? "is-featured" : ""
      ]
        .filter(Boolean)
        .join(" ");

      slide.innerHTML = `
        <div class="home-product-slide__box">
          <img class="home-product-slide__img" src="${product.image}" alt="${product.name}" loading="lazy">
        </div>
        <span class="home-product-slide__name">${product.name}</span>
      `;
      track.appendChild(slide);
    }

    dotsWrap.innerHTML = "";
    const dotCount = Math.min(4, total);
    for (let i = 0; i < dotCount; i++) {
      const dot = document.createElement("button");
      dot.type = "button";
      dot.className = `carousel-dot ${activeIndex % dotCount === i ? "is-active" : ""}`;
      dot.setAttribute("aria-label", `Slide ${i + 1}`);
      dot.addEventListener("click", () => {
        activeIndex = i;
        renderSlides();
      });
      dotsWrap.appendChild(dot);
    }
  }

  prevBtn.addEventListener("click", () => {
    activeIndex = (activeIndex - 1 + featuredProducts.length) % featuredProducts.length;
    renderSlides();
  });

  nextBtn.addEventListener("click", () => {
    activeIndex = (activeIndex + 1) % featuredProducts.length;
    renderSlides();
  });

  renderSlides();
}

function initFaqSection() {
  const faqList = document.getElementById("faqList");
  const searchInput = document.getElementById("faqSearchInput");
  const emptyState = document.getElementById("faqEmptyState");
  if (!faqList || typeof FAQ_ITEMS === "undefined") return;

  faqList.innerHTML = FAQ_ITEMS.map(
    (item, idx) => `
      <div class="faq-item" data-question="${item.question.toLowerCase()}">
        <button class="faq-item__trigger" type="button" aria-expanded="false" aria-controls="faq-panel-${idx}">
          <span>${item.question}</span>
          <svg class="faq-item__chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="6 9 12 15 18 9"></polyline>
          </svg>
        </button>
        <div class="faq-item__panel" id="faq-panel-${idx}">
          <div class="faq-item__answer">${item.answer}</div>
        </div>
      </div>
    `
  ).join("");

  const items = Array.from(faqList.querySelectorAll(".faq-item"));

  items.forEach((item) => {
    const trigger = item.querySelector(".faq-item__trigger");
    const panel = item.querySelector(".faq-item__panel");

    trigger.addEventListener("click", () => {
      const isOpen = item.classList.contains("is-open");

      items.forEach((other) => {
        other.classList.remove("is-open");
        other.querySelector(".faq-item__trigger").setAttribute("aria-expanded", "false");
        other.querySelector(".faq-item__panel").style.maxHeight = null;
      });

      if (!isOpen) {
        item.classList.add("is-open");
        trigger.setAttribute("aria-expanded", "true");
        panel.style.maxHeight = panel.scrollHeight + "px";
      }
    });
  });

  if (searchInput) {
    searchInput.addEventListener("input", (e) => {
      const query = e.target.value.trim().toLowerCase();
      let visibleCount = 0;

      items.forEach((item) => {
        const text = item.textContent.toLowerCase();
        const match = text.includes(query);
        item.style.display = match ? "block" : "none";
        if (match) visibleCount++;
      });

      if (emptyState) {
        emptyState.style.display = visibleCount === 0 ? "block" : "none";
      }
    });
  }
}

/* ==========================================================================
   Katalog Produk
   ========================================================================== */

function createCatalogCardHTML(product) {
  const statusClass = product.available
    ? "product-card__status--available"
    : "product-card__status--unavailable";
  const statusText = product.available ? "Tersedia" : "Tidak Tersedia";

  return `
    <article class="product-card ${product.available ? "" : "product-card--unavailable"}">
      <div class="product-card__media">
        <img class="product-card__img" src="${product.image}" alt="${product.name}" loading="lazy">
        <a class="product-card__detail-link" href="detail-produk.html?id=${encodeURIComponent(product.id)}">
          Lihat detail &gt;
        </a>
      </div>
      <div class="product-card__info">
        <div>
          <h3 class="product-card__name">${product.name}</h3>
          <p class="product-card__price">${formatRupiah(product.price)}</p>
        </div>
        <span class="product-card__status ${statusClass}">${statusText}</span>
      </div>
    </article>
  `;
}

function initCatalogPage() {
  const availableGrid = document.getElementById("catalogAvailableGrid");
  const unavailableGrid = document.getElementById("catalogUnavailableGrid");
  if (!availableGrid || !unavailableGrid || typeof PRODUCTS_DATA === "undefined") return;

  const available = PRODUCTS_DATA.filter((p) => p.available);
  const unavailable = PRODUCTS_DATA.filter((p) => !p.available);

  availableGrid.innerHTML = available.map(createCatalogCardHTML).join("");
  unavailableGrid.innerHTML = unavailable.map(createCatalogCardHTML).join("");
}

/* ==========================================================================
   Detail Produk
   ========================================================================== */

function initDetailPage() {
  const detailContainer = document.getElementById("productDetailContainer");
  const recommendTrack = document.getElementById("recommendProductsTrack");
  if (!detailContainer || typeof PRODUCTS_DATA === "undefined") return;

  const params = new URLSearchParams(window.location.search);
  const requestedId = params.get("id");
  const product = PRODUCTS_DATA.find((p) => p.id === requestedId) || PRODUCTS_DATA[0];

  document.title = `${product.name} — Detail Produk | Anggrek Bondowoso`;

  const imgEl = document.getElementById("detailProductImage");
  const titleEl = document.getElementById("detailProductTitle");
  const specsEl = document.getElementById("detailProductSpecs");
  const priceEl = document.getElementById("detailProductPrice");
  const statusEl = document.getElementById("detailProductStatus");

  imgEl.src = product.image;
  imgEl.alt = product.name;
  imgEl.classList.toggle("is-unavailable", !product.available);

  titleEl.textContent = product.name;
  specsEl.innerHTML = `
    <li>ID Anggrek: ${product.idCode}</li>
    <li>Tinggi Plant : ${product.height}</li>
    <li>Jenis: ${product.type}</li>
    <li>Diameter Pot: ${product.potDiameter}</li>
    <li>Jumlah Plant: ${product.plantCount}</li>
    <li>Spike: ${product.spike}</li>
  `;

  priceEl.textContent = formatRupiah(product.price);
  statusEl.textContent = product.available ? "Tersedia" : "Tidak Tersedia";
  statusEl.className = `detail-specs__badge ${
    product.available ? "detail-specs__badge--available" : "detail-specs__badge--unavailable"
  }`;

  if (recommendTrack) {
    const recommendations = PRODUCTS_DATA.filter((p) => p.id !== product.id && p.available).slice(0, 4);
    recommendTrack.innerHTML = recommendations
      .map(
        (item, index) => `
          <a class="recommend-card ${index === 1 ? "is-highlighted" : ""}" href="detail-produk.html?id=${encodeURIComponent(item.id)}">
            <div class="recommend-card__media">
              <img class="recommend-card__img" src="${item.image}" alt="${item.name}" loading="lazy">
            </div>
            <span class="recommend-card__name">${item.name}</span>
          </a>
        `
      )
      .join("");
  }
}

/* ==========================================================================
   Perawatan: Kartu Panduan Carousel
   ========================================================================== */

function initCareGuideCarousel() {
  const textEl = document.getElementById("careGuideText");
  const dotsEl = document.getElementById("careGuideDots");
  const prevBtn = document.getElementById("careGuidePrev");
  const nextBtn = document.getElementById("careGuideNext");
  if (!textEl || !dotsEl || !prevBtn || !nextBtn || typeof CARE_GUIDES === "undefined") {
    return;
  }

  let currentStep = 0;

  function renderGuide() {
    textEl.textContent = CARE_GUIDES[currentStep];
    dotsEl.innerHTML = "";

    CARE_GUIDES.forEach((_, idx) => {
      const dot = document.createElement("button");
      dot.type = "button";
      dot.className = `care-guide-dot ${idx === currentStep ? "is-active" : ""}`;
      dot.setAttribute("aria-label", `Panduan langkah ${idx + 1}`);
      dot.addEventListener("click", () => {
        currentStep = idx;
        renderGuide();
      });
      dotsEl.appendChild(dot);
    });
  }

  prevBtn.addEventListener("click", () => {
    currentStep = (currentStep - 1 + CARE_GUIDES.length) % CARE_GUIDES.length;
    renderGuide();
  });

  nextBtn.addEventListener("click", () => {
    currentStep = (currentStep + 1) % CARE_GUIDES.length;
    renderGuide();
  });

  renderGuide();
}

/* ==========================================================================
   Init
   ========================================================================== */

document.addEventListener("DOMContentLoaded", () => {
  initMobileMenu();
  initHomeCarousel();
  initFaqSection();
  initCatalogPage();
  initDetailPage();
  initCareGuideCarousel();
});
