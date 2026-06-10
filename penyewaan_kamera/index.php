<?php
// =============================================
// FILE: index.php  –  READ (Tampil semua data)
// =============================================
require_once 'koneksi.php';

// Notifikasi dari aksi CRUD
$pesan = '';
if (isset($_GET['msg'])) {
    $msgs = [
        'tambah'  => ['✅ Data penyewaan berhasil ditambahkan!',  'sukses'],
        'edit'    => ['✅ Data penyewaan berhasil diperbarui!',    'sukses'],
        'hapus'   => ['🗑️ Data penyewaan berhasil dihapus.',       'hapus'],
    ];
    if (array_key_exists($_GET['msg'], $msgs)) {
        [$pesan, $jenisMsg] = $msgs[$_GET['msg']];
    }
}

// Ambil semua data
$query  = "SELECT * FROM penyewaan ORDER BY tgl_pinjam DESC";
$result = $koneksi->query($query);
$total  = $result->num_rows;

// Hitung statistik
$qDipinjam     = $koneksi->query("SELECT COUNT(*) as n FROM penyewaan WHERE status='Dipinjam'")->fetch_assoc()['n'];
$qDikembalikan = $koneksi->query("SELECT COUNT(*) as n FROM penyewaan WHERE status='Dikembalikan'")->fetch_assoc()['n'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Penyewaan Kamera</title>
<link rel="stylesheet" href="css/style.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
</head>
<body>

<!-- ===== HEADER ===== -->
<header class="site-header">
  <div class="header-inner">
    <div class="logo">
      <span class="logo-icon">📷</span>
      <div>
        <span class="logo-title">LensRent</span>
        <span class="logo-sub">Manajemen Penyewaan Kamera</span>
      </div>
    </div>
    <a href="tambah.php" class="btn-tambah">+ Tambah Penyewaan</a>
  </div>
</header>

<!-- ===== MAIN ===== -->
<main class="container">

  <!-- Notifikasi -->
  <?php if ($pesan): ?>
  <div class="notif notif-<?= $jenisMsg ?>" id="notifBox">
    <?= $pesan ?>
    <button class="notif-close" onclick="document.getElementById('notifBox').remove()">×</button>
  </div>
  <?php endif; ?>

  <!-- Statistik Cards -->
  <section class="stats-row">
    <div class="stat-card">
      <span class="stat-num"><?= $total ?></span>
      <span class="stat-label">Total Transaksi</span>
    </div>
    <div class="stat-card stat-pinjam">
      <span class="stat-num"><?= $qDipinjam ?></span>
      <span class="stat-label">Sedang Dipinjam</span>
    </div>
    <div class="stat-card stat-kembali">
      <span class="stat-num"><?= $qDikembalikan ?></span>
      <span class="stat-label">Dikembalikan</span>
    </div>
  </section>

  <!-- Judul section + Search -->
  <div class="section-header">
    <h2 class="section-title">Daftar Penyewaan</h2>
    <input type="text" id="searchInput" placeholder="🔍  Cari nama / alat..." class="search-box" onkeyup="filterTabel()">
  </div>

  <!-- Tabel -->
  <div class="table-wrap">
    <table id="tablePenyewaan">
      <thead>
        <tr>
          <th class="col-no">No</th>
          <th>Nama Penyewa</th>
          <th>Alat</th>
          <th>Tgl Pinjam</th>
          <th>Tgl Kembali</th>
          <th>Status</th>
          <th class="col-aksi">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($total === 0): ?>
        <tr>
          <td colspan="7" class="empty-state">
            <span>📷</span><br>Belum ada data penyewaan.<br>
            <a href="tambah.php">Tambahkan sekarang →</a>
          </td>
        </tr>
        <?php else: ?>
        <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td class="col-no"><?= $no++ ?></td>
          <td class="nama-penyewa"><?= htmlspecialchars($row['nama_penyewa']) ?></td>
          <td><?= htmlspecialchars($row['alat']) ?></td>
          <td><?= date('d M Y', strtotime($row['tgl_pinjam'])) ?></td>
          <td><?= date('d M Y', strtotime($row['tgl_kembali'])) ?></td>
          <td>
            <span class="badge badge-<?= strtolower(str_replace(' ', '', $row['status'])) ?>">
              <?= $row['status'] ?>
            </span>
          </td>
          <td class="col-aksi">
            <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">✏️ Edit</a>
            <button class="btn-hapus" onclick="konfirmasiHapus(<?= $row['id'] ?>, '<?= htmlspecialchars($row['nama_penyewa']) ?>')">🗑️ Hapus</button>
          </td>
        </tr>
        <?php endwhile; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</main>

<!-- ===== MODAL KONFIRMASI HAPUS ===== -->
<div id="modalHapus" class="modal-overlay" style="display:none">
  <div class="modal-box">
    <div class="modal-icon">🗑️</div>
    <h3 class="modal-title">Hapus Data Penyewaan?</h3>
    <p class="modal-desc">Data penyewaan <strong id="modalNama"></strong> akan dihapus permanen dan tidak dapat dikembalikan.</p>
    <div class="modal-actions">
      <button class="btn-batal" onclick="tutupModal()">Batal</button>
      <a id="btnHapusKonfirm" href="#" class="btn-hapus-konfirm">Ya, Hapus</a>
    </div>
  </div>
</div>

<footer class="site-footer">
  <p>LensRent © 2025 — Sistem Manajemen Penyewaan Kamera</p>
</footer>

<script src="js/script.js"></script>
</body>
</html>
