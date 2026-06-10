<?php
// =============================================
// FILE: edit.php  –  UPDATE (Edit data)
// =============================================
require_once 'koneksi.php';

// Validasi ID
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// Ambil data lama
$res = $koneksi->query("SELECT * FROM penyewaan WHERE id = $id LIMIT 1");
if ($res->num_rows === 0) {
    header('Location: index.php');
    exit;
}
$data   = $res->fetch_assoc();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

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
        $sql = "UPDATE penyewaan SET
                    nama_penyewa = '{$data['nama_penyewa']}',
                    alat         = '{$data['alat']}',
                    tgl_pinjam   = '{$data['tgl_pinjam']}',
                    tgl_kembali  = '{$data['tgl_kembali']}',
                    status       = '{$data['status']}'
                WHERE id = $id";
        if ($koneksi->query($sql)) {
            header('Location: index.php?msg=edit');
            exit;
        } else {
            $errors[] = 'Gagal memperbarui data: ' . $koneksi->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Penyewaan – LensRent</title>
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
      <span class="form-icon">✏️</span>
      <div>
        <h2 class="form-title">Edit Data Penyewaan</h2>
        <p class="form-sub">Perbarui informasi penyewaan #<?= $id ?></p>
      </div>
    </div>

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

    <form action="edit.php?id=<?= $id ?>" method="POST" id="formEdit" novalidate>

      <div class="form-group">
        <label for="nama_penyewa">Nama Penyewa <span class="req">*</span></label>
        <input type="text" id="nama_penyewa" name="nama_penyewa"
               value="<?= htmlspecialchars($data['nama_penyewa']) ?>"
               placeholder="Contoh: Budi Santoso">
      </div>

      <div class="form-group">
        <label for="alat">Alat yang Disewa <span class="req">*</span></label>
        <input type="text" id="alat" name="alat"
               value="<?= htmlspecialchars($data['alat']) ?>"
               placeholder="Contoh: Canon EOS R50 + Lensa 18-55mm">
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="tgl_pinjam">Tanggal Pinjam <span class="req">*</span></label>
          <input type="date" id="tgl_pinjam" name="tgl_pinjam"
                 value="<?= htmlspecialchars($data['tgl_pinjam']) ?>">
        </div>
        <div class="form-group">
          <label for="tgl_kembali">Tanggal Kembali <span class="req">*</span></label>
          <input type="date" id="tgl_kembali" name="tgl_kembali"
                 value="<?= htmlspecialchars($data['tgl_kembali']) ?>">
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
        <button type="submit" class="btn-submit">💾 Perbarui Data</button>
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
