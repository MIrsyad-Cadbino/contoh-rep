<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tentang — SIG Futsal Ternate</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    :root{
      --green-900:#0a3d1f;--green-800:#145a32;--green-700:#1a7a40;
      --green-600:#1e9e4f;--green-500:#22b55c;--green-400:#2ecc71;
      --green-100:#d4f5e2;--white:#ffffff;--gray-50:#f9fafb;
      --gray-100:#f3f4f6;--gray-200:#e5e7eb;--gray-400:#9ca3af;
      --gray-600:#4b5563;--gray-800:#1f2937;
      --font:'Plus Jakarta Sans',sans-serif;
    }
    body{font-family:var(--font);color:var(--gray-800);background:var(--white);}
    .navbar{position:sticky;top:0;z-index:1000;background:var(--green-800);display:flex;align-items:center;justify-content:space-between;padding:0 2rem;height:60px;box-shadow:0 2px 12px rgba(0,0,0,.18);}
    .navbar-brand{display:flex;align-items:center;gap:.6rem;color:var(--white);font-weight:800;font-size:1.05rem;text-decoration:none;}
    .navbar-brand i{font-size:1.3rem;color:var(--green-400);}
    .navbar-nav{display:flex;gap:.25rem;}
    .nav-link{color:rgba(255,255,255,.85);text-decoration:none;font-size:.88rem;font-weight:500;padding:.45rem .9rem;border-radius:8px;transition:background .2s;}
    .nav-link:hover,.nav-link.active{background:rgba(255,255,255,.12);color:var(--white);}
    .nav-link i{margin-right:.35rem;}
    .page-hero{background:linear-gradient(135deg,var(--green-900),var(--green-700));padding:3rem 2rem;color:var(--white);text-align:center;}
    .page-hero h1{font-size:2rem;font-weight:800;margin-bottom:.5rem;}
    .page-hero p{opacity:.8;font-size:.95rem;}
    .container{max-width:900px;margin:3rem auto;padding:0 1.5rem;}
    .about-grid{display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:2.5rem;}
    @media(max-width:600px){.about-grid{grid-template-columns:1fr;}}
    .about-card{background:var(--gray-50);border:1px solid var(--gray-200);border-radius:14px;padding:1.5rem;}
    .about-card i{font-size:1.8rem;color:var(--green-700);margin-bottom:.8rem;}
    .about-card h3{font-size:1rem;font-weight:700;margin-bottom:.5rem;}
    .about-card p{font-size:.88rem;color:var(--gray-600);line-height:1.6;}
    .tech-list{display:flex;flex-wrap:wrap;gap:.6rem;margin-top:1rem;}
    .tech-badge{background:var(--green-100);color:var(--green-800);padding:.3rem .8rem;border-radius:999px;font-size:.78rem;font-weight:700;}
    .footer{background:var(--green-900);color:rgba(255,255,255,.7);text-align:center;padding:1rem 2rem;font-size:.8rem;margin-top:3rem;}
    .footer strong{color:var(--white);}
  </style>
</head>
<body>
<nav class="navbar">
  <a href="index.php" class="navbar-brand"><i class="fas fa-futbol"></i>SIG Futsal Ternate</a>
  <div class="navbar-nav">
    <a href="index.php" class="nav-link"><i class="fas fa-home"></i>Home</a>
    <a href="index.php#peta" class="nav-link"><i class="fas fa-map"></i>Peta</a>
    <a href="about.php" class="nav-link active"><i class="fas fa-info-circle"></i>Tentang</a>
    <a href="admin/login.php" class="nav-link"><i class="fas fa-lock"></i>Admin</a>
  </div>
</nav>

<div class="page-hero">
  <h1>Tentang Sistem</h1>
  <p>Informasi mengenai sistem informasi geografis ini</p>
</div>

<div class="container">
  <div class="about-grid">
    <div class="about-card">
      <i class="fas fa-bullseye"></i>
      <h3>Tujuan Sistem</h3>
      <p>Membantu masyarakat Kota Ternate menemukan lapangan futsal terdekat dengan informasi lengkap mengenai lokasi, harga, fasilitas, dan kontak pengelola.</p>
    </div>
    <div class="about-card">
      <i class="fas fa-map-marked-alt"></i>
      <h3>Cakupan Wilayah</h3>
      <p>Sistem mencakup seluruh kecamatan di Kota Ternate termasuk Ternate Selatan, Ternate Utara, Ternate Tengah, Pulau Ternate, Moti, Batang Dua, dan Hiri.</p>
    </div>
    <div class="about-card">
      <i class="fas fa-code"></i>
      <h3>Teknologi yang Digunakan</h3>
      <div class="tech-list">
        <span class="tech-badge">PHP Native</span>
        <span class="tech-badge">MySQL</span>
        <span class="tech-badge">Leaflet.js</span>
        <span class="tech-badge">OpenStreetMap</span>
        <span class="tech-badge">HTML/CSS/JS</span>
        <span class="tech-badge">XAMPP</span>
      </div>
    </div>
    <div class="about-card">
      <i class="fas fa-graduation-cap"></i>
      <h3>Proyek Akademik</h3>
      <p>Sistem ini dikembangkan sebagai proyek kampus untuk mata kuliah Sistem Informasi Geografis. Data lapangan futsal bersifat representatif untuk keperluan akademik.</p>
    </div>
  </div>
  <div class="about-card" style="text-align:center;">
    <i class="fas fa-university"></i>
    <h3>Dikembangkan Oleh</h3>
    <p style="margin-top:.5rem;">Mahasiswa Program Studi Teknik Informatika<br>Universitas Khairun Ternate &mdash; 2025</p>
  </div>
</div>

<footer class="footer">
  &copy; 2025 <strong>SIG Futsal Ternate</strong> — Proyek Akademik
</footer>
</body>
</html>
