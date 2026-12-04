<?php

require_once "config/database.php";

// 5 produk tersedia terbaru untuk carousel "Produk Kami"
$query = mysqli_query($conn, query_produk("WHERE p.status = 'tersedia'", "p.id DESC", "LIMIT 5"));
$produk = [];
while ($row = mysqli_fetch_assoc($query)) {
    $produk[] = $row;
}

$halaman = 'beranda';
$judul   = 'Beranda';
require "includes/header.php";

?>

<div class="page-bg">

<style>
/* ===== Tentang singkat: kartu rapi + interaktif ===== */
.about-singkat {
    display: flex !important;
    align-items: center;
    gap: 64px !important;
    margin: 80px auto 50px !important;
    padding: 48px 56px;
    background: linear-gradient(135deg, #ffffff 0%, #f6f2fa 100%);
    border-radius: 28px;
    box-shadow: 0 10px 40px rgba(102, 64, 134, .14);
    position: relative;
    overflow: hidden;
}
.about-singkat::after {
    content: "";
    position: absolute;
    right: -90px; top: -90px;
    width: 260px; height: 260px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(157,155,191,.35), rgba(157,155,191,0) 70%);
    pointer-events: none;
}
.about-singkat .foto-wrap {
    position: relative;
    flex: 0 0 380px;
    width: 380px;
    height: 460px;
}
.about-singkat .foto-wrap::before {
    content: "";
    position: absolute;
    left: -16px; bottom: -16px;
    width: 100%; height: 100%;
    border-radius: 22px;
    background: linear-gradient(135deg, #9D9BBF, #664086);
    opacity: .35;
    transition: transform .4s ease, opacity .4s ease;
}
.about-singkat .foto-wrap:hover::before { transform: translate(-6px, 6px); opacity: .5; }
.about-singkat .foto {
    position: relative;
    flex: none !important;
    width: 100% !important;
    height: 100% !important;
    border-radius: 22px;
    overflow: hidden;
    cursor: zoom-in;
    box-shadow: 0 14px 32px rgba(0,0,0,.25);
    transition: transform .4s ease, box-shadow .4s ease;
}
.about-singkat .foto:hover {
    transform: translateY(-6px) scale(1.02);
    box-shadow: 0 22px 46px rgba(102, 64, 134, .38);
}
.about-singkat .foto img { transition: transform .6s ease; }
.about-singkat .foto:hover img { transform: scale(1.06); }
.foto-hint {
    position: absolute;
    left: 50%; bottom: 14px;
    transform: translate(-50%, 10px);
    background: rgba(0,0,0,.6);
    color: #fff;
    font-family: var(--font-kecil);
    font-size: 12px;
    padding: 6px 14px;
    border-radius: 20px;
    opacity: 0;
    white-space: nowrap;
    transition: opacity .3s ease, transform .3s ease;
}
.about-singkat .foto:hover .foto-hint { opacity: 1; transform: translate(-50%, 0); }

.about-teks { position: relative; z-index: 1; flex: 1; }
.about-label {
    display: inline-block;
    background: #0E4D4E;
    color: #fff;
    font-family: var(--font-kecil);
    font-size: 12px;
    letter-spacing: 1.5px;
    padding: 4px 16px;
    border-radius: 20px;
    margin-bottom: 14px;
}
.about-teks h2 {
    font-style: italic;
    font-size: 36px;
    line-height: 1.15;
    letter-spacing: 1px;
    color: #111;
    margin-bottom: 0;
}
.garis-kiri {
    display: block;
    width: 64px; height: 3px;
    background: #7F5D9B;
    border-radius: 3px;
    margin: 16px 0 20px;
}
.about-teks p { font-size: 16.5px; line-height: 1.7; margin-bottom: 16px; color: #333; }

.btn-baca {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    margin-top: 10px;
    padding: 12px 28px;
    border-radius: 25px;
    border: 2px solid #664086;
    color: #664086;
    font-family: var(--font-judul);
    font-weight: 600;
    font-size: 17px;
    position: relative;
    overflow: hidden;
    z-index: 0;
    transition: color .35s ease, transform .25s ease, box-shadow .35s ease;
}
.btn-baca::before {
    content: "";
    position: absolute;
    inset: 0;
    background: #664086;
    transform: translateX(-101%);
    transition: transform .4s ease;
    z-index: -1;
}
.btn-baca .panah { display: inline-block; transition: transform .3s ease; }
.btn-baca:hover { color: #fff; box-shadow: 0 8px 20px rgba(102,64,134,.35); transform: translateY(-2px); }
.btn-baca:hover::before { transform: translateX(0); }
.btn-baca:hover .panah { transform: translateX(6px); }
.btn-baca:active { transform: translateY(0) scale(.97); }

/* ===== Tombol Hubungi Kami (FAQ) ===== */
.btn-hubungi {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    margin-top: 6px;
    padding: 13px 30px;
    border-radius: 25px;
    background: #0E4D4E;
    color: #fff !important;
    font-family: var(--font-judul);
    font-weight: 600;
    font-size: 17px;
    border: 2px solid #0E4D4E;
    position: relative;
    overflow: hidden;
    z-index: 0;
    box-shadow: 0 6px 16px rgba(14, 77, 78, .25);
    transition: transform .25s ease, box-shadow .35s ease, border-color .35s ease;
}
.btn-hubungi::before {
    content: "";
    position: absolute;
    inset: 0;
    background: #664086;
    transform: translateX(-101%);
    transition: transform .4s ease;
    z-index: -1;
}
.btn-hubungi .ikon-wa {
    display: inline-block;
    font-size: 19px;
    line-height: 1;
    transition: transform .3s ease;
}
.btn-hubungi .panah {
    display: inline-block;
    transition: transform .3s ease;
}
.btn-hubungi:hover {
    transform: translateY(-3px);
    border-color: #664086;
    box-shadow: 0 12px 26px rgba(102, 64, 134, .4);
}
.btn-hubungi:hover::before { transform: translateX(0); }
.btn-hubungi:hover .panah  { transform: translateX(6px); }
.btn-hubungi:hover .ikon-wa { transform: rotate(-12deg) scale(1.15); }
.btn-hubungi:active { transform: translateY(0) scale(.96); }

@keyframes denyut {
    0%   { box-shadow: 0 6px 16px rgba(14,77,78,.25), 0 0 0 0 rgba(14,77,78,.45); }
    70%  { box-shadow: 0 6px 16px rgba(14,77,78,.25), 0 0 0 14px rgba(14,77,78,0); }
    100% { box-shadow: 0 6px 16px rgba(14,77,78,.25), 0 0 0 0 rgba(14,77,78,0); }
}
.btn-hubungi { animation: denyut 2.6s infinite; }
.btn-hubungi:hover { animation: none; }

/* lightbox (tersembunyi sampai foto diklik) */
.lightbox {
    position: fixed;
    inset: 0;
    background: rgba(20, 10, 30, .85);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 100;
    opacity: 0;
    visibility: hidden;
    transition: opacity .3s ease, visibility .3s ease;
    cursor: zoom-out;
}
.lightbox.show { opacity: 1; visibility: visible; }
.lightbox img {
    max-width: 90vw;
    max-height: 88vh;
    border-radius: 18px;
    box-shadow: 0 20px 60px rgba(0,0,0,.6);
    transform: scale(.8);
    transition: transform .4s cubic-bezier(.2, .9, .3, 1.2);
}
.lightbox.show img { transform: scale(1); }
.lb-tutup {
    position: absolute;
    top: 20px; right: 30px;
    background: none;
    border: 0;
    color: #fff;
    font-size: 44px;
    line-height: 1;
    cursor: pointer;
    transition: transform .25s ease;
}
.lb-tutup:hover { transform: rotate(90deg); }

.reveal { opacity: 0; transform: translateY(40px); transition: opacity .8s ease, transform .8s ease; }
.reveal.in { opacity: 1; transform: none; }

@media (max-width: 900px) {
    .about-singkat { flex-direction: column; gap: 40px !important; padding: 32px 24px; }
    .about-singkat .foto-wrap { flex: none; width: 100%; max-width: 380px; height: 420px; }
    .about-teks h2 { font-size: 30px; }
}

/* ===== Hero ringkas: teks kiri, bunga kanan atas, bar fitur di bawah ===== */
.hero-wrap { padding-top: 0; }
.hero-wrap .hero {
    min-height: 460px;
    padding: 64px 56px 170px;
    overflow: hidden;
}
.hero-wrap .hero-text { max-width: 480px; }
.hero-wrap .hero-text h1 { font-size: 44px; margin-bottom: 16px; }
.hero-wrap .hero-text p  { font-size: 17px; }

.hero-wrap .hero-img {
    top: 0; right: 0;
    width: 42%; height: 100%;
    display: flex;
    justify-content: flex-end;
    align-items: flex-start;
    z-index: 1;
    pointer-events: none;
}
.hero-wrap .hero-img img {
    width: 100%; height: 100%;
    max-height: none;
    object-fit: contain;
    object-position: right top;
}

@media (max-width: 900px) {
    .hero-wrap .hero { min-height: 0; padding: 40px 24px 250px; }
    .hero-wrap .hero-text h1 { font-size: 34px; }
    .hero-wrap .hero-text p  { font-size: 16px; }
    .hero-wrap .hero-img { width: 55%; opacity: .25; }
    .hero-wrap .hero-fitur { flex-direction: column; gap: 10px; }
}

.btn-scroll {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    margin-top: 20px;
    padding: 12px 30px;
    border-radius: 30px;
    background: #664086;
    color: #fff !important;
    font-family: var(--font-judul);
    font-weight: 600;
    font-size: 18px;
    border: 2px solid #664086;
    position: relative;
    overflow: hidden;
    z-index: 0;
    box-shadow: 0 8px 20px rgba(102, 64, 134, .35);
    transition: transform .25s ease, box-shadow .35s ease, color .35s ease;
}
.btn-scroll::before {
    content: "";
    position: absolute;
    inset: 0;
    background: #0E4D4E;
    transform: translateY(101%);
    transition: transform .4s ease;
    z-index: -1;
}
.btn-scroll:hover {
    transform: translateY(-3px);
    border-color: #0E4D4E;
    box-shadow: 0 14px 28px rgba(14, 77, 78, .4);
}
.btn-scroll:hover::before { transform: translateY(0); }
.btn-scroll:active { transform: translateY(0) scale(.96); }

.btn-scroll .panah-bawah {
    display: inline-block;
    font-size: 20px;
    line-height: 1;
    animation: pantul 1.4s ease-in-out infinite;
}
@keyframes pantul {
    0%, 100% { transform: translateY(-3px); }
    50%      { transform: translateY(5px); }
}
.btn-scroll:hover .panah-bawah { animation-duration: .7s; }

/* judul tidak tertutup navbar saat di-scroll */
#produk-kami { scroll-margin-top: 30px; }

</style>

<div class="hero-wrap">
    <section class="hero">

        <div class="hero-text">
            <h1>Go On, Grow,<br>Glow</h1>
            <p>“Setiap pertumbuhan dimulai dari hal kecil yang dilakukan dengan konsisten. Kami hadir untuk mempercantik kebun/pekarangan rumah anda.”</p>
            <a href="#produk-kami" class="btn-scroll" id="btnScroll">
                <span>Produk Kami</span>
            </a>
        </div>

        <div class="hero-img">
            <img src="assets/img/hero.png" alt="Anggrek">
        </div>

        <div class="hero-fitur">
            <div><strong>Tanaman Berkualitas</strong><span>Tanaman pilihan dan terawat</span></div>
            <div><strong>Ramah Untuk Pemula</strong><span>Cocok untuk pemula</span></div>
            <div><strong>Tumbuh Sepenuh Hati</strong><span>Perawatan dengan penuh perhatian</span></div>
        </div>

    </section>
</div>

<div class="container">

    <h2 class="judul-section" id="produk-kami">PRODUK KAMI<span class="garis"></span></h2>

    <?php if (count($produk) > 0): ?>
    <div class="produk-kami" id="produkKami">
        <?php foreach ($produk as $p): ?>
            <a href="detail.php?id=<?= $p['id']; ?>" class="pk-item">
                <div class="kotak"><?= tampil_cover($p['cover'], $p['nama']); ?></div>
                <span class="nama"><?= e($p['nama']); ?></span>
            </a>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
        <p class="kosong">Produk belum tersedia.</p>
    <?php endif; ?>

    <section class="about-singkat reveal">
        <div class="foto-wrap">
            <div class="foto" id="fotoAbout" title="Klik untuk memperbesar">
                <?php if (file_exists("assets/img/tentang-beranda.jpg")): ?>
                    <img src="assets/img/tentang-beranda.jpg" alt="Kebun Anggrek Bondowoso" id="fotoAboutImg">
                    <span class="foto-hint">Klik untuk memperbesar</span>
                <?php else: ?>
                    <div class="no-image">Taruh foto di assets/img/tentang-beranda.jpg</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="about-teks">
            <span class="about-label">TENTANG KAMI</span>
            <h2>ANGGREK<br>BONDOWOSO</h2>
            <span class="garis-kiri"></span>
            <p>Anggrek Bondowoso merupakan usaha yang bergerak di bidang penjualan tanaman anggrek yang berlokasi di Bondowoso, Jawa Timur. Kami menyediakan berbagai pilihan tanaman anggrek yang indah dan berkualitas untuk mempercantik ruangan maupun halaman rumah Anda.</p>
            <p>Dengan mengutamakan kualitas dan kepuasan pelanggan, kami berkomitmen untuk menghadirkan keindahan anggrek serta membantu setiap pelanggan menemukan tanaman yang sesuai dengan kebutuhan dan keinginannya.</p>
            <a href="tentang.php" class="btn-baca">Baca Selengkapnya <span class="panah">&rarr;</span></a>
        </div>
    </section>

    <!-- Lightbox foto -->
    <div class="lightbox" id="lightbox" aria-hidden="true">
        <button type="button" class="lb-tutup" id="lbTutup" aria-label="Tutup">&times;</button>
        <img src="" alt="" id="lbImg">
    </div>

</div><!-- penutup .container -->

<div class="faq-wrap">
    <div class="container faq">

        <div class="faq-kiri">
            <span class="faq-label">FAQ</span>
            <h2>Pertanyaan Seputar Anggrek Bondowoso</h2>
            <p>Kami sudah merangkum pertanyaan yang paling sering diajukan oleh pelanggan. Jika pertanyaan kamu belum ada di sini, silakan hubungi kami melalui kontak yang tersedia.</p>
            <a href="kontak.php" class="btn-hubungi">
                <span class="ikon-wa">&#9993;</span>
                <span class="teks">Hubungi Kami</span>
                <span class="panah">&rarr;</span>
            </a>
        </div>

        <div class="faq-panel">
            <input type="text" class="faq-cari" id="faqCari" placeholder="Cari pertanyaan...">

            <div class="faq-item open">
                <button class="faq-q">Apakah semua anggrek di sini asli dari Bondowoso?</button>
                <div class="faq-a">Ya, semua anggrek yang kami jual berasal dari kebun kami di Bondowoso, Jawa Timur. <!-- ubah jawaban sesuai data asli --></div>
            </div>
            <div class="faq-item">
                <button class="faq-q">Bagaimana cara memesan anggrek?</button>
                <div class="faq-a">Pilih anggrek di halaman Katalog, lalu hubungi kami lewat tombol WhatsApp atau halaman Hubungi Kami.</div>
            </div>
            <div class="faq-item">
                <button class="faq-q">Apakah anggrek bisa dikirim ke luar kota atau luar pulau?</button>
                <div class="faq-a">Bisa. Silakan hubungi kami untuk menanyakan jangkauan dan ongkos kirim ke daerah Anda.</div>
            </div>
            <div class="faq-item">
                <button class="faq-q">Berapa lama estimasi pengiriman?</button>
                <div class="faq-a">Estimasi pengiriman bergantung pada tujuan. Hubungi kami untuk informasi lebih lengkap.</div>
            </div>
            <div class="faq-item">
                <button class="faq-q">Apakah anggrek yang dijual sudah berbunga?</button>
                <div class="faq-a">Kondisi tiap anggrek berbeda. Cek foto dan deskripsi pada halaman detail produk, atau tanyakan langsung kepada kami.</div>
            </div>
        </div>

    </div>
</div>

</div>

<script>
// ---------- FAQ ----------
document.querySelectorAll('.faq-q').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var item = btn.parentElement;
        var terbuka = item.classList.contains('open');
        document.querySelectorAll('.faq-item').forEach(function (i) { i.classList.remove('open'); });
        if (!terbuka) item.classList.add('open');
    });
});
document.getElementById('faqCari').addEventListener('input', function () {
    var kata = this.value.toLowerCase();
    document.querySelectorAll('.faq-item').forEach(function (i) {
        i.style.display = i.textContent.toLowerCase().indexOf(kata) > -1 ? '' : 'none';
    });
});

