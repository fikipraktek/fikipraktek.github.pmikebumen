<?php
// 1. Pengaturan konfigurasi database MySQL
$host = "localhost";     // Nama server lokal (default: localhost)
$user = "root";          // Username default MySQL di XAMPP/Laragon
$pass = "";              // Password default MySQL (kosongkan jika pakai XAMPP)
$db   = "test";        // Nama database yang kamu buat di phpMyAdmin

// 2. Perintah untuk menghubungkan PHP ke MySQL
$koneksi = mysqli_connect($host, $user, $pass, $db);

// 3. Validasi untuk memastikan koneksi berjalan lancar
if (!$koneksi) {
    // Jika gagal terhubung, hentikan program dan tampilkan pesan error-nya
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>