const IMG = "assets/img/";
const $ = (s, r=document) => r.querySelector(s);
const $$ = (s, r=document) => [...r.querySelectorAll(s)];
const CHEV = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>';
const ARROW = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg>';

/* Navbar mobile */
const tg = $(".nav-toggle");
if (tg) tg.addEventListener("click", () => $(".nav-links").classList.toggle("show"));

/* Carousel generik: track yang bisa digeser + panah + titik */
function initCarousel(root){
  const track = $(".car-track", root), prev = $(".prev", root), next = $(".next", root), dots = $(".dots", root);
  if(!track) return;
  const items = $$(".car-item", track);
  const step = () => (items[1] ? items[1].offsetLeft - items[0].offsetLeft : track.clientWidth);
  const pages = () => Math.max(1, Math.min(4, Math.ceil((track.scrollWidth - 4) / track.clientWidth)));
  function drawDots(){
    if(!dots) return;
    const n = pages(); dots.innerHTML = "";
    for(let i=0;i<n;i++) dots.appendChild(document.createElement("i"));
    update();
  }
  function update(){
    const max = track.scrollWidth - track.clientWidth;
    const p = max <= 0 ? 0 : track.scrollLeft / max;
    if(dots){ const d = $$("i", dots); d.forEach((x,i)=>x.classList.toggle("on", i === Math.round(p*(d.length-1)))); }
    if(prev) prev.disabled = track.scrollLeft <= 2;
    if(next) next.disabled = track.scrollLeft >= max - 2;
  }
  if(prev) prev.addEventListener("click", () => track.scrollBy({left:-step()*2}));
  if(next) next.addEventListener("click", () => track.scrollBy({left: step()*2}));
  track.addEventListener("scroll", update, {passive:true});
  window.addEventListener("resize", drawDots);
  drawDots();
}

/* Beranda */
const car = $("#carousel-beranda");
if(car){
  $(".car-track", car).innerHTML = BERANDA_PRODUK.map(b => {
    const p = PRODUK.find(x => x.id === b.id);
    return `<a class="car-item" href="detail.html?id=${p.id}"><div class="car-card ${b.bg}"><img src="${IMG+p.foto}" alt="${p.nama}" loading="lazy"></div><h3>${p.nama}</h3></a>`;
  }).join("");
  initCarousel(car);
}
const faq = $("#faq-list");
if(faq){
  faq.innerHTML = FAQ.map(f => `<div class="faq-item"><button class="faq-q" aria-expanded="false"><span>${f.q}</span>${CHEV}</button><div class="faq-a"><p>${f.a}</p></div></div>`).join("");
  faq.addEventListener("click", e => {
    const q = e.target.closest(".faq-q"); if(!q) return;
    const it = q.parentElement, a = $(".faq-a", it), open = it.classList.toggle("open");
    q.setAttribute("aria-expanded", open); a.style.maxHeight = open ? a.scrollHeight + "px" : 0;
  });
  $("#faq-cari").addEventListener("input", e => {
    const k = e.target.value.trim().toLowerCase(); let n = 0;
    $$(".faq-item", faq).forEach(it => {
      const ok = !k || it.textContent.toLowerCase().includes(k);
      it.style.display = ok ? "" : "none"; if(ok) n++;
    });
    $("#faq-kosong").style.display = n ? "none" : "block";
  });
}

/* Katalog */
function kartuProduk(p){
  return `<a class="produk ${p.status?"":"habis"}" href="detail.html?id=${p.id}">
    <div class="foto"><img src="${IMG+p.foto}" alt="${p.nama}" loading="lazy"><span class="lihat">Lihat detail ${ARROW}</span></div>
    <div class="info"><span>${p.nama}</span><span class="status ${p.status?"":"habis"}">${p.status?"Tersedia":"Tidak Tersedia"}</span></div>
    <div class="harga">${p.harga}</div></a>`;
}
const gA = $("#grid-tersedia"), gB = $("#grid-habis");
if(gA) gA.innerHTML = PRODUK.filter(p=>p.status).map(kartuProduk).join("");
if(gB) gB.innerHTML = PRODUK.filter(p=>!p.status).map(kartuProduk).join("");

/* Detail */
const det = $("#detail");
if(det){
  const id = parseInt(new URLSearchParams(location.search).get("id")) || 1;
  const p = PRODUK.find(x => x.id === id) || PRODUK[0];
  document.title = p.nama + " - Anggrek Bondowoso";
  det.innerHTML = `<div class="foto-besar"><img src="${IMG+p.foto}" alt="${p.nama}"></div>
    <div><h2>${p.nama.toUpperCase()}</h2>
    <dl><div><dt>ID Anggrek</dt><dd>${p.nama}</dd></div><div><dt>Tinggi Plant</dt><dd>${p.tinggi}</dd></div>
    <div><dt>Jenis</dt><dd>${p.jenis}</dd></div><div><dt>Diameter Pot</dt><dd>${p.pot}</dd></div>
    <div><dt>Jumlah Plant</dt><dd>${p.jumlah}</dd></div><div><dt>Spike</dt><dd>${p.spike}</dd></div></dl>
    <a class="btn-wa ${p.status?"":"off"}" target="_blank" rel="noopener" href="https://wa.me/${NOMOR_WA}?text=${encodeURIComponent("Halo Anggrek Bondowoso, saya tertarik dengan anggrek "+p.nama+" (no. "+p.id+")")}">${p.status?"Pesan via WhatsApp":"Tidak Tersedia"}</a></div>`;
  const rek = $("#rekomendasi");
  $(".car-track", rek).innerHTML = PRODUK.filter(x => x.id !== p.id).map(x =>
    `<a class="car-item" href="detail.html?id=${x.id}"><div class="car-card bg-putih"><img src="${IMG+x.foto}" alt="${x.nama}" loading="lazy"></div><h3>${x.nama}</h3></a>`).join("");
  initCarousel(rek);
}

/* Perawatan: kartu panduan */
const kp = $("#kartu-panduan");
if(kp){
  let i = 0; const txt = $(".txt", kp), step = $(".step", kp), dots = $(".dots", kp);
  dots.innerHTML = KARTU_PANDUAN.map(()=>"<i></i>").join("");
  const show = n => {
    i = (n + KARTU_PANDUAN.length) % KARTU_PANDUAN.length;
    txt.style.opacity = 0;
    setTimeout(() => { txt.textContent = KARTU_PANDUAN[i]; step.textContent = "Langkah " + (i+1) + " / " + KARTU_PANDUAN.length; txt.style.opacity = 1; }, 150);
    $$("i", dots).forEach((d,k)=>d.classList.toggle("on", k===i));
  };
  $(".prev", kp).addEventListener("click", () => show(i-1));
  $(".next", kp).addEventListener("click", () => show(i+1));
  txt.textContent = KARTU_PANDUAN[0]; step.textContent = "Langkah 1 / " + KARTU_PANDUAN.length; $$("i", dots)[0].classList.add("on");
}
