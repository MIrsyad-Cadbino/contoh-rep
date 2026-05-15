<?php
// ============================================
// admin/lapangan_form.php
// Form tambah dan edit data lapangan futsal
// Jika ada parameter ?id= maka mode edit
// ============================================

require_once '../config/session.php';
require_once '../config/database.php';

requireLogin();

// Tentukan mode: tambah atau edit
$id    = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isEdit = $id > 0;
$lapangan = null;

// Jika mode edit, ambil data yang akan diedit
if ($isEdit) {
    $result = mysqli_query($conn, "SELECT * FROM lapangan_futsal WHERE id_lapangan=$id LIMIT 1");
    $lapangan = mysqli_fetch_assoc($result);
    if (!$lapangan) {
        header('Location: dashboard.php');
        exit;
    }
}

$error   = '';
$success = '';

// ============================================
// PROSES FORM SUBMIT
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil semua field dari form
    $id_kecamatan = (int)$_POST['id_kecamatan'];
    $nama         = mysqli_real_escape_string($conn, trim($_POST['nama_lapangan']));
    $alamat       = mysqli_real_escape_string($conn, trim($_POST['alamat']));
    $lat          = (float)$_POST['latitude'];
    $lng          = (float)$_POST['longitude'];
    $h_siang      = (int)str_replace(['.', ','], '', $_POST['harga_siang']);
    $h_malam      = (int)str_replace(['.', ','], '', $_POST['harga_malam']);
    $jam_buka     = $_POST['jam_buka'];
    $jam_tutup    = $_POST['jam_tutup'];
    $fasilitas    = mysqli_real_escape_string($conn, trim($_POST['fasilitas']));
    $kontak       = mysqli_real_escape_string($conn, trim($_POST['kontak']));

    // Validasi sederhana
    if (empty($nama) || empty($alamat) || empty($lat) || empty($lng)) {
        $error = 'Field nama, alamat, latitude, dan longitude wajib diisi.';
    } else {
        // === UPLOAD FOTO ===
        $foto_nama = $isEdit ? $lapangan['foto'] : '';
        if (!empty($_FILES['foto']['name'])) {
            $ext_allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $ext_file    = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));

            if (!in_array($ext_file, $ext_allowed)) {
                $error = 'Format foto tidak didukung. Gunakan JPG, PNG, atau WEBP.';
            } elseif ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
                $error = 'Ukuran foto maksimal 2 MB.';
            } else {
                // Nama file unik menggunakan timestamp
                $foto_nama = 'futsal_' . time() . '.' . $ext_file;
                $upload_dir = '../uploads/';
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
                move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $foto_nama);
            }
        }

        if (empty($error)) {
            if ($isEdit) {
                // UPDATE data
                $sql = "UPDATE lapangan_futsal SET
                    id_kecamatan=$id_kecamatan,
                    nama_lapangan='$nama',
                    alamat='$alamat',
                    latitude=$lat, longitude=$lng,
                    harga_siang=$h_siang, harga_malam=$h_malam,
                    jam_buka='$jam_buka', jam_tutup='$jam_tutup',
                    fasilitas='$fasilitas', kontak='$kontak',
                    foto='$foto_nama'
                    WHERE id_lapangan=$id";
            } else {
                // INSERT data baru
                $sql = "INSERT INTO lapangan_futsal
                    (id_kecamatan, nama_lapangan, alamat, latitude, longitude,
                     harga_siang, harga_malam, jam_buka, jam_tutup,
                     fasilitas, kontak, foto)
                    VALUES
                    ($id_kecamatan, '$nama', '$alamat', $lat, $lng,
                     $h_siang, $h_malam, '$jam_buka', '$jam_tutup',
                     '$fasilitas', '$kontak', '$foto_nama')";
            }
            if (mysqli_query($conn, $sql)) {
                $success = $isEdit ? 'Data lapangan berhasil diperbarui.' : 'Lapangan baru berhasil ditambahkan.';
                // Refresh data jika edit
                if ($isEdit) {
                    $result = mysqli_query($conn, "SELECT * FROM lapangan_futsal WHERE id_lapangan=$id LIMIT 1");
                    $lapangan = mysqli_fetch_assoc($result);
                }
            } else {
                $error = 'Gagal menyimpan data: ' . mysqli_error($conn);
            }
        }
    }
}

