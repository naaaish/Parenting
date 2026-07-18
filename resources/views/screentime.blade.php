<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Screen Time Anak: Peran Orang Tua sebagai Filter dalam Dunia Digital &mdash; Orang Tua Cerdas</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">

<style>
:root{
  --purple-dark:#2D1836;
  --purple:#5C3E69;
  --cream:#FFF4B1;
  --white:#FFFFFF;
  --black:#000000;
}

*{
  margin:0;
  padding:0;
  box-sizing:border-box;
}

html{ scroll-behavior:smooth; }

body{
  font-family:Arial, "Arial MT Pro", Helvetica, sans-serif;
  background:var(--white);
  color:#3a3a3a;
}

.container{
  width:90%;
  max-width:1180px;
  margin:auto;
}

h1, h2, h3{
  font-family:'Lora', serif;
}

/* NAV */
.nav{
  background:var(--purple-dark);
}

.nav-inner{
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:22px 0;
}

.brand{
  display:flex;
  align-items:center;
  gap:14px;
}

.brand img{
  width:44px;
  height:44px;
  border-radius:50%;
  object-fit:cover;
  box-shadow:0 0 0 3px rgba(255,244,177,.35);
}

.brand span{
  font-family:'Lora', serif;
  font-weight:600;
  font-size:14px;
  letter-spacing:.06em;
  color:var(--cream);
  text-transform:uppercase;
}

.back-link{
  font-size:13px;
  color:rgba(255,255,255,.75);
  text-decoration:none;
  letter-spacing:.03em;
}

.back-link:hover{ color:var(--cream); }

/* ARTICLE HERO */
.article-hero{
  background:var(--purple);
  padding:60px 0 0;
}

.eyebrow{
  font-size:13px;
  letter-spacing:.24em;
  text-transform:uppercase;
  color:var(--cream);
  font-weight:600;
  margin-bottom:18px;
}

.article-hero h1{
  font-size:44px;
  line-height:1.3;
  font-weight:600;
  color:var(--white);
  max-width:780px;
  margin-bottom:26px;
}

.meta{
  display:flex;
  gap:22px;
  color:rgba(255,255,255,.65);
  font-size:13px;
  padding-bottom:40px;
  border-bottom:1px solid rgba(255,255,255,.15);
  margin-bottom:0;
}

.meta span{ display:flex; align-items:center; gap:6px; }

.hero-image-wrap{
    max-width:850px;
    margin:50px auto 0;
    padding:0 20px;
}

.hero-image{
    width:100%;
    height:420px;
    object-fit:cover;
    display:block;
    border-radius:18px;
    box-shadow:0 12px 30px rgba(0,0,0,.12);
}

/* ARTICLE BODY */
.article-body{
  max-width:760px;
  margin:0 auto;
  padding:60px 0 30px;
}

.article-body p{
  font-size:17px;
  line-height:1.9;
  color:#454545;
  margin-bottom:26px;
}

.drop-cap::first-letter{
  font-family:'Lora', serif;
  font-size:64px;
  font-weight:700;
  float:left;
  line-height:.85;
  padding:6px 10px 0 0;
  color:var(--purple);
}

.section-heading{
  font-size:24px;
  font-weight:600;
  color:var(--purple-dark);
  margin:44px 0 20px;
}

.practical-list{
  margin:0 0 32px;
  padding-left:0;
  list-style:none;
  counter-reset:step;
}

.practical-list li{
  position:relative;
  padding:0 0 22px 40px;
  margin-bottom:22px;
  border-bottom:1px solid #f1f1f1;
  counter-increment:step;
}

.practical-list li:last-child{
  border-bottom:none;
  margin-bottom:0;
  padding-bottom:0;
}

.practical-list li::before{
  content:counter(step);
  position:absolute;
  left:0;
  top:0;
  width:26px;
  height:26px;
  border-radius:50%;
  background:var(--cream);
  color:var(--purple-dark);
  font-weight:700;
  font-size:13px;
  display:flex;
  align-items:center;
  justify-content:center;
}

.practical-list strong{
  color:var(--purple-dark);
  font-family:'Lora', serif;
  font-weight:600;
  display:block;
  margin-bottom:6px;
  font-size:17px;
}

.practical-list p{
  margin-bottom:0;
  font-size:15.5px;
  line-height:1.8;
}

.tips-list{
  margin:0 0 32px;
  padding-left:20px;
}

.tips-list li{
  font-size:17px;
  line-height:1.85;
  color:#454545;
  margin-bottom:16px;
}

.tips-list li:last-child{ margin-bottom:0; }

.tips-list strong{ color:var(--purple-dark); }

.inline-figure{
  margin:44px 0;
}

.inline-figure img{
  width:60%;
  display:block;
  margin:0 auto;
  border-radius:18px;
}

.inline-figure figcaption{
  text-align:center;
  font-size:13px;
  color:#888;
  margin-top:14px;
  font-style:italic;
}

.pullquote{
  margin:50px 0;
  padding:36px 0;
  border-top:1px solid #eee;
  border-bottom:1px solid #eee;
  text-align:center;
}

