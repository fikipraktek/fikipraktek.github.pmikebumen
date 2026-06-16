<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $pass  = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($query) > 0) {

        $row = mysqli_fetch_assoc($query);

        if (password_verify($pass, $row['password'])) {

            $_SESSION['email'] = $row['email'];
            $_SESSION['nama']  = $row['nama_lengkap'];

            header("Location: dashboard_admin.php");
            exit();
        } else {
            echo "<script>
                    alert('Password salah!');
                    window.location='login_admin.php';
                  </script>";
            exit();
        }

    } else {
        echo "<script>
                alert('Email tidak ditemukan!');
                window.location='login_admin.php';
              </script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Palang Merah Indonesia</title>
    
    <!-- Panggil Tailwind dan FontAwesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style type="text/tailwindcss">
        body {
            @apply min-h-screen flex items-center justify-center p-4;
            background: linear-gradient(135deg, #f7f9fa 0%, #eef2f5 100%);
        }
        .kartu-utama {
            @apply bg-white rounded-2xl shadow-xl flex flex-col md:flex-row w-full max-w-4xl overflow-hidden min-h-[550px];
        }
        .sisi-kiri-merah {
            @apply hidden md:flex md:w-1/2 bg-red-600 p-12 flex-col justify-between text-white relative overflow-hidden;
        }
        .sisi-kanan-konten {
            @apply w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center;
        }
        .kolom-input {
            @apply w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all placeholder-gray-400;
        }
        .tombol-pmi {
            @apply w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2.5 px-4 rounded-lg text-sm shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all flex items-center justify-center gap-2;
        }
    </style>
</head>
<body>

    <div class="kartu-utama">
        
        <!-- SISI KIRI (BANNER MERAH) -->
        <div class="sisi-kiri-merah">
            <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"></div>
            <div class="relative z-10">
                <span class="bg-red-700 text-xs uppercase tracking-widest px-3 py-1 rounded-full font-semibold">Sistem Informasi Manajemen</span>
                <h1 class="text-3xl font-bold mt-4 leading-tight">Satu Data, <br>Satu Perjuangan Kemanusiaan.</h1>
                <p class="text-red-100 mt-4 text-sm leading-relaxed">Selamat datang di Portal Resmi Palang Merah Indonesia. Silakan masuk untuk mengakses dasbor layanan kemanusiaan.</p>
            </div>
            <div class="relative z-10 text-xs text-red-200">&copy; 2026 Palang Merah Indonesia.</div>
        </div>

        <!-- SISI KANAN (FORM LOGIN) -->
        <div class="sisi-kanan-konten">
            
            <!-- Logo PMI -->
            <div class="flex items-center gap-3 mb-6 justify-center md:justify-start">
                <div class="w-10 h-10 bg-red-600 rounded-lg flex items-center justify-center text-white text-xl font-bold">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <span class="text-xl font-bold tracking-wider text-gray-800">PMI <span class="text-red-600">INDONESIA</span></span>
            </div>

            <h2 class="text-2xl font-bold text-gray-800">Silakan Masuk</h2>
            <p class="text-sm text-gray-500 mt-1 mb-6">Masukkan akun personel PMI Anda yang valid.</p>

            <!-- Form -->
            <form action="" method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Email atau ID Personel</label>
                    <div class="relative">
                        <i class="fa-regular fa-user absolute left-3 top-3.5 text-gray-400"></i>
                        <input type="text" name="email" class="kolom-input" placeholder="nama@pmi.or.id" required>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1">
                        <label class="text-sm font-semibold text-gray-700">Kata Sandi</label>
                        <a href="#" class="text-xs font-semibold text-red-600 hover:underline">Lupa Sandi?</a>
                    </div>
                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-3 top-3.5 text-gray-400"></i>
                        <input type="password" name="password" class="kolom-input" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" name="login" class="tombol-pmi">
                    <span>Masuk ke Sistem</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </button>

                <!-- Link Pindah ke Daftar -->
                <div class="text-center mt-4">
                    <p class="text-sm text-gray-600">
                        Belum punya akun? 
                        <a href="../admin/daftar.php"
                         class="font-bold text-red-600 hover:underline ml-1">
                            Daftar di sini
                        </a>
                    </p>
                </div>
            </form>

            <div class="mt-8 pt-4 border-t border-gray-100 text-center md:text-left">
                <p class="text-xs text-gray-500">Butuh bantuan? <a href="#" class="text-red-600 font-semibold hover:underline">Hubungi IT Support</a></p>
            </div>

        </div>
    </div>

</body>
</html>