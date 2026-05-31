<?php
/**
 * config.php
 * Koneksi database menggunakan mysqli STYLE OBJECT-ORIENTED (OOP).
 *
 * Ketentuan no.1 : menggunakan style mysqli OOP (new mysqli(...)).
 * Ketentuan no.3 : menampilkan pesan error jika koneksi gagal.
 */

// ---- Pengaturan koneksi (ubah sesuai server kamu) ----
$host   = "localhost";   // alamat server database
$user   = "root";        // username MySQL (default XAMPP: root)
$pass   = "";            // password MySQL (default XAMPP: kosong)
$dbname = "db_kampus";   // nama database

// ---- Membuat objek koneksi (OOP style) ----
$conn = new mysqli($host, $user, $pass, $dbname);

// ---- Cek koneksi: jika gagal, tampilkan pesan error & hentikan program ----
if ($conn->connect_errno) {
    die("Koneksi ke database GAGAL: " . $conn->connect_error);
}

// Set charset agar karakter (mis. é, ü) tersimpan dengan benar
$conn->set_charset("utf8mb4");
