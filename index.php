<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SIG Futsal Ternate — Peta Lapangan Futsal Kota Ternate</title>

  <!-- Leaflet CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <style>
    /* =============================================
       RESET & VARIABEL
    ============================================= */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --green-900: #0a3d1f;
      --green-800: #145a32;
      --green-700: #1a7a40;
      --green-600: #1e9e4f;
      --green-500: #22b55c;
      --green-400: #2ecc71;
      --green-100: #d4f5e2;
      --green-50:  #f0fdf6;
      --white:     #ffffff;
      --gray-50:   #f9fafb;
      --gray-100:  #f3f4f6;
      --gray-200:  #e5e7eb;
      --gray-400:  #9ca3af;
      --gray-600:  #4b5563;
      --gray-800:  #1f2937;
      --shadow-sm: 0 1px 3px rgba(0,0,0,.08);
      --shadow-md: 0 4px 16px rgba(0,0,0,.10);
      --shadow-lg: 0 8px 32px rgba(0,0,0,.14);
      --radius:    12px;
      --font:      'Plus Jakarta Sans', sans-serif;
    }

    body {
      font-family: var(--font);
      background: var(--white);
      color: var(--gray-800);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* =============================================
       NAVBAR
    ============================================= */
    .navbar {
      position: sticky;
      top: 0;
      z-index: 1000;
      background: var(--green-800);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 2rem;
      height: 60px;
      box-shadow: 0 2px 12px rgba(0,0,0,.18);
    }
    .navbar-brand {
      display: flex;
      align-items: center;
      gap: .6rem;
      color: var(--white);
      font-weight: 800;
      font-size: 1.05rem;
      text-decoration: none;
      letter-spacing: -.2px;
    }
    .navbar-brand i { font-size: 1.3rem; color: var(--green-400); }
    .navbar-nav { display: flex; gap: .25rem; }
    .nav-link {
      color: rgba(255,255,255,.85);
      text-decoration: none;
      font-size: .88rem;
      font-weight: 500;
      padding: .45rem .9rem;
      border-radius: 8px;
      transition: background .2s, color .2s;
    }
    .nav-link:hover, .nav-link.active {
      background: rgba(255,255,255,.12);
      color: var(--white);
    }
    .nav-link i { margin-right: .35rem; }

    /* =============================================
       HERO SECTION
    ============================================= */
    .hero {
      background: linear-gradient(135deg, var(--green-900) 0%, var(--green-700) 60%, var(--green-500) 100%);
      padding: 3.5rem 2rem 2.5rem;
      color: var(--white);
      position: relative;
      overflow: hidden;
    }
    .hero::before {
      content: '';
      position: absolute;
      top: -60px; right: -60px;
      width: 320px; height: 320px;
      background: rgba(255,255,255,.04);
      border-radius: 50%;
    }
    .hero::after {
      content: '';
      position: absolute;
      bottom: -80px; left: -40px;
      width: 220px; height: 220px;
      background: rgba(255,255,255,.04);
      border-radius: 50%;
    }
    .hero-inner {
      max-width: 1200px;
      margin: 0 auto;
      position: relative;
      z-index: 1;
    }
    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: .4rem;
      background: rgba(255,255,255,.12);
      border: 1px solid rgba(255,255,255,.2);
      padding: .3rem .8rem;
      border-radius: 999px;
      font-size: .78rem;
      font-weight: 600;
      letter-spacing: .5px;
      margin-bottom: 1.2rem;
      text-transform: uppercase;
    }
    .hero h1 {
      font-size: clamp(1.8rem, 4vw, 2.8rem);
      font-weight: 800;
      line-height: 1.15;
      margin-bottom: 1rem;
      max-width: 600px;
    }
    .hero p {
      font-size: .97rem;
      opacity: .88;
      max-width: 520px;
      line-height: 1.65;
      margin-bottom: 2rem;
    }
    .hero-stats {
      display: flex;
      gap: 2.5rem;
      flex-wrap: wrap;
    }
    .stat-item .stat-num {
      font-size: 2rem;
      font-weight: 800;
      color: var(--green-400);
      line-height: 1;
    }
    .stat-item .stat-label {
      font-size: .78rem;
      opacity: .75;
      font-weight: 500;
      margin-top: .2rem;
    }

    /* =============================================
       SEARCH & FILTER BAR
    ============================================= */
    .filter-bar {
      background: var(--white);
      border-bottom: 1px solid var(--gray-200);
      padding: .9rem 2rem;
      box-shadow: var(--shadow-sm);
    }
    .filter-inner {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      gap: .75rem;
      align-items: center;
      flex-wrap: wrap;
    }
    .filter-label {
      font-size: .82rem;
      font-weight: 600;
      color: var(--gray-600);
      white-space: nowrap;
    }
    .filter-input-wrap {
      position: relative;
      flex: 1;
      min-width: 200px;
      max-width: 340px;
    }
    .filter-input-wrap i {
      position: absolute;
      left: .85rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray-400);
      font-size: .9rem;
    }
    .filter-input {
      width: 100%;
      padding: .55rem .85rem .55rem 2.4rem;
      border: 1.5px solid var(--gray-200);
      border-radius: 8px;
      font-family: var(--font);
      font-size: .88rem;
      color: var(--gray-800);
      background: var(--gray-50);
      transition: border-color .2s;
      outline: none;
    }
    .filter-input:focus { border-color: var(--green-500); background: var(--white); }
    .filter-select {
      padding: .55rem .85rem;
      border: 1.5px solid var(--gray-200);
      border-radius: 8px;
      font-family: var(--font);
      font-size: .88rem;
      color: var(--gray-800);
      background: var(--gray-50);
      outline: none;
      cursor: pointer;
      min-width: 180px;
      transition: border-color .2s;
    }
    .filter-select:focus { border-color: var(--green-500); }
    .btn-filter {
      padding: .55rem 1.2rem;
      background: var(--green-700);
      color: var(--white);
      border: none;
      border-radius: 8px;
      font-family: var(--font);
      font-size: .88rem;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: .4rem;
      transition: background .2s;
    }
    .btn-filter:hover { background: var(--green-800); }
    .btn-reset {
      padding: .55rem 1rem;
      background: transparent;
      color: var(--gray-600);
      border: 1.5px solid var(--gray-200);
      border-radius: 8px;
      font-family: var(--font);
      font-size: .88rem;
      cursor: pointer;
      transition: all .2s;
    }
    .btn-reset:hover { border-color: var(--gray-400); color: var(--gray-800); }
    .result-count {
      margin-left: auto;
      font-size: .82rem;
      color: var(--gray-600);
      white-space: nowrap;
    }
    .result-count span { font-weight: 700; color: var(--green-700); }

    /* =============================================
       MAIN LAYOUT
    ============================================= */
    .main-content {
      flex: 1;
      display: flex;
      max-width: 100%;
    }
    /* Sidebar daftar lapangan */
    .sidebar-list {
      width: 340px;
      flex-shrink: 0;
      background: var(--white);
      border-right: 1px solid var(--gray-200);
      overflow-y: auto;
      max-height: calc(100vh - 180px);
    }
    .sidebar-header {
      padding: 1rem 1.2rem .8rem;
      border-bottom: 1px solid var(--gray-100);
      font-size: .82rem;
      font-weight: 700;
      color: var(--gray-600);
      text-transform: uppercase;
      letter-spacing: .5px;
    }
    /* Card lapangan di sidebar */
    .lapangan-card {
      padding: 1rem 1.2rem;
      border-bottom: 1px solid var(--gray-100);
      cursor: pointer;
      transition: background .15s;
      display: flex;
      gap: .85rem;
    }
    .lapangan-card:hover { background: var(--green-50); }
    .lapangan-card.active { background: var(--green-100); border-left: 3px solid var(--green-600); }
    .card-icon {
      width: 40px;
      height: 40px;
      background: var(--green-100);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      color: var(--green-700);
      font-size: 1.1rem;
    }
    .card-body { flex: 1; min-width: 0; }
    .card-name {
      font-weight: 700;
      font-size: .9rem;
      color: var(--gray-800);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .card-kec {
      font-size: .76rem;
      color: var(--green-700);
      font-weight: 600;
      margin: .2rem 0;
    }
    .card-price {
      font-size: .78rem;
      color: var(--gray-600);
    }
    .card-price strong { color: var(--gray-800); }
    /* Loading skeleton */
    .skeleton { animation: pulse 1.5s infinite; background: var(--gray-100); border-radius: 6px; }
    @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.5} }

    /* =============================================
       PETA
    ============================================= */
    #map {
      flex: 1;
      height: calc(100vh - 180px);
      z-index: 1;
    }
    /* Leaflet popup custom */
    .popup-wrapper { font-family: var(--font); min-width: 240px; max-width: 280px; }
    .popup-foto {
      width: 100%;
      height: 130px;
      object-fit: cover;
      border-radius: 8px;
      margin-bottom: .75rem;
      background: var(--gray-100);
    }
    .popup-name {
      font-size: 1rem;
      font-weight: 800;
      color: var(--gray-800);
      margin-bottom: .3rem;
    }
    .popup-kec {
      display: inline-flex;
      align-items: center;
      gap: .3rem;
      background: var(--green-100);
      color: var(--green-800);
      font-size: .72rem;
      font-weight: 700;
      padding: .2rem .6rem;
      border-radius: 999px;
      margin-bottom: .75rem;
    }
    .popup-row {
      display: flex;
      align-items: flex-start;
      gap: .5rem;
      margin-bottom: .45rem;
      font-size: .8rem;
      color: var(--gray-600);
    }
    .popup-row i { color: var(--green-600); width: 14px; flex-shrink: 0; margin-top: 1px; }
    .popup-row strong { color: var(--gray-800); }
    .popup-harga {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: .5rem;
      margin: .6rem 0;
    }
    .harga-box {
      background: var(--gray-50);
      border-radius: 8px;
      padding: .5rem .6rem;
      text-align: center;
    }
    .harga-box .harga-label { font-size: .68rem; color: var(--gray-400); font-weight: 600; text-transform: uppercase; }
    .harga-box .harga-val { font-size: .85rem; font-weight: 800; color: var(--green-700); margin-top: .15rem; }
    .popup-fasilitas { display: flex; flex-wrap: wrap; gap: .3rem; margin: .5rem 0; }
    .badge-fas {
      font-size: .68rem;
      background: var(--green-100);
      color: var(--green-800);
      padding: .2rem .5rem;
      border-radius: 999px;
      font-weight: 600;
    }

    /* =============================================
       FOOTER
    ============================================= */
    .footer {
      background: var(--green-900);
      color: rgba(255,255,255,.7);
      text-align: center;
      padding: 1rem 2rem;
      font-size: .8rem;
    }
    .footer strong { color: var(--white); }

    /* =============================================
       RESPONSIVE
    ============================================= */
    @media (max-width: 768px) {
      .navbar { padding: 0 1rem; }
      .hero { padding: 2rem 1rem 1.5rem; }
      .filter-inner { padding: 0; }
      .filter-bar { padding: .75rem 1rem; }
      .main-content { flex-direction: column; }
      .sidebar-list { width: 100%; max-height: 280px; border-right: none; border-bottom: 1px solid var(--gray-200); }
      #map { height: 50vh; }
    }
  </style>
