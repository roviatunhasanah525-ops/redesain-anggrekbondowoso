/**
 * CATATAN PENTING:
 * Seluruh data produk, panduan perawatan, dan jawaban FAQ di bawah ini
 * merupakan DATA CONTOH (sample/placeholder data) untuk keperluan pengembangan.
 * Silakan ubah nilai nama, harga, spesifikasi, dan status ketersediaan sesuai
 * data asli UMKM Anggrek Bondowoso.
 */

const PRODUCTS_DATA = [
  {
    id: "airy-peach",
    name: "Dendrobium Airy Peach",
    price: 150000,
    available: true,
    hasAlpha: true,
    image: "assets/images/9.png",
    idCode: "ANG-001 (Contoh)",
    height: "± 30–50 cm",
    type: "Dendrobium",
    potDiameter: "12 cm",
    plantCount: "3 Batang",
    spike: "1–2 Tangkai Bunga"
  },
  {
    id: "magenta-royal",
    name: "Dendrobium Magenta Royal",
    price: 175000,
    available: true,
    hasAlpha: false,
    image: "assets/images/1.png",
    idCode: "ANG-002 (Contoh)",
    height: "± 35–50 cm",
    type: "Dendrobium",
    potDiameter: "12 cm",
    plantCount: "3 Batang",
    spike: "1 Tangkai Mekar"
  },
  {
    id: "keriting-ungu",
    name: "Dendrobium Keriting Ungu",
    price: 225000,
    available: true,
    hasAlpha: false,
    image: "assets/images/4.png",
    idCode: "ANG-003 (Contoh)",
    height: "± 40–60 cm",
    type: "Dendrobium Keriting",
    potDiameter: "15 cm",
    plantCount: "4 Batang",
    spike: "2 Tangkai Aktif"
  },
  {
    id: "soft-blush",
    name: "Dendrobium Soft Blush",
    price: 160000,
    available: true,
    hasAlpha: false,
    image: "assets/images/5.png",
    idCode: "ANG-004 (Contoh)",
    height: "± 30–45 cm",
    type: "Dendrobium",
    potDiameter: "12 cm",
    plantCount: "3 Batang",
    spike: "1 Tangkai Mekar"
  },
  {
    id: "twister-violet",
    name: "Dendrobium Twister Violet",
    price: 210000,
    available: true,
    hasAlpha: false,
    image: "assets/images/8.png",
    idCode: "ANG-005 (Contoh)",
    height: "± 40–55 cm",
    type: "Dendrobium",
    potDiameter: "15 cm",
    plantCount: "3 Batang",
    spike: "2 Tangkai Bunga & Kenop"
  },
  {
    id: "sakura-white",
    name: "Dendrobium Sakura White",
    price: 165000,
    available: true,
    hasAlpha: true,
    image: "assets/images/10.png",
    idCode: "ANG-006 (Contoh)",
    height: "± 30–45 cm",
    type: "Dendrobium",
    potDiameter: "12 cm",
    plantCount: "2–3 Batang",
    spike: "1 Tangkai Mekar"
  },
  {
    id: "snow-pearl",
    name: "Dendrobium Snow Pearl",
    price: 155000,
    available: true,
    hasAlpha: false,
    image: "assets/images/2.png",
    idCode: "ANG-007 (Contoh)",
    height: "± 25–40 cm",
    type: "Dendrobium",
    potDiameter: "10 cm",
    plantCount: "2 Batang",
    spike: "1 Tangkai & Kenop"
  },
  {
    id: "crimson-velvet",
    name: "Dendrobium Crimson Velvet",
    price: 195000,
    available: true,
    hasAlpha: true,
    image: "assets/images/11.png",
    idCode: "ANG-008 (Contoh)",
    height: "± 35–50 cm",
    type: "Dendrobium",
    potDiameter: "12 cm",
    plantCount: "3 Batang",
    spike: "1–2 Tangkai Bunga"
  },
  {
    id: "golden-twist",
    name: "Dendrobium Golden Twist",
    price: 240000,
    available: true,
    hasAlpha: false,
    image: "assets/images/3.png",
    idCode: "ANG-009 (Contoh)",
    height: "± 45–60 cm",
    type: "Dendrobium Keriting",
    potDiameter: "15 cm",
    plantCount: "4 Batang",
    spike: "2 Tangkai Panjang"
  },
  {
    id: "terracotta-heritage",
    name: "Dendrobium Pot Terakota",
    price: 260000,
    available: false,
    hasAlpha: false,
    image: "assets/images/6.png",
    idCode: "ANG-010 (Contoh)",
    height: "± 45–65 cm",
    type: "Dendrobium",
    potDiameter: "18 cm (Terakota)",
    plantCount: "4 Batang",
    spike: "1 Tangkai"
  },
  {
    id: "ruby-queen",
    name: "Dendrobium Ruby Queen",
    price: 190000,
    available: false,
    hasAlpha: false,
    image: "assets/images/7.png",
    idCode: "ANG-011 (Contoh)",
    height: "± 35–50 cm",
    type: "Dendrobium",
    potDiameter: "12 cm",
    plantCount: "3 Batang",
    spike: "Sedang Istirahat"
  },
  {
    id: "lavender-mist",
    name: "Dendrobium Lavender Mist",
    price: 170000,
    available: false,
    hasAlpha: true,
    image: "assets/images/12.png",
    idCode: "ANG-012 (Contoh)",
    height: "± 30–45 cm",
    type: "Dendrobium",
    potDiameter: "12 cm",
    plantCount: "3 Batang",
    spike: "Sedang Istirahat"
  }
];

