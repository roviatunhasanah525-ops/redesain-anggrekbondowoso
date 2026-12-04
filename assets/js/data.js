/* ===== DATA PRODUK =====
   Ubah nama, harga, ukuran, foto, dan status di sini.
   status: true = Tersedia, false = Tidak Tersedia */
const NOMOR_WA = "6285233766957";
const PRODUK = [
  {id:1, nama:"Airy Peach", harga:"Rp. 10.000.000", foto:"anggrek-magenta.webp",  status:true,  tinggi:"± 30–50 cm", jenis:"Anggrek", pot:"", jumlah:"3 batang", spike:""},
  {id:2, nama:"Airy Peach", harga:"Rp. 10.000.000", foto:"anggrek-ungu-muda.webp",  status:true,  tinggi:"± 30–50 cm", jenis:"Anggrek", pot:"", jumlah:"3 batang", spike:""},
  {id:3, nama:"Airy Peach", harga:"Rp. 10.000.000", foto:"anggrek-ungu-pilin.webp",  status:true,  tinggi:"± 30–50 cm", jenis:"Anggrek", pot:"", jumlah:"3 batang", spike:""},
  {id:4, nama:"Airy Peach", harga:"Rp. 10.000.000", foto:"anggrek-putih-pink.webp",  status:true,  tinggi:"± 30–50 cm", jenis:"Anggrek", pot:"", jumlah:"3 batang", spike:""},
  {id:5, nama:"Airy Peach", harga:"Rp. 10.000.000", foto:"anggrek-ungu-batang.webp",  status:true,  tinggi:"± 30–50 cm", jenis:"Anggrek", pot:"", jumlah:"3 batang", spike:""},
  {id:6, nama:"Airy Peach", harga:"Rp. 10.000.000", foto:"anggrek-pink-putih.webp",  status:true,  tinggi:"± 30–50 cm", jenis:"Anggrek", pot:"", jumlah:"3 batang", spike:""},
  {id:7, nama:"Airy Peach", harga:"Rp. 10.000.000", foto:"anggrek-putih-kuncup.webp",  status:true,  tinggi:"± 30–50 cm", jenis:"Anggrek", pot:"", jumlah:"3 batang", spike:""},
  {id:8, nama:"Airy Peach", harga:"Rp. 10.000.000", foto:"anggrek-pot.webp",  status:true,  tinggi:"± 30–50 cm", jenis:"Anggrek", pot:"", jumlah:"3 batang", spike:""},
  {id:9, nama:"Airy Peach", harga:"Rp. 10.000.000", foto:"anggrek-kuning.webp",  status:true,  tinggi:"± 30–50 cm", jenis:"Anggrek", pot:"", jumlah:"3 batang", spike:""},
  {id:10,nama:"Airy Peach", harga:"Rp. 10.000.000", foto:"anggrek-merah-tua.webp",  status:false, tinggi:"± 30–50 cm", jenis:"Anggrek", pot:"", jumlah:"3 batang", spike:""},
  {id:11,nama:"Airy Peach", harga:"Rp. 10.000.000", foto:"anggrek-lavender.webp", status:false, tinggi:"± 30–50 cm", jenis:"Anggrek", pot:"", jumlah:"3 batang", spike:""},
  {id:12,nama:"Airy Peach", harga:"Rp. 10.000.000", foto:"anggrek-magenta.webp", status:false, tinggi:"± 30–50 cm", jenis:"Anggrek", pot:"", jumlah:"3 batang", spike:""}
];
/* Produk di carousel beranda (id produk) + warna latar kartu */
const BERANDA_PRODUK = [
  {id:6, bg:"bg-lav"}, {id:3, bg:"bg-hijau"}, {id:5, bg:"bg-putih"}, {id:2, bg:"bg-hijau"}, {id:9, bg:"bg-lav"}, {id:1, bg:"bg-hijau"}
];
const FAQ = [
  {q:"Bagaimana cara memesan anggrek?", a:"Pilih anggrek di halaman Katalog, buka Lihat detail, lalu hubungi kami lewat tombol WhatsApp untuk konfirmasi stok dan pemesanan."},
  {q:"Apakah semua anggrek di sini asli dari Bondowoso?", a:"Anggrek kami berasal dari kebun di Bondowoso. Untuk informasi asal tiap jenis, silakan tanyakan langsung kepada kami."},
  {q:"Apakah anggrek yang dijual sudah berbunga?", a:"Ada yang sudah berbunga dan ada yang belum. Keterangan tiap tanaman bisa dilihat pada foto dan halaman detail produk."},
  {q:"Apakah anggrek bisa dikirim ke luar kota atau luar pulau?", a:"Bisa. Kami mengemas anggrek dengan aman, silakan hubungi kami untuk menanyakan tujuan pengiriman Anda."},
  {q:"Berapa lama estimasi pengiriman?", a:"Estimasi bergantung pada kota tujuan dan jasa ekspedisi. Kami akan menginformasikannya saat pemesanan."}
];
const KARTU_PANDUAN = [
  "Keluarkan bunga dari kardus paket dengan hati-hati",
  "Potong ujung tangkai secara miring dengan gunting yang bersih",
  "Letakkan di tempat yang terang tanpa terkena sinar matahari langsung",
  "Siram secukupnya dan jaga agar media tanam tidak terlalu basah"
];