// ---------- Carousel Produk Kami ----------
(function () {
    var wrap = document.getElementById('produkKami');
    if (!wrap) { console.log('Carousel: #produkKami tidak ditemukan'); return; }

    var items = Array.prototype.slice.call(wrap.querySelectorAll('.pk-item'));
    var total = items.length;
    var JEDA  = 3000; // jeda per katalog (ms)
    var half  = Math.floor(total / 2);
    var aktif = 0;
    var timer;

    // gaya dasar langsung dari JS (mengalahkan CSS lama)
    wrap.style.display  = 'block';
    wrap.style.position = 'relative';
    wrap.style.height   = '480px';
    wrap.style.overflow = 'hidden';

    items.forEach(function (it) {
        it.classList.remove('besar');
        it.style.position   = 'absolute';
        it.style.top        = '50%';
        it.style.left       = '50%';
        it.style.margin     = '0';
        it.style.textAlign  = 'center';
        it.style.transition = 'transform .7s ease, opacity .7s ease';
        it.querySelector('.kotak').style.width  = '100%';
        it.querySelector('.kotak').style.transition = 'box-shadow .7s ease';
    });

    function render() {
        var mobile = window.innerWidth < 700;
        var G      = mobile ? 20 : 40;   // jarak antar tepi kotak (px), ubah sesuai selera
        var lebar  = mobile ? 130 : 210;
        var tinggi = mobile ? 170 : 240;

        var S0 = 1.4, S1 = 0.85, S2 = 0.7;   // skala: tengah, samping, ujung

        // posisi tengah tiap lapis, dihitung dari lebar kotak setelah diskalakan
        var x1 = lebar * (S0 / 2 + S1 / 2) + G;
        var x2 = x1 + lebar * (S1 / 2 + S2 / 2) + G;

        items.forEach(function (it, i) {
            var off = ((i - aktif + total + half) % total) - half;
            var a   = Math.abs(off);
            var arah = off < 0 ? -1 : 1;
            var x   = a === 0 ? 0 : a === 1 ? arah * x1 : arah * x2;
            var kotak = it.querySelector('.kotak');
            var nama  = it.querySelector('.nama');

            // item yang melompat dari ujung ke ujung: tanpa animasi
            var lama = it._off;
            var lompat = (lama !== undefined && Math.abs(off - lama) > 1);
            if (lompat) it.style.transition = 'none';

            it.style.width  = lebar + 'px';
            kotak.style.height = tinggi + 'px';
            it.style.transform = 'translate(calc(-50% + ' + x + 'px), -50%) scale(' + (a === 0 ? S0 : a === 1 ? S1 : S2) + ')';
            it.style.opacity   = a === 0 ? 1 : a === 1 ? 0.8 : (mobile ? 0 : 0.45);
            it.style.zIndex    = a === 0 ? 3 : a === 1 ? 2 : 1;
            it.style.pointerEvents = a <= 1 ? 'auto' : 'none';

            kotak.style.boxShadow = a === 0 ? '0 18px 40px rgba(102,64,134,.4)' : '0 4px 14px rgba(0,0,0,.15)';
            nama.style.color = a === 0 ? '#664086' : '#111';
            nama.style.borderBottom = a === 0 ? '2px solid #7F5D9B' : '2px solid transparent';
            nama.style.display = 'inline-block';

            if (lompat) {
                void it.offsetWidth;
                it.style.transition = 'transform .7s ease, opacity .7s ease';
            }
            it._off = off;
        });
    }

    function berhenti() { clearInterval(timer); }
    function mulai() {
        berhenti();
        if (total > 1) timer = setInterval(function () { aktif = (aktif + 1) % total; render(); }, JEDA);
    }

    // klik item samping: pindah ke tengah dulu (klik item tengah baru buka detail)
    items.forEach(function (it, i) {
        it.addEventListener('click', function (e) {
            if (i !== aktif) { e.preventDefault(); aktif = i; render(); mulai(); }
        });
    });

    wrap.addEventListener('mouseenter', berhenti);
    wrap.addEventListener('mouseleave', mulai);
    window.addEventListener('resize', render);

    render();
    mulai();
})();

// ---------- Foto Tentang: lightbox + animasi muncul ----------
(function () {
    var foto  = document.getElementById('fotoAbout');
    var img   = document.getElementById('fotoAboutImg');
    var lb    = document.getElementById('lightbox');
    var lbImg = document.getElementById('lbImg');
    var tutup = document.getElementById('lbTutup');

    if (foto && img && lb) {
        function buka() {
            lbImg.src = img.src;
            lbImg.alt = img.alt;
            lb.classList.add('show');
            lb.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }
        function tutupLb() {
            lb.classList.remove('show');
            lb.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }
        foto.addEventListener('click', buka);
        tutup.addEventListener('click', tutupLb);
        lb.addEventListener('click', function (e) { if (e.target === lb) tutupLb(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutupLb(); });
    }

    // animasi muncul saat di-scroll
    var els = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
            });
        }, { threshold: 0.15 });
        els.forEach(function (el) { io.observe(el); });
    } else {
        els.forEach(function (el) { el.classList.add('in'); });
    }
})();
</script>

<?php require "includes/footer.php"; ?>