<?php
// =============================================
// FILE: tambah.php  –  CREATE (Tambah data)
// =============================================
require_once 'koneksi.php';

$errors = [];
$data   = ['nama_penyewa'=>'','alat'=>'','tgl_pinjam'=>'','tgl_kembali'=>'','status'=>'Dipinjam'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitasi input
    $data['nama_penyewa'] = trim($koneksi->real_escape_string($_POST['nama_penyewa'] ?? ''));
    $data['alat']         = trim($koneksi->real_escape_string($_POST['alat'] ?? ''));
    $data['tgl_pinjam']   = $_POST['tgl_pinjam']  ?? '';
    $data['tgl_kembali']  = $_POST['tgl_kembali'] ?? '';
    $data['status']       = in_array($_POST['status'] ?? '', ['Dipinjam','Dikembalikan'])
                            ? $_POST['status'] : 'Dipinjam';

    // Validasi
    if (empty($data['nama_penyewa'])) $errors[] = 'Nama penyewa tidak boleh kosong.';
    if (empty($data['alat']))         $errors[] = 'Nama alat tidak boleh kosong.';
    if (empty($data['tgl_pinjam']))   $errors[] = 'Tanggal pinjam harus diisi.';
    if (empty($data['tgl_kembali']))  $errors[] = 'Tanggal kembali harus diisi.';
    if (!empty($data['tgl_pinjam']) && !empty($data['tgl_kembali'])
        && $data['tgl_kembali'] < $data['tgl_pinjam']) {
        $errors[] = 'Tanggal kembali tidak boleh sebelum tanggal pinjam.';
    }

    if (empty($errors)) {
        $sql = "INSERT INTO penyewaan (nama_penyewa, alat, tgl_pinjam, tgl_kembali, status)
                VALUES ('{$data['nama_penyewa']}', '{$data['alat']}',
                        '{$data['tgl_pinjam']}', '{$data['tgl_kembali']}', '{$data['status']}')";
        if ($koneksi->query($sql)) {
            header('Location: index.php?msg=tambah');
            exit;
        } else {
            $errors[] = 'Gagal menyimpan data: ' . $koneksi->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Penyewaan – LensRent</title>
<link rel="stylesheet" href="css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
</head>
<body>

<header class="site-header">
  <div class="header-inner">
    <div class="logo">
      <span class="logo-icon">📷</span>
      <div>
        <span class="logo-title">LensRent</span>
        <span class="logo-sub">Manajemen Penyewaan Kamera</span>
      </div>
    </div>
    <a href="index.php" class="btn-back">← Kembali ke Daftar</a>
  </div>
</header>

<main class="container">
  <div class="form-card">
    <div class="form-card-header">
      <span class="form-icon">➕</span>
      <div>
        <h2 class="form-title">Tambah Penyewaan Baru</h2>
        <p class="form-sub">Isi semua field yang tersedia dengan benar</p>
      </div>
    </div>

    <!-- Error list -->
    <?php if (!empty($errors)): ?>
    <div class="error-box">
      <strong>⚠️ Mohon perbaiki kesalahan berikut:</strong>
      <ul>
        <?php foreach ($errors as $e): ?>
        <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>

    <form action="tambah.php" method="POST" id="formTambah" novalidate>

      <div class="form-group">
        <label for="nama_penyewa">Nama Penyewa <span class="req">*</span></label>
        <input type="text" id="nama_penyewa" name="nama_penyewa"
               value="<?= htmlspecialchars($data['nama_penyewa']) ?>"
               placeholder="Contoh: Budi Santoso"
               class="<?= in_array('Nama penyewa tidak boleh kosong.', $errors) ? 'input-error' : '' ?>">
        <span class="field-hint">Nama lengkap penyewa</span>
      </div>

      <div class="form-group">
        <label for="alat">Alat yang Disewa <span class="req">*</span></label>
        <input type="text" id="alat" name="alat"
               value="<?= htmlspecialchars($data['alat']) ?>"
               placeholder="Contoh: Canon EOS R50 + Lensa 18-55mm"
               class="<?= in_array('Nama alat tidak boleh kosong.', $errors) ? 'input-error' : '' ?>">
        <span class="field-hint">Nama kamera / aksesori yang dipinjam</span>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="tgl_pinjam">Tanggal Pinjam <span class="req">*</span></label>
          <input type="date" id="tgl_pinjam" name="tgl_pinjam"
                 value="<?= htmlspecialchars($data['tgl_pinjam']) ?>"
                 class="<?= in_array('Tanggal pinjam harus diisi.', $errors) ? 'input-error' : '' ?>">
        </div>

        <div class="form-group">
          <label for="tgl_kembali">Tanggal Kembali <span class="req">*</span></label>
          <input type="date" id="tgl_kembali" name="tgl_kembali"
                 value="<?= htmlspecialchars($data['tgl_kembali']) ?>"
                 class="<?= in_array('Tanggal kembali harus diisi.', $errors) ? 'input-error' : '' ?>">
        </div>
      </div>

      <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status">
          <option value="Dipinjam"     <?= $data['status']==='Dipinjam'     ? 'selected' : '' ?>>Dipinjam</option>
          <option value="Dikembalikan" <?= $data['status']==='Dikembalikan' ? 'selected' : '' ?>>Dikembalikan</option>
        </select>
      </div>

      <div class="form-actions">
        <a href="index.php" class="btn-batal">Batal</a>
        <button type="submit" class="btn-submit">💾 Simpan Penyewaan</button>
      </div>

    </form>
  </div>
</main>

<footer class="site-footer">
  <p>LensRent © 2025 — Sistem Manajemen Penyewaan Kamera</p>
</footer>

<script src="js/script.js"></script>
</body>
</html>