.pullquote p{
  font-family:'Lora', serif;
  font-style:italic;
  font-size:26px;
  line-height:1.5;
  color:var(--purple);
  max-width:600px;
  margin:0 auto;
}

.pullquote .mark{
  width:34px;
  height:2px;
  background:var(--cream);
  margin:0 auto 22px;
  position:relative;
}

.pullquote .mark::after{
  content:"";
  position:absolute;
  top:50%; left:50%;
  width:7px; height:7px;
  background:var(--purple);
  transform:translate(-50%,-50%) rotate(45deg);
}

/* AUTHOR / CLOSING */
.closing{
  max-width:760px;
  margin:0 auto;
  padding:10px 0 80px;
}

.tags{
  display:flex;
  gap:10px;
  flex-wrap:wrap;
  margin-top:10px;
}

.tag{
  font-size:12px;
  color:var(--purple-dark);
  background:#F4EEF6;
  padding:7px 16px;
  border-radius:30px;
  letter-spacing:.02em;
}

.source-note{
  font-size:13px;
  color:#999;
  margin-top:34px;
  line-height:1.8;
}

/* NEXT ARTICLE STRIP */
.next-strip{
  background:var(--purple-dark);
  padding:50px 0;
  text-align:center;
}

.next-strip .eyebrow{ color:rgba(255,255,255,.5); }

.next-strip a{
  color:var(--white);
  font-family:'Lora', serif;
  font-size:22px;
  font-weight:600;
  text-decoration:none;
  border-bottom:2px solid var(--cream);
  padding-bottom:4px;
}

footer{
  background:var(--black);
  padding:34px 20px;
  text-align:center;
  color:rgba(255,255,255,.6);
  font-size:13px;
}

footer strong{ color:var(--cream); }

@media(max-width:650px){
  .article-hero h1{ font-size:30px; }
  .meta{ flex-wrap:wrap; gap:12px 20px; }
  .inline-figure img{ width:100%; }
  .pullquote p{ font-size:20px; }
}
</style>
</head>

<body>

<div class="nav">
  <div class="container nav-inner">
    <div class="brand">
      <img src="logo.png" alt="Logo">
      <span>Orang Tua Cerdas</span>
    </div>
    <a href="/" class="back-link">&larr; Kembali ke Beranda</a>
  </div>
</div>

<section class="article-hero">
  <div class="container">
    <div class="eyebrow">Edukasi Parenting Digital</div>
    <h1>Screen Time Anak: Peran Orang Tua sebagai Filter dalam Dunia Digital</h1>
    <div class="meta">
      <span>&#9998; Elvina, Tim KKN IDBU 04</span>
      <span>Kategori: Parenting Digital</span>
    </div>
  </div>
  <div class="hero-image-wrap">
    <img src="{{ asset('images/screentime.jpg') }}" alt="Anak menggunakan gawai didampingi orang tua" class="hero-image">
  </div>
</section>