</head>
<body>

<!-- =============================================
     NAVBAR
============================================= -->
<nav class="navbar">
  <a href="index.php" class="navbar-brand">
    <i class="fas fa-futbol"></i>
    SIG Futsal Ternate
  </a>
  <div class="navbar-nav">
    <a href="index.php" class="nav-link active"><i class="fas fa-home"></i>Home</a>
    <a href="#peta" class="nav-link"><i class="fas fa-map"></i>Peta</a>
    <a href="about.php" class="nav-link"><i class="fas fa-info-circle"></i>Tentang</a>
    <a href="admin/login.php" class="nav-link"><i class="fas fa-lock"></i>Admin</a>
  </div>
</nav>

<!-- =============================================
     HERO SECTION
============================================= -->
<section class="hero">
  <div class="hero-inner">
    <div class="hero-badge">
      <i class="fas fa-map-marker-alt"></i>
      Pemerintah Kota Ternate &mdash; 2025
    </div>
    <h1>Sistem Informasi Geografis<br>Pemetaan Lapangan Futsal<br>di Kota Ternate</h1>
    <p>Temukan lapangan futsal terdekat di seluruh kecamatan Kota Ternate. Lihat lokasi, harga sewa siang &amp; malam, fasilitas, dan kontak pengelola — semuanya dalam satu peta interaktif.</p>
    <div class="hero-stats">
      <div class="stat-item">
        <div class="stat-num" id="statTotal">—</div>
        <div class="stat-label">Lapangan Terdaftar</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">8</div>
        <div class="stat-label">Kecamatan Tercakup</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">24/7</div>
        <div class="stat-label">Akses Publik</div>
      </div>
    </div>
  </div>
</section>

<!-- =============================================
     FILTER BAR
============================================= -->
<div class="filter-bar">
  <div class="filter-inner">
    <span class="filter-label"><i class="fas fa-filter" style="margin-right:.3rem;"></i>Filter:</span>
    <div class="filter-input-wrap">
      <i class="fas fa-search"></i>
      <input type="text" id="searchInput" class="filter-input" placeholder="Cari nama lapangan..." />
    </div>
    <select id="kecamatanSelect" class="filter-select">
      <option value="0">Semua Kecamatan</option>
    </select>
    <button class="btn-filter" onclick="applyFilter()">
      <i class="fas fa-search"></i> Cari
    </button>
    <button class="btn-reset" onclick="resetFilter()">
      <i class="fas fa-times"></i> Reset
    </button>
    <div class="result-count">Menampilkan <span id="resultCount">0</span> lapangan</div>
  </div>
</div>

<!-- =============================================
     MAIN CONTENT: SIDEBAR + PETA
============================================= -->
<div class="main-content" id="peta">

  <!-- Sidebar daftar lapangan -->
  <div class="sidebar-list" id="sidebarList">
    <div class="sidebar-header"><i class="fas fa-list" style="margin-right:.4rem;"></i>Daftar Lapangan</div>
    <div id="lapanganList">
      <!-- Diisi oleh JavaScript -->
      <div style="padding:2rem;text-align:center;color:var(--gray-400);">
        <i class="fas fa-spinner fa-spin" style="font-size:1.5rem;"></i>
        <p style="margin-top:.5rem;font-size:.85rem;">Memuat data...</p>
      </div>
    </div>
  </div>

  <!-- Peta Leaflet -->
  <div id="map"></div>

</div>

<!-- =============================================
     FOOTER
============================================= -->
<footer class="footer">
  &copy; 2025 <strong>SIG Futsal Ternate</strong> &mdash;
  Sistem Informasi Geografis Pemetaan Lapangan Futsal Kota Ternate.
  Dibuat untuk keperluan akademik.
</footer>

<!-- =============================================
     LEAFLET JS
============================================= -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
// =============================================
// INISIALISASI PETA LEAFLET
// Koordinat awal: pusat Kota Ternate
// =============================================
const map = L.map('map').setView([0.7893, 127.3742], 13);

// Tambah tile layer OpenStreetMap
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '&copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors',
  maxZoom: 19
}).addTo(map);

// Array untuk menyimpan semua marker
let allMarkers = [];
// Layer group untuk markers
let markersLayer = L.layerGroup().addTo(map);

// Custom marker icon (hijau)
const greenIcon = L.divIcon({
  className: '',
  html: `<div style="
    width:36px;height:36px;
    background:linear-gradient(135deg,#1e9e4f,#145a32);
    border-radius:50% 50% 50% 0;
    transform:rotate(-45deg);
    border:2.5px solid #fff;
    box-shadow:0 2px 8px rgba(0,0,0,.25);
    display:flex;align-items:center;justify-content:center;">
    <span style="transform:rotate(45deg);color:#fff;font-size:14px;">⚽</span>
  </div>`,
  iconSize: [36, 36],
  iconAnchor: [18, 36],
  popupAnchor: [0, -36]
});

// =============================================
// MUAT DATA KECAMATAN UNTUK DROPDOWN
// =============================================
function loadKecamatan() {
  fetch('api/get_kecamatan.php')
    .then(r => r.json())
    .then(res => {
      const sel = document.getElementById('kecamatanSelect');
      res.data.forEach(k => {
        const opt = document.createElement('option');
        opt.value = k.id_kecamatan;
        opt.textContent = k.nama_kecamatan;
        sel.appendChild(opt);
      });
    });
}

// =============================================
// MUAT DATA LAPANGAN & BUAT MARKER
// =============================================
function loadLapangan(searchTerm = '', kecamatanId = 0) {
  // Tampilkan loading
  document.getElementById('lapanganList').innerHTML = `
    <div style="padding:2rem;text-align:center;color:var(--gray-400);">
      <i class="fas fa-spinner fa-spin" style="font-size:1.5rem;"></i>
      <p style="margin-top:.5rem;font-size:.85rem;">Memuat data...</p>
    </div>`;

  // Hapus marker lama
  markersLayer.clearLayers();
  allMarkers = [];

  // Bangun URL API dengan parameter filter
  let url = `api/get_lapangan.php?search=${encodeURIComponent(searchTerm)}&kecamatan=${kecamatanId}`;

  fetch(url)
    .then(r => r.json())
    .then(res => {
      if (res.status !== 'success') return;

      const data = res.data;
      // Update jumlah hasil & statistik
      document.getElementById('resultCount').textContent = data.length;
      document.getElementById('statTotal').textContent = data.length;

      // Render sidebar list
      renderSidebar(data);

      // Buat marker untuk setiap lapangan
      data.forEach((lapangan, idx) => {
        const lat = parseFloat(lapangan.latitude);
        const lng = parseFloat(lapangan.longitude);

        // Buat marker
        const marker = L.marker([lat, lng], { icon: greenIcon });

        // Buat konten popup
        const fasilitas = lapangan.fasilitas
          ? lapangan.fasilitas.split(',').map(f =>
              `<span class="badge-fas">${f.trim()}</span>`).join('')
          : '<span style="color:var(--gray-400);font-size:.78rem;">-</span>';

        const popupContent = `
          <div class="popup-wrapper">
            <img class="popup-foto"
                 src="${lapangan.foto_url}"
                 alt="${lapangan.nama_lapangan}"
                 onerror="this.src='assets/img/no-photo.jpg'" />
            <div class="popup-name">${lapangan.nama_lapangan}</div>
            <span class="popup-kec">
              <i class="fas fa-map-marker-alt"></i>
              ${lapangan.nama_kecamatan}
            </span>
            <div class="popup-row">
              <i class="fas fa-map-marker-alt"></i>
              <span>${lapangan.alamat}</span>
            </div>
            <div class="popup-harga">
              <div class="harga-box">
                <div class="harga-label">☀️ Siang</div>
                <div class="harga-val">${lapangan.harga_siang_fmt}</div>
              </div>
              <div class="harga-box">
                <div class="harga-label">🌙 Malam</div>
                <div class="harga-val">${lapangan.harga_malam_fmt}</div>
              </div>
            </div>
            <div class="popup-row">
              <i class="fas fa-clock"></i>
              <span><strong>Jam Buka:</strong> ${lapangan.jam_buka} – ${lapangan.jam_tutup} WIT</span>
            </div>
            <div class="popup-fasilitas">${fasilitas}</div>
            <div class="popup-row">
              <i class="fas fa-phone"></i>
              <span>${lapangan.kontak || '-'}</span>
            </div>
          </div>`;

        marker.bindPopup(popupContent, { maxWidth: 290 });

        // Klik marker → highlight card di sidebar
        marker.on('click', () => highlightCard(idx));

        marker.addTo(markersLayer);
        allMarkers.push({ marker, data: lapangan, idx });
      });

      // Jika tidak ada data
      if (data.length === 0) {
        document.getElementById('lapanganList').innerHTML = `
          <div style="padding:2rem;text-align:center;color:var(--gray-400);">
            <i class="fas fa-search" style="font-size:2rem;"></i>
            <p style="margin-top:.5rem;font-size:.85rem;">Lapangan tidak ditemukan.</p>
          </div>`;
      }
    })
    .catch(err => {
      console.error('Error:', err);
      document.getElementById('lapanganList').innerHTML = `
        <div style="padding:2rem;text-align:center;color:red;">
          <i class="fas fa-exclamation-triangle" style="font-size:2rem;"></i>
          <p style="margin-top:.5rem;font-size:.85rem;">Gagal memuat data.</p>
        </div>`;
    });
}

