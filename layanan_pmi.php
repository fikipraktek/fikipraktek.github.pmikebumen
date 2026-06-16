<?php
include 'admin/koneksi.php';

// Menentukan halaman aktif untuk navigasi navbar
$current_page = basename($_SERVER['PHP_SELF']); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Kemanusiaan - PMI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background-color: #fcfcfc; }
        .gradient-pmi { background: linear-gradient(135deg, #b91c1c, #ef4444); }
        .smooth { transition: all .3s ease; }
        .card-hover:hover { transform: translateY(-5px); }
    </style>
</head>
<body class="font-sans text-gray-800 antialiased">

    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 gradient-pmi text-white rounded-xl flex items-center justify-center text-xl font-bold shadow-md">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-tight text-gray-900">Palang Merah Indonesia</h1>
                    <p class="text-xs text-gray-500 font-medium">Layanan Masyarakat</p>
                </div>
            </div>
            
            <div class="hidden md:flex items-center gap-8 font-medium text-gray-600">
                <a href="masyarakat/dashboard_masyarakat.php" class="hover:text-red-600 smooth">Beranda</a>
                <a href="layanan_pmi.php" class="text-red-600 font-semibold border-b-2 border-red-600 pb-1">Layanan PMI</a>
                <a href="donordarah/donor_darah.php" class="hover:text-red-600 smooth">Info Donor</a>
                <a href="pendaftaran_relawan.php" class="hover:text-red-600 smooth">Gabung Relawan</a>
            </div>

            <div>
                <a href="layanan_ambulance.php" class="gradient-pmi text-white px-5 py-2.5 rounded-xl font-medium shadow-sm hover:opacity-90 smooth text-sm inline-flex items-center gap-2">
                    <i class="fa-solid fa-phone-volume animate-pulse"></i> Hubungi Darurat
                </a>
            </div>
        </div>
    </nav>

    <header class="gradient-pmi text-white py-16 px-6 shadow-inner text-center">
        <div class="max-w-4xl mx-auto">
            <span class="bg-white/20 text-white text-xs px-4 py-1.5 rounded-full font-bold uppercase tracking-wider">Kami Siap Melayani</span>
            <h1 class="text-4xl md:text-5xl font-extrabold mt-4 tracking-tight leading-tight">Layanan Sosial & Kemanusiaan</h1>
            <p class="text-red-100 mt-4 text-base md:text-lg max-w-2xl mx-auto font-light">
                Komitmen Palang Merah Indonesia untuk memberikan pertolongan tercepat, akurat, dan merata bagi seluruh lapisan masyarakat.
            </p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-16">
        
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900">Kategori Layanan Kami</h2>
            <p class="text-gray-500 mt-2">Pilih jenis layanan yang Anda butuhkan di bawah ini</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between smooth card-hover">
                <div>
                    <div class="w-14 h-14 bg-red-50 text-red-600 rounded-2xl flex items-center justify-center text-2xl mb-5 shadow-inner">
                        <i class="fa-solid fa-truck-medical"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Ambulans & Medis</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Menyediakan layanan ambulans gawat darurat (atau ambulans gratis untuk wilayah tertentu) dan dukungan tim medis saat terjadi kecelakaan atau bencana.
                    </p>
                </div>
                <div class="mt-8">
                    <a href="layanan_ambulance.php" class="w-full text-center block border border-red-600 text-red-600 hover:bg-red-600 hover:text-white py-3 rounded-xl text-sm font-semibold smooth">
                        Permintaan Ambulans
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between smooth card-hover">
                <div>
                    <div class="w-14 h-14 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center text-2xl mb-5 shadow-inner">
                        <i class="fa-solid fa-kit-medical"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Pertolongan Pertama (First Aid)</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Memberikan pelatihan dasar dan tindakan pertolongan pertama bagi masyarakat umum maupun instansi untuk menyelamatkan nyawa sebelum mendapatkan perawatan medis lanjutan.
                    </p>
                </div>
                <div class="mt-8">
                    <button onclick="Swal.fire('Info Pelatihan','Silakan hubungi markas PMI terdekat atau kirim pesan melalui kontak kami untuk pendaftaran kelas First Aid.','info')" class="w-full border border-orange-500 text-orange-600 hover:bg-orange-500 hover:text-white py-3 rounded-xl text-sm font-semibold smooth">
                        Ajukan Pelatihan
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between smooth card-hover">
                <div>
                    <div class="w-14 h-14 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center text-2xl mb-5 shadow-inner">
                        <i class="fa-solid fa-hand-holding-heart"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Pelayanan Sosial & Kesehatan</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Memberikan dukungan psikososial pasca bencana, penyuluhan kesehatan terpadu bagi lingkungan, hingga program bimbingan Perawatan Keluarga.
                    </p>
                </div>
                <div class="mt-8">
                    <button onclick="Swal.fire('Pelayanan Sosial','Program berjalan berkala meliputi home care dan trauma healing di lokasi terdampak bencana.','info')" class="w-full border border-green-600 text-green-600 hover:bg-green-600 hover:text-white py-3 rounded-xl text-sm font-semibold smooth">
                        Lihat Program Sosial
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between smooth card-hover">
                <div>
                    <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl mb-5 shadow-inner">
                        <i class="fa-solid fa-people-arrows"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Pemulihan Hubungan Keluarga (RFL)</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Membantu mencari dan menyatukan kembali anggota keluarga yang terpisah akibat konflik sosial, bencana alam, ataupun musibah kecelakaan besar.
                    </p>
                </div>
                <div class="mt-8">
                    <button onclick="Swal.fire('Layanan RFL','Jika ada anggota keluarga yang hilang akibat bencana/konflik, Anda bisa mengajukan formulir pencarian gratis di Markas PMI.','info')" class="w-full border border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white py-3 rounded-xl text-sm font-semibold smooth">
                        Laporkan Kehilangan
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between smooth card-hover md:col-span-2 lg:col-span-2">
                <div>
                    <div class="w-14 h-14 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center text-2xl mb-5 shadow-inner">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Pendidikan dan Pelatihan Relawan</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Pembinaan berkelanjutan untuk Palang Merah Remaja (PMR) tingkat mula/madya/wira di sekolah-sekolah, serta perekrutan Korps Sukarela (KSR) maupun Tenaga Sukarela (TSR) berbasis kompetensi profesi.
                    </p>
                </div>
                <div class="mt-8 flex flex-col sm:flex-row gap-4">
                    <a href="pendaftaran_relawan" class="flex-1 text-center bg-gray-900 hover:bg-black text-white py-3 rounded-xl text-sm font-semibold smooth">
                        Daftar Relawan (KSR/TSR)
                    </a>
                </div>
            </div>

        </div>
    </main>

    <footer class="bg-gray-900 text-white py-12 px-6 border-t border-gray-800 text-center">
        <div class="max-w-2xl mx-auto">
            <p class="text-sm text-gray-400">© 2026 Palang Merah Indonesia. Layanan ini disediakan secara terbuka untuk umum.</p>
            <p class="text-xs text-gray-500 mt-2">Hubungi Call Center lokal atau kunjungi Markas Cabang PMI terdekat di wilayah Anda untuk info tanggap darurat instan.</p>
        </div>
    </footer>

</body>
</html>