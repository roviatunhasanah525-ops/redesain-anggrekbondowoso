<footer class="footer">

    <div class="footer-inner">

        <div class="footer-col footer-brand">
            <img src="assets/img/logo-putih.svg" alt="Anggrek Bondowoso" class="footer-logo">
            <p class="footer-tagline">Indahnya Anggrek, Tumbuh Dari Perhatian</p>
            <p>Menyediakan tanaman anggrek pilihan untuk mempercantik rumah dan lingkungan Anda.</p>
        </div>

        <div class="footer-col">
            <h4>Halaman Lain</h4>
            <a href="index.php">Beranda</a>
            <a href="katalog.php">Katalog</a>
            <a href="perawatan.php">Perawatan</a>
            <a href="tentang.php">Tentang</a>
            <a href="kontak.php">Kontak Kami</a>
        </div>

        <div class="footer-col">
            <h4>Kontak</h4>
            <a href="https://wa.me/<?= WA_NUMBER; ?>" target="_blank" rel="noopener">
                <span class="ico">&#9742;</span> <?= e(KONTAK_TELP); ?>
            </a>
            <a href="mailto:<?= e(KONTAK_EMAIL); ?>">
                <span class="ico">&#9993;</span> <?= e(KONTAK_EMAIL); ?>
            </a>
        </div>

        <div class="footer-col">
            <h4>Sosial Media</h4>
            <a href="https://instagram.com/anggrekbondowoso" target="_blank" rel="noopener">
                <span class="ico">&#9679;</span> <?= e(KONTAK_IG); ?>
            </a>
            <a href="https://tiktok.com/@anggrek_bondowoso" target="_blank" rel="noopener">
                <span class="ico">&#9679;</span> <?= e(KONTAK_IG); ?>
            </a>
        </div>

    </div>

    <hr>
    <p class="copyright">Copyright 2026 Anggrek Bondowoso. All Rights Reserved.</p>

</footer>

<a href="https://wa.me/<?= WA_NUMBER; ?>?text=Halo%20Anggrek%20Bondowoso%2C%20saya%20ingin%20bertanya" class="wa-float" target="_blank" rel="noopener" aria-label="WhatsApp">
    <svg viewBox="0 0 32 32" width="30" height="30" fill="#fff"><path d="M16 3C9 3 3.3 8.6 3.3 15.6c0 2.3.6 4.4 1.7 6.3L3 29l7.3-1.9c1.8 1 3.7 1.5 5.7 1.5 7 0 12.7-5.6 12.7-12.6S23 3 16 3zm0 23c-1.8 0-3.5-.5-5-1.4l-.4-.2-4.3 1.1 1.2-4.1-.3-.4a10 10 0 0 1-1.5-5.3C5.7 10 10.3 5.600 16 5.600S26.300 10 26.300 15.600 21.700 26 16 26zm5.700-7.500c-.3-.2-1.800-.9-2.100-1s-.5-.2-.7.200-.8 1-1 1.200-.4.200-.7.100a8.400 8.400 0 0 1-4.200-3.700c-.3-.6.300-.5.900-1.700.1-.2 0-.4 0-.5l-1-2.300c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.100-.8.400s-1 1-1 2.500 1.100 2.900 1.200 3.100c.2.200 2.100 3.300 5.200 4.600 2 .8 2.700.9 3.700.7.600-.1 1.800-.7 2-1.500.3-.7.300-1.300.2-1.500l-.5-.3z"/></svg>
</a>

</body>

</html>
