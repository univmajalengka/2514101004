<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Wisata Telaga Biru</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;scroll-behavior:smooth;font-family:Arial,sans-serif}
body{color:#20313a;background:#f5fbfd;line-height:1.6}
header{background:#087eae;color:white;padding:16px 7%;display:flex;align-items:center;justify-content:space-between;gap:15px;position:sticky;top:0;z-index:5}
header h2{font-size:22px}nav{display:flex;flex-wrap:wrap;gap:15px}nav a{color:white;text-decoration:none;font-size:14px;font-weight:bold}
.hero{min-height:440px;background:linear-gradient(#001b2b88,#001b2b88),url('https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=1600') center/cover;display:grid;place-items:center;text-align:center;color:white;padding:35px}
.hero h1{font-size:clamp(30px,5vw,48px);margin-bottom:12px}.hero p{font-size:18px;margin-bottom:22px}
section{padding:55px 7%;text-align:center}.heading{color:#087eae;font-size:30px;margin-bottom:12px}
.btn{display:inline-block;background:#0789b8;color:white;text-decoration:none;border:0;border-radius:7px;padding:11px 18px;font-weight:bold;cursor:pointer}
.btn:hover{background:#05688d}.gallery,.packages{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-top:25px}
.gallery img{width:100%;height:210px;object-fit:cover;border-radius:12px}
.card{background:white;text-align:left;border-radius:12px;overflow:hidden;box-shadow:0 3px 12px #1232}
.card img{width:100%;height:190px;object-fit:cover}.card div{padding:18px}.card h3{color:#087eae;margin-bottom:8px}
.video,.location{background:#e5f6fc}.muted{color:#596b73;margin:12px auto;max-width:750px}
footer{text-align:center;background:#075b80;color:white;padding:25px}
@media(max-width:760px){header{flex-direction:column}nav{justify-content:center}.gallery,.packages{grid-template-columns:1fr}.hero{min-height:360px}}
</style>
</head>
<body>
<header>
<h2>Telaga Biru</h2>
<nav>
<a href="#home">Beranda</a><a href="#tentang">Tentang</a><a href="#galeri">Galeri</a>
<a href="#paket">Paket Wisata</a><a href="#lokasi">Lokasi</a><a href="pesan.php">Pesan</a><a href="daftar.php">Daftar Pesanan</a>
</nav>
</header>
<main>
<div class="hero" id="home"><div>
<h1>Telaga Biru Majalengka</h1>
<p>Nikmati keindahan alam dan kejernihan air di destinasi wisata Telaga Biru.</p>
<a class="btn" href="#paket">Jelajahi Wisata</a>
</div></div>
<section id="tentang"><h2 class="heading">Tentang Telaga Biru</h2>
<p class="muted">Telaga Biru Cicerem merupakan salah satu destinasi wisata alam yang terkenal dengan airnya yang jernih dan berwarna kebiruan. Tempat ini menawarkan suasana alam yang indah, udara segar, serta berbagai aktivitas menarik untuk pengunjung.</p></section>
<section id="galeri"><h2 class="heading">Galeri Wisata</h2><p>Dokumentasi keindahan dan kegiatan wisata.</p>
<div class="gallery">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT_grBG7Ff2fO3vF1JxN8qAG7NncLUXbNENtivtnHPrWJr9MuWDMzxG5d0&s=700" alt="Pemandangan alam">
<img src="https://images.unsplash.com/photo-1470770841072-f978cf4d019e?w=700" alt="Danau">
<img src="https://images.unsplash.com/photo-1439066615861-d1af74d74000?w=700" alt="Telaga">
</div></section>
<section class="video"><h2 class="heading">Video Wisata</h2><p class="muted">Lihat keindahan Telaga Biru melalui video dokumentasi wisata.</p>
<a class="btn" target="_blank" rel="noopener" href="https://www.youtube.com/results?search_query=Telaga+Biru+Cicerem">Tonton Video Wisata</a></section>
<section id="paket"><h2 class="heading">Paket Wisata</h2><p>Pilih aktivitas wisata yang ingin Anda nikmati.</p>
<div class="packages">
<article class="card"><img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=700" alt="Wisata alam"><div><h3>Paket Wisata Alam</h3><p>Menikmati keindahan alam dan suasana telaga.</p><a class="btn" href="pesan.php">Pesan Sekarang</a></div></article>
<article class="card"><img src="https://images.unsplash.com/photo-1470770841072-f978cf4d019e?w=700" alt="Fotografi"><div><h3>Paket Fotografi</h3><p>Mengabadikan momen bersama keluarga dan teman.</p><a class="btn" href="pesan.php">Pesan Sekarang</a></div></article>
<article class="card"><img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=700" alt="Liburan keluarga"><div><h3>Paket Liburan Keluarga</h3><p>Menghabiskan waktu bersama keluarga di alam.</p><a class="btn" href="pesan.php">Pesan Sekarang</a></div></article>
</div><p class="muted">Harga dihitung berdasarkan layanan yang dipilih pada formulir pemesanan.</p></section>
<section class="location" id="lokasi"><h2 class="heading">Lokasi Wisata</h2>
<p>Telaga Biru Cicerem, Desa Kaduela, Kecamatan Pasawahan, Kabupaten Kuningan, Jawa Barat.</p><br>
<a class="btn" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=Telaga+Biru+Cicerem">Buka Google Maps</a></section>
</main>
<footer><h3>Telaga Biru Majalengka</h3><p>Jelajahi keindahan alam Indonesia.</p><p>© 2026 Website Promosi Wisata</p></footer>
</body></html>