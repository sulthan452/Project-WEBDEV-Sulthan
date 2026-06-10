<?php
// =============================================
// FILE: koneksi.php
// Koneksi ke database MySQL
// =============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Ganti sesuai username MySQL kamu
define('DB_PASS', '');           // Ganti sesuai password MySQL kamu
define('DB_NAME', 'db_penyewaan_kamera');

$koneksi = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($koneksi->connect_error) {
    die('<div style="font-family:sans-serif;padding:20px;color:#c0392b;">
        ❌ Koneksi database gagal: ' . $koneksi->connect_error . '
        <br><small>Pastikan XAMPP/Laragon berjalan dan database sudah dibuat.</small>
    </div>');
}

$koneksi->set_charset('utf8mb4');
?>
