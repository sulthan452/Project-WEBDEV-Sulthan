<?php
// =============================================
// FILE: hapus.php  –  DELETE (Hapus data)
// =============================================
require_once 'koneksi.php';

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    $koneksi->query("DELETE FROM penyewaan WHERE id = $id");
}

header('Location: index.php?msg=hapus');
exit;
?>
