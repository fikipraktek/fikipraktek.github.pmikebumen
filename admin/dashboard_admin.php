<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login_admin.php");
    exit;
}

$nama_admin = isset($_SESSION['nama']) ? $_SESSION['nama'] : $_SESSION['email'];
$current_page = basename($_SERVER['PHP_SELF']); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin PMI - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body{ background:#f5f5f5; }
        .gradient-pmi{ background: linear-gradient(135deg,#b91c1c,#ef4444); }
        .smooth{ transition: all .3s ease; }
    </style>
</head>
<body class="font-sans">

<div class="flex min-h-screen">

    <aside class="w-72 gradient-pmi text-white p-6 shadow-2xl flex flex-col justify-between">
        <div>
            <div class="flex items-center gap-3 mb-10">
                <div class="w-14 h-14 bg-white text-red-700 rounded-2xl flex items-center justify-center text-2xl font-bold">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold">PMI Admin</h1>
                    <p class="text-red-100 text-sm">Sistem Ambulance</p>
                </div>
            </div>

            <nav class="space-y-3">
                <a href="dashboard.php" class="flex items-center gap-3 px-5 py-4 rounded-2xl smooth <?= ($current_page == 'dashboard.php') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10 text-red-100' ?>">
                    <i class="fa-solid fa-house"></i> Dashboard
                </a>
                <a href="data_ambulance.php" class="flex items-center gap-3 px-5 py-4 rounded-2xl smooth <?= ($current_page == 'data_ambulance.php') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10 text-red-100' ?>">
                    <i class="fa-solid fa-truck-medical"></i> Data Ambulance
                </a>
                <a href="donor_darah.php" class="flex items-center gap-3 px-5 py-4 rounded-2xl smooth <?= ($current_page == 'donor_darah.php') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10 text-red-100' ?>">
                    <i class="fa-solid fa-droplet"></i> Donor Darah
                </a>
                <a href="relawan.php" class="flex items-center gap-3 px-5 py-4 rounded-2xl smooth <?= ($current_page == 'relawan.php') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10 text-red-100' ?>">
                    <i class="fa-solid fa-hand-holding-heart"></i> Relawan PMI
                </a>
                <a href="bantuan_darurat.php" class="flex items-center gap-3 px-5 py-4 rounded-2xl smooth <?= ($current_page == 'bantuan_darurat.php') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10 text-red-100' ?>">
                    <i class="fa-solid fa-triangle-exclamation"></i> Bantuan Darurat
                </a>
                <a href="aksi_kemanusiaan.php" class="flex items-center gap-3 px-5 py-4 rounded-2xl smooth <?= ($current_page == 'aksi_kemanusiaan.php') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10 text-red-100' ?>">
                    <i class="fa-solid fa-hand-holding-heart"></i> Aksi Kemanusiaan
                </a>
                <a href="layanan_pmi.php" class="flex items-center gap-3 px-5 py-4 rounded-2xl smooth <?= ($current_page == 'layanan_pmi.php') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10 text-red-100' ?>">
                    <i class="fa-solid fa-house-medical"></i> Layanan PMI
                </a>
                <a href="siaga_bencana.php" class="flex items-center gap-3 px-5 py-4 rounded-2xl smooth <?= ($current_page == 'siaga_bencana.php') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10 text-red-100' ?>">
                    <i class="fa-solid fa-earth-asia"></i> Siaga Bencana
                </a>
                <a href="rumah_sakit.php" class="flex items-center gap-3 px-5 py-4 rounded-2xl smooth <?= ($current_page == 'rumah_sakit.php') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10 text-red-100' ?>">
                    <i class="fa-solid fa-hospital"></i> Rumah Sakit
                </a>
                <a href="pengaturan.php" class="flex items-center gap-3 px-5 py-4 rounded-2xl smooth <?= ($current_page == 'pengaturan.php') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10 text-red-100' ?>">
                    <i class="fa-solid fa-gear"></i> Pengaturan
                </a>
                <a href="logout.php" class="flex items-center gap-3 hover:bg-black/20 px-5 py-4 rounded-2xl smooth mt-10">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </nav>
        </div>
    </aside>

    <main class="flex-1 p-8 flex flex-col justify-between">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-10 w-full">
            <div>
                <h1 class="text-4xl font-bold text-gray-800">Dashboard</h1>
                <p class="text-gray-500 mt-2">Selamat datang di Panel Admin PMI</p>
            </div>
            <div class="mt-5 md:mt-0 flex items-center gap-4">
                <div class="bg-white px-5 py-3 rounded-2xl shadow-sm">
                    <p class="text-sm text-gray-500">Admin Login</p>
                    <h3 class="font-bold text-gray-800"><?= htmlspecialchars($nama_admin); ?></h3>
                </div>
            </div>
        </div>

        <div class="flex-1 flex flex-col items-center justify-center bg-white rounded-3xl p-12 shadow-sm min-h-[400px]">
            <div class="w-24 h-24 bg-red-50 text-red-500 rounded-full flex items-center justify-center text-4xl mb-4">
                <i class="fa-solid fa-chart-pie"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-700">Belum Ada Statistik Utama</h2>
            <p class="text-gray-400 mt-2 text-center max-w-sm">Halaman dashboard utama sengaja dikosongkan. Silakan klik menu <span class="font-semibold text-red-600">Data Ambulance</span> untuk mengelola pelayanan.</p>
        </div>
    </main>
</div>

</body>
</html>