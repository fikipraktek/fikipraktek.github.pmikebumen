<?php
// 1. Sesi hanya dimulai jika benar-benar dibutuhkan atau jika ingin melempar flash pesan ke halaman login
session_start();
include 'koneksi.php';

if (isset($_POST['register'])) {

    $nama     = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
    $email    = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // 3. VALIDASI FORM: Pastikan format email benar
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Format email tidak valid!'); window.history.back();</script>";
        exit;
    }

    // 7. VALIDASI FORM: Batasi minimal panjang password demi keamanan
    if (strlen($password) < 6) {
        echo "<script>alert('Kata sandi minimal harus 6 karakter!'); window.history.back();</script>";
        exit;
    }

    // 4. VALIDASI FORM: Cek konfirmasi password secara aman
    if ($password !== $confirm) {
        // 5. Gunakan window.history.back() agar input nama & email pengguna tidak terhapus jika salah password
        echo "<script>alert('Konfirmasi kata sandi tidak cocok!'); window.history.back();</script>";
        exit;
    }

    // Cek apakah email sudah digunakan
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Email sudah terdaftar!'); window.history.back();</script>";
        exit;
    }

    // Enkripsi password
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // 2. Sesuaikan nama kolom database (Pastikan di database Anda tipenya 'nama_lengkap' atau 'nama')
    $query = mysqli_query($koneksi, "
        INSERT INTO users (nama_lengkap, email, password)
        VALUES ('$nama', '$email', '$hash')
    ");

    if ($query) {
        echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login_admin.php';</script>";
        exit;
    } else {
        echo "<script>alert('Registrasi gagal, terjadi kesalahan pada database!'); window.history.back();</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Palang Merah Indonesia</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #f7f9fa 0%, #eef2f5 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

<div class="bg-white rounded-2xl shadow-xl flex flex-col md:flex-row w-full max-w-3xl overflow-hidden min-h-0 md:min-h-[500px]">

    <div class="hidden md:flex md:w-1/2 bg-red-600 p-8 flex-col justify-between text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"></div>

        <div class="relative z-10">
            <span class="bg-red-700 text-xs uppercase tracking-widest px-3 py-1 rounded-full font-semibold">
                Sistem Informasi Manajemen
            </span>
            <h1 class="text-3xl font-bold mt-4 leading-tight">
                Bergabung Bersama <br> PMI Indonesia
            </h1>
            <p class="text-red-100 mt-4 text-sm leading-relaxed">
                Daftarkan akun Anda untuk mengakses layanan dan sistem informasi Palang Merah Indonesia.
            </p>
        </div>

        <div class="relative z-10 text-xs text-red-200">
            &copy; 2026 Palang Merah Indonesia.
        </div>
    </div>

    <div class="w-full md:w-1/2 p-6 md:p-8 flex flex-col justify-center">

        <div class="flex items-center gap-3 mb-6 justify-center md:justify-start">
            <div class="w-10 h-10 bg-red-600 rounded-lg flex items-center justify-center text-white text-xl font-bold">
                <i class="fa-solid fa-plus"></i>
            </div>
            <span class="text-xl font-bold tracking-wider text-gray-800">
                PMI <span class="text-red-600">INDONESIA</span>
            </span>
        </div>

        <h2 class="text-2xl font-bold text-gray-800">Buat Akun Baru</h2>
        <p class="text-sm text-gray-500 mt-1 mb-6">Lengkapi data berikut untuk registrasi akun.</p>

        <form action="" method="POST" class="space-y-4">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                <div class="relative">
                    <i class="fa-regular fa-user absolute left-3 top-3.5 text-gray-400"></i>
                    <input type="text" name="nama" class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all placeholder-gray-400" placeholder="Masukkan nama lengkap" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <div class="relative">
                    <i class="fa-regular fa-envelope absolute left-3 top-3.5 text-gray-400"></i>
                    <input type="email" name="email" class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all placeholder-gray-400" placeholder="nama@pmi.or.id" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Kata Sandi</label>
                <div class="relative">
                    <i class="fa-solid fa-lock absolute left-3 top-3.5 text-gray-400"></i>
                    <input type="password" name="password" class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all placeholder-gray-400" placeholder="••••••••" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi Kata Sandi</label>
                <div class="relative">
                    <i class="fa-solid fa-lock absolute left-3 top-3.5 text-gray-400"></i>
                    <input type="password" name="confirm_password" class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all placeholder-gray-400" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" name="register" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2.5 px-4 rounded-lg text-sm shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all flex items-center justify-center gap-2">
                <span>Daftar Sekarang</span>
                <i class="fa-solid fa-user-plus text-xs"></i>
            </button>

            <div class="text-center mt-4">
                <p class="text-sm text-gray-600">
                    Sudah punya akun?
                    <a href="login_admin.php" class="font-bold text-red-600 hover:underline ml-1">Login di sini</a>
                </p>
            </div>

        </form>

        <div class="mt-8 pt-4 border-t border-gray-100 text-center md:text-left">
            <p class="text-xs text-gray-500">
                Butuh bantuan?
                <a href="#" class="text-red-600 font-semibold hover:underline">Hubungi IT Support</a>
            </p>
        </div>

    </div>
</div>

</body>
</html>