const CARE_GUIDES = [
  "Keluarkan Bunga dari Kardus paket dengan hati hati",
  "Letakkan di tempat teduh berangin dengan cahaya matahari tidak langsung (50%–60%)",
  "Siram secukupnya saat media mulai kering, idealnya pagi hari pada bagian akar dan media",
  "Gunakan media berpori seperti arang atau pakis serta beri pupuk anggrek ringan secara rutin"
];

const FAQ_ITEMS = [
  {
    question: "Bagaimana cara merawat anggrek?",
    answer:
      "Tempatkan anggrek di area dengan cahaya terang tidak langsung dan sirkulasi udara lancar. Siram secukupnya ketika media tanam mulai terasa kering (umumnya 2–3 hari sekali tergantung cuaca), serta hindari genangan air di pot."
  },
  {
    question: "Apakah semua anggrek di sini asli dari Bondowoso?",
    answer:
      "Tanaman anggrek dirawat dan dibesarkan langsung di kebun kami di Bondowoso, Jawa Timur, sehingga sudah beradaptasi dengan baik sebelum dikirim kepada pelanggan."
  },
  {
    question: "Apakah anggrek yang dijual sudah berbunga?",
    answer:
      "Tersedia pilihan tanaman yang sudah berbunga, bertangkai kenop (spike), maupun tanaman dewasa siap berbunga. Detail kondisi masing-masing tanaman dapat dilihat pada halaman Detail Produk atau ditanyakan melalui WhatsApp."
  },
  {
    question: "Apakah anggrek bisa dikirim ke luar kota atau luar pulau?",
    answer:
      "Ya, kami melayani pengiriman ke berbagai kota di Jawa maupun luar pulau dengan pengemasan khusus agar akar dan batang tetap aman serta segar selama perjalanan."
  },
  {
    question: "Berapa lama estimasi pengiriman?",
    answer:
      "Estimasi pengiriman umumnya memakan waktu 1–3 hari kerja untuk wilayah Jawa Timur dan sekitarnya, serta 3–6 hari kerja untuk wilayah luar kota atau luar pulau tergantung jasa ekspedisi."
  }
];