<article class="article-body">
  <p class="drop-cap">Di tengah derasnya arus teknologi, gawai sudah jadi bagian tak terpisahkan dari keseharian anak-anak, bahkan sejak usia dini. Data Badan Pusat Statistik tahun 2023 mencatat bahwa 36,99 persen anak Indonesia usia 5&ndash;15 tahun sudah memiliki ponsel sendiri, dan 38,92 persen anak usia 0&ndash;6 tahun sudah menggunakan telepon seluler. Fenomena ini membuat pemahaman tentang screen time bukan lagi pilihan, melainkan kebutuhan mendesak bagi setiap orang tua.</p>

  <h2 class="section-heading">Apa itu Screen Time?</h2>
  <p>Screen time adalah keseluruhan waktu yang dihabiskan anak untuk menatap layar elektronik, mulai dari ponsel, tablet, televisi, hingga komputer, baik untuk menonton video, bermain gim, maupun mengakses media sosial. Penggunaan yang tidak terkontrol berpotensi memengaruhi berbagai aspek tumbuh kembang anak.</p>

  <p>Dari sisi kesehatan mata, screen time berlebih dapat mengubah pola berkedip anak, sehingga frekuensi dan kelengkapan kedipan berkurang dan memicu mata kering. Dari sisi kualitas tidur, paparan cahaya biru dari layar dapat mengganggu produksi melatonin sehingga membuat anak lebih sulit tidur nyenyak. Belum lagi dampaknya pada interaksi sosial dan perkembangan bahasa, yang berkurang ketika waktu anak lebih banyak dihabiskan sendirian di depan layar dibanding berinteraksi langsung dengan orang di sekitarnya.</p>

  <h2 class="section-heading">Berapa Batas Screen Time yang Ideal?</h2>
  <p>Rekomendasi dari lembaga kesehatan dunia maupun nasional cukup konsisten soal ini. Organisasi Kesehatan Dunia (WHO) menyatakan bahwa screen time tidak direkomendasikan sama sekali untuk anak di bawah satu tahun, tidak dianjurkan untuk anak usia satu tahun, dan tidak lebih dari satu jam per hari untuk anak usia dua tahun. American Academy of Pediatrics (AAP) merekomendasikan agar anak di bawah 18 bulan menghindari screen time sepenuhnya kecuali untuk panggilan video, anak usia 2&ndash;5 tahun dibatasi maksimal satu jam per hari, dan anak usia 6 tahun ke atas tetap diberi batasan waktu yang konsisten.</p>

  <p>Di Indonesia, Ikatan Dokter Anak Indonesia (IDAI) merinci panduan durasi berdasarkan usia: bayi di bawah satu tahun tidak direkomendasikan screen time sama sekali, usia 1&ndash;2 tahun tidak dianjurkan kecuali panggilan video dengan keluarga, usia 2&ndash;6 tahun maksimal satu jam per hari, usia 6&ndash;12 tahun maksimal 1,5 jam per hari, dan usia 12&ndash;18 tahun maksimal dua jam per hari. Angka ini bisa jadi patokan praktis buat orang tua saat menyusun jadwal harian anak.</p>

  <h2 class="section-heading">Bagaimana Mengoptimalkan Peran Orang Tua?</h2>

  <ol class="practical-list">
    <li>
      <strong>Dampingi anak saat menggunakan gadget</strong>
      <p>Mendampingi bukan sekadar duduk di sebelah anak. Riset menunjukkan bahwa pendampingan aktif, di mana orang tua ikut mendiskusikan konten bersama anak, terbukti lebih efektif meredam risiko negatif media dibanding sekadar membiarkan anak menonton sendiri. Bertanya soal apa yang sedang ditonton atau dimainkan anak membuka ruang komunikasi sekaligus membantu orang tua memantau kualitas konten.</p>
    </li>
    <li>
      <strong>Atur waktu penggunaan gadget sesuai usia</strong>
      <p>Studi terhadap anak-anak prasekolah menemukan bahwa penerapan aturan waktu yang jelas oleh orang tua berkaitan dengan empat kali lipat lebih besarnya peluang anak memenuhi rekomendasi screen time maksimal satu jam per hari. Artinya, batasan yang konsisten benar-benar berdampak, bukan sekadar formalitas.</p>
    </li>
    <li>
      <strong>Kenali fitur parental control atau kids mode</strong>
      <p>Hampir semua platform digital yang biasa diakses anak kini menyediakan fitur kontrol orang tua, mulai dari pembatasan waktu otomatis, filter konten, hingga laporan aktivitas. Meluangkan waktu mempelajari fitur ini adalah investasi kecil dengan manfaat besar untuk mengurangi paparan konten yang tidak sesuai usia.</p>
    </li>
  </ol>

  <h2 class="section-heading">Tips Praktis untuk Orang Tua</h2>

  <ul class="tips-list">
    <li><strong>Dengarkan cerita anak</strong> seputar apa yang ia tonton atau mainkan &mdash; ini membangun kepercayaan sekaligus memberi orang tua gambaran nyata soal dunia digital anak.</li>
    <li><strong>Berikan alternatif kegiatan</strong> di luar gadget, seperti bermain di luar rumah, karena aktivitas fisik yang cukup ikut mendukung kesehatan otak dan tumbuh kembang anak secara keseluruhan.</li>
    <li><strong>Terapkan aturan yang konsisten</strong>, bukan hanya melarang sesekali. Di antara berbagai strategi pendampingan, pembatasan yang konsisten diketahui menjadi pendekatan paling umum dan paling efektif dalam mengurangi screen time anak.</li>
    <li><strong>Jadilah teladan</strong> dengan membatasi penggunaan gadget sendiri. Orang tua dengan pola asuh yang cenderung permisif atau kurang terlibat justru berkaitan dengan tingginya paparan layar pada anak &mdash; jadi kebiasaan digital orang tua ikut menentukan kebiasaan anak.</li>
  </ul>

  <div class="pullquote">
    <div class="mark"></div>
    <p>&ldquo;Screen time bukan tentang melarang sepenuhnya, tetapi tentang mendampingi anak agar tetap aman dan bijak menggunakan teknologi.&rdquo;</p>
  </div>

  <div class="tags">
    <span class="tag">Screen Time</span>
    <span class="tag">Parental Control</span>
    <span class="tag">Kebiasaan Digital Sehat</span>
  </div>

  <p class="source-note">Sumber: World Health Organization (WHO), American Academy of Pediatrics (AAP), Ikatan Dokter Anak Indonesia (IDAI), Badan Pusat Statistik (BPS) 2023, serta studi mediasi orang tua dari Frontiers in Psychology dan Early Childhood Education Journal (Springer).</p>
</article>

<section class="next-strip">
  <div class="container">
    <div class="eyebrow">Baca Selanjutnya</div>
    <a href="/cegahkecelakaan">Rumah Aman, Balita Selamat: Peran Ibu Cegah Kecelakaan &rarr;</a>
  </div>
</section>

<footer>
  <strong>KKN IDBU 04 Universitas Diponegoro 2026</strong><br>
  Edukasi Parenting &middot; Orang Tua Cerdas, Anak Tumbuh Berkualitas
</footer>

</body>
</html>