// =============================================
// RENDER SIDEBAR LIST
// =============================================
function renderSidebar(data) {
  const list = document.getElementById('lapanganList');
  if (data.length === 0) { list.innerHTML = ''; return; }

  list.innerHTML = data.map((l, idx) => `
    <div class="lapangan-card" id="card-${idx}" onclick="focusMarker(${idx})">
      <div class="card-icon"><i class="fas fa-futbol"></i></div>
      <div class="card-body">
        <div class="card-name">${l.nama_lapangan}</div>
        <div class="card-kec"><i class="fas fa-map-marker-alt"></i> ${l.nama_kecamatan}</div>
        <div class="card-price">
          ☀️ <strong>${l.harga_siang_fmt}</strong> &nbsp;|&nbsp;
          🌙 <strong>${l.harga_malam_fmt}</strong>
        </div>
      </div>
    </div>`).join('');
}

// =============================================
// FOKUS KE MARKER DAN BUKA POPUP
// =============================================
function focusMarker(idx) {
  const item = allMarkers[idx];
  if (!item) return;
  // Pindahkan peta ke marker
  map.setView(item.marker.getLatLng(), 16, { animate: true });
  // Buka popup
  item.marker.openPopup();
  // Highlight card
  highlightCard(idx);
}

// =============================================
// HIGHLIGHT CARD DI SIDEBAR
// =============================================
function highlightCard(idx) {
  // Hapus highlight semua card
  document.querySelectorAll('.lapangan-card').forEach(c => c.classList.remove('active'));
  // Tambah highlight ke card yang dipilih
  const card = document.getElementById(`card-${idx}`);
  if (card) {
    card.classList.add('active');
    card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }
}

// =============================================
// TERAPKAN FILTER PENCARIAN
// =============================================
function applyFilter() {
  const search     = document.getElementById('searchInput').value.trim();
  const kecamatan  = document.getElementById('kecamatanSelect').value;
  loadLapangan(search, kecamatan);
}

// =============================================
// RESET FILTER
// =============================================
function resetFilter() {
  document.getElementById('searchInput').value    = '';
  document.getElementById('kecamatanSelect').value = '0';
  loadLapangan();
}

// Pencarian real-time saat ketik
document.getElementById('searchInput').addEventListener('keyup', function(e) {
  if (e.key === 'Enter') applyFilter();
});

// =============================================
// INISIALISASI HALAMAN
// =============================================
loadKecamatan();
loadLapangan();
</script>

</body>
</html>