// Ambil daftar kecamatan untuk dropdown
$kecamatan_list = [];
$r = mysqli_query($conn, "SELECT * FROM kecamatan ORDER BY nama_kecamatan ASC");
while ($k = mysqli_fetch_assoc($r)) $kecamatan_list[] = $k;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $isEdit ? 'Edit' : 'Tambah' ?> Lapangan — Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <link rel="stylesheet" href="../assets/css/admin.css" />
  <style>
    /* Styling tambahan khusus form */
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    @media(max-width:700px){ .form-grid{grid-template-columns:1fr;} }
    .form-full { grid-column: 1 / -1; }
    .form-group { margin-bottom: 0; }
    .form-label {
      display: block; font-size: .82rem; font-weight: 700;
      color: var(--gray-600); margin-bottom: .45rem;
    }
    .form-label span { color: var(--red); }
    .form-control {
      width: 100%; padding: .6rem .85rem;
      border: 1.5px solid var(--gray-200); border-radius: 10px;
      font-family: var(--font); font-size: .9rem; color: var(--gray-800);
      background: var(--gray-50); outline: none; transition: border-color .2s, background .2s;
    }
    .form-control:focus { border-color: var(--green-500); background: var(--white); }
    textarea.form-control { resize: vertical; min-height: 80px; }
    /* Peta picker koordinat */
    #map-picker { height: 280px; border-radius: 12px; margin-top: .5rem; border: 1.5px solid var(--gray-200); }
    .map-hint { font-size: .78rem; color: var(--gray-400); margin-top: .4rem; }
    /* Preview foto */
    .foto-preview { margin-top: .75rem; }
    .foto-preview img { max-width: 180px; border-radius: 10px; border: 1.5px solid var(--gray-200); }
    .alert { padding: .75rem 1rem; border-radius: 10px; font-size: .88rem; margin-bottom: 1.2rem; display: flex; align-items: center; gap: .5rem; }
    .alert-error { background: #fef2f2; border: 1.5px solid #fecaca; color: var(--red); }
    .alert-success { background: #f0fdf4; border: 1.5px solid #bbf7d0; color: #15803d; }
  </style>
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="admin-main">
  <?php include 'includes/topbar.php'; ?>

  <div class="page-content">
    <div class="page-header">
      <h1 class="page-title">
        <i class="fas fa-<?= $isEdit ? 'edit' : 'plus-circle' ?>"></i>
        <?= $isEdit ? 'Edit' : 'Tambah' ?> Lapangan Futsal
      </h1>
      <a href="dashboard.php" class="btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
      </a>
    </div>

    <?php if (!empty($error)): ?>
    <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div>
    <?php endif; ?>

    <div class="card">
      <div class="card-header">
        <h2 class="card-title">Form Data Lapangan</h2>
      </div>
      <div style="padding:1.5rem;">
        <form method="POST" enctype="multipart/form-data">
          <div class="form-grid">

            <!-- Nama Lapangan -->
            <div class="form-group form-full">
              <label class="form-label">Nama Lapangan <span>*</span></label>
              <input type="text" name="nama_lapangan" class="form-control"
                     placeholder="cth: Futsal Arena Ternate"
                     value="<?= htmlspecialchars($lapangan['nama_lapangan'] ?? '') ?>" required />
            </div>

            <!-- Kecamatan -->
            <div class="form-group">
              <label class="form-label">Kecamatan <span>*</span></label>
              <select name="id_kecamatan" class="form-control" required>
                <option value="">-- Pilih Kecamatan --</option>
                <?php foreach ($kecamatan_list as $kec): ?>
                <option value="<?= $kec['id_kecamatan'] ?>"
                  <?= isset($lapangan) && $lapangan['id_kecamatan'] == $kec['id_kecamatan'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($kec['nama_kecamatan']) ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>

            <!-- Kontak -->
            <div class="form-group">
              <label class="form-label">Kontak (HP/WA)</label>
              <input type="text" name="kontak" class="form-control"
                     placeholder="cth: 08123456789"
                     value="<?= htmlspecialchars($lapangan['kontak'] ?? '') ?>" />
            </div>

            <!-- Alamat -->
            <div class="form-group form-full">
              <label class="form-label">Alamat <span>*</span></label>
              <textarea name="alamat" class="form-control" placeholder="Alamat lengkap lapangan..." required><?= htmlspecialchars($lapangan['alamat'] ?? '') ?></textarea>
            </div>

            <!-- Harga Siang -->
            <div class="form-group">
              <label class="form-label">Harga Siang (Rp/jam) <span>*</span></label>
              <input type="number" name="harga_siang" class="form-control"
                     placeholder="cth: 80000" min="0"
                     value="<?= $lapangan['harga_siang'] ?? '' ?>" required />
            </div>

            <!-- Harga Malam -->
            <div class="form-group">
              <label class="form-label">Harga Malam (Rp/jam) <span>*</span></label>
              <input type="number" name="harga_malam" class="form-control"
                     placeholder="cth: 120000" min="0"
                     value="<?= $lapangan['harga_malam'] ?? '' ?>" required />
            </div>

            <!-- Jam Buka -->
            <div class="form-group">
              <label class="form-label">Jam Buka <span>*</span></label>
              <input type="time" name="jam_buka" class="form-control"
                     value="<?= substr($lapangan['jam_buka'] ?? '08:00', 0, 5) ?>" required />
            </div>

            <!-- Jam Tutup -->
            <div class="form-group">
              <label class="form-label">Jam Tutup <span>*</span></label>
              <input type="time" name="jam_tutup" class="form-control"
                     value="<?= substr($lapangan['jam_tutup'] ?? '22:00', 0, 5) ?>" required />
            </div>

            <!-- Fasilitas -->
            <div class="form-group form-full">
              <label class="form-label">Fasilitas <small style="font-weight:400;color:var(--gray-400)">(pisahkan dengan koma)</small></label>
              <input type="text" name="fasilitas" class="form-control"
                     placeholder="cth: Parkir, Toilet, Kantin, WiFi"
                     value="<?= htmlspecialchars($lapangan['fasilitas'] ?? '') ?>" />
            </div>

            <!-- Koordinat -->
            <div class="form-group form-full">
              <label class="form-label">Koordinat Lokasi <span>*</span> <small style="font-weight:400;color:var(--gray-400)">(klik peta untuk memilih lokasi)</small></label>
              <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-bottom:.5rem;">
                <div>
                  <label class="form-label" style="font-size:.75rem;">Latitude</label>
                  <input type="text" name="latitude" id="latInput" class="form-control"
                         placeholder="cth: 0.7893"
                         value="<?= $lapangan['latitude'] ?? '' ?>" required />
                </div>
                <div>
                  <label class="form-label" style="font-size:.75rem;">Longitude</label>
                  <input type="text" name="longitude" id="lngInput" class="form-control"
                         placeholder="cth: 127.3742"
                         value="<?= $lapangan['longitude'] ?? '' ?>" required />
                </div>
              </div>
              <!-- Peta untuk klik koordinat -->
              <div id="map-picker"></div>
              <p class="map-hint"><i class="fas fa-info-circle"></i> Klik pada peta untuk menentukan koordinat lokasi lapangan secara otomatis.</p>
            </div>

            <!-- Upload Foto -->
            <div class="form-group form-full">
              <label class="form-label">Foto Lapangan <small style="font-weight:400;color:var(--gray-400)">(JPG/PNG, maks 2MB)</small></label>
              <input type="file" name="foto" class="form-control" accept="image/*"
                     onchange="previewFoto(this)" />
              <div class="foto-preview" id="fotoPreview">
                <?php if (!empty($lapangan['foto'])): ?>
                <img src="../uploads/<?= htmlspecialchars($lapangan['foto']) ?>"
                     alt="Foto saat ini" />
                <p style="font-size:.75rem;color:var(--gray-400);margin-top:.3rem;">Foto saat ini</p>
                <?php endif; ?>
              </div>
            </div>

          </div><!-- /form-grid -->

          <!-- Tombol Submit -->
          <div style="display:flex;gap:.75rem;margin-top:1.5rem;justify-content:flex-end;">
            <a href="dashboard.php" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">
              <i class="fas fa-save"></i>
              <?= $isEdit ? 'Perbarui Data' : 'Simpan Lapangan' ?>
            </button>
          </div>
        </form>
      </div>
    </div>

  </div>
</div>

<!-- Leaflet untuk picker koordinat -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// =============================================
// PETA PICKER KOORDINAT
// Pengguna klik peta → lat/lng otomatis terisi
// =============================================
const initLat = parseFloat(document.getElementById('latInput').value) || 0.7893;
const initLng = parseFloat(document.getElementById('lngInput').value) || 127.3742;

const pickerMap = L.map('map-picker').setView([initLat, initLng], 14);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '© OpenStreetMap contributors'
}).addTo(pickerMap);

// Marker yang bisa dipindah
let pickerMarker = L.marker([initLat, initLng], { draggable: true }).addTo(pickerMap);

// Update input saat marker dipindah
pickerMarker.on('dragend', function(e) {
  const pos = e.target.getLatLng();
  document.getElementById('latInput').value = pos.lat.toFixed(8);
  document.getElementById('lngInput').value = pos.lng.toFixed(8);
});

// Klik peta → pindahkan marker
pickerMap.on('click', function(e) {
  pickerMarker.setLatLng(e.latlng);
  document.getElementById('latInput').value = e.latlng.lat.toFixed(8);
  document.getElementById('lngInput').value = e.latlng.lng.toFixed(8);
});

// =============================================
// PREVIEW FOTO
// =============================================
function previewFoto(input) {
  const preview = document.getElementById('fotoPreview');
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      preview.innerHTML = `<img src="${e.target.result}" alt="Preview" />
        <p style="font-size:.75rem;color:var(--gray-400);margin-top:.3rem;">Preview foto baru</p>`;
    };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>

</body>
</html>
