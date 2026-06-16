<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login_admin.php");
    exit;
}

include 'koneksi.php';

/*
|------------------------------------------------------------------
| AMBIL DATA PERMINTAAN AMBULANCE
|------------------------------------------------------------------
*/
$data = mysqli_query($koneksi,"
SELECT 
    ambulance.*,
    data_ambulance.nama_ambulance,
    data_ambulance.status AS status_ambulance
FROM ambulance
LEFT JOIN data_ambulance
ON ambulance.id_ambulance = data_ambulance.id
ORDER BY ambulance.id DESC
");

if(!$data){
    die(mysqli_error($koneksi));
}

/*
|--------------------------------------------------------------------------
| TOTAL DATA (DINAMIS & REAL-TIME)
|--------------------------------------------------------------------------
*/
$q_total = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM data_ambulance");
$r_total = mysqli_fetch_assoc($q_total);
$total_ambulance = $r_total['total'];

$q_kosong = mysqli_query($koneksi, "SELECT COUNT(*) AS kosong FROM data_ambulance WHERE status = 'Kosong'");
$r_kosong = mysqli_fetch_assoc($q_kosong);
$ambulance_kosong = $r_kosong['kosong'];

$q_terisi = mysqli_query($koneksi, "SELECT COUNT(*) AS terisi FROM data_ambulance WHERE status = 'Terisi'");
$r_terisi = mysqli_fetch_assoc($q_terisi);
$ambulance_terisi = $r_terisi['terisi'];

$q_hari_ini = mysqli_query($koneksi, "SELECT COUNT(*) AS hari_ini FROM ambulance WHERE DATE(tanggal) = CURDATE()");
if ($q_hari_ini) {
    $r_hari_ini = mysqli_fetch_assoc($q_hari_ini);
    $total_permintaan = $r_hari_ini['hari_ini'];
} else {
    $total_permintaan = mysqli_num_rows($data);
}

$nama_admin = isset($_SESSION['nama']) ? $_SESSION['nama'] : $_SESSION['email'];
$current_page = basename($_SERVER['PHP_SELF']); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin PMI - Data Ambulance</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body{ background:#f5f5f5; }
        .gradient-pmi{ background: linear-gradient(135deg,#b91c1c,#ef4444); }
        .smooth{ transition: all .3s ease; }
        .card-hover:hover{ transform: translateY(-5px); }
    </style>
</head>
<body class="font-sans">

<?php if(isset($_GET['status']) && ($_GET['status'] == 'sukses_terima' || $_GET['status'] == 'sukses')): ?>
    <script>
        Swal.fire({
            title: 'Berhasil Diterima!',
            text: 'Permintaan ambulance berhasil diproses dan unit telah diberangkatkan.',
            icon: 'success',
            iconColor: '#ef4444',
            confirmButtonText: 'Oke, Pantau Unit',
            confirmButtonColor: '#b91c1c'
        }).then(() => {
            // Membersihkan parameter URL agar saat halaman di-refresh notif tidak muncul terus-menerus
            window.history.replaceState({}, document.title, window.location.pathname);
        });
    </script>
<?php endif; ?>

<?php if(isset($_GET['status']) && $_GET['status'] == 'sukses_selesai'): ?>
    <script>
        Swal.fire({
            title: 'Tugas Selesai!',
            text: 'Pelayanan telah rampung. Unit ambulance sekarang berstatus Kosong.',
            icon: 'success',
            iconColor: '#22c55e',
            confirmButtonText: 'Selesai',
            confirmButtonColor: '#15803d'
        }).then(() => {
            window.history.replaceState({}, document.title, window.location.pathname);
        });
    </script>
<?php endif; ?>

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

    <main class="flex-1 p-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-10">
            <div>
                <h1 class="text-4xl font-bold text-gray-800">Data Layanan Ambulance</h1>
                <p class="text-gray-500 mt-2">Daftar permintaan unit ambulance dari masyarakat</p>
            </div>
            <div class="mt-5 md:mt-0 flex items-center gap-4">
                <div class="bg-white px-5 py-3 rounded-2xl shadow-sm">
                    <p class="text-sm text-gray-500">Admin Login</p>
                    <h3 class="font-bold text-gray-800"><?= htmlspecialchars($nama_admin); ?></h3>
                </div>
            </div>
        </div>

        <div class="grid md:grid-cols-4 gap-6 mb-10">
            <div class="bg-white rounded-3xl p-6 shadow-sm smooth card-hover flex items-center justify-between">
                <div><p class="text-gray-500">Total Ambulance</p><h2 class="text-4xl font-bold text-gray-800 mt-2"><?= $total_ambulance; ?></h2></div>
                <div class="w-16 h-16 bg-red-100 text-red-600 rounded-2xl flex items-center justify-center text-3xl"><i class="fa-solid fa-truck-medical"></i></div>
            </div>
            <div class="bg-white rounded-3xl p-6 shadow-sm smooth card-hover flex items-center justify-between">
                <div><p class="text-gray-500">Ambulance Kosong</p><h2 class="text-4xl font-bold text-green-600 mt-2"><?= $ambulance_kosong; ?></h2></div>
                <div class="w-16 h-16 bg-green-100 text-green-600 rounded-2xl flex items-center justify-center text-3xl"><i class="fa-solid fa-circle-check"></i></div>
            </div>
            <div class="bg-white rounded-3xl p-6 shadow-sm smooth card-hover flex items-center justify-between">
                <div><p class="text-gray-500">Ambulance Terisi</p><h2 class="text-4xl font-bold text-red-600 mt-2"><?= $ambulance_terisi; ?></h2></div>
                <div class="w-16 h-16 bg-red-100 text-red-600 rounded-2xl flex items-center justify-center text-3xl"><i class="fa-solid fa-triangle-exclamation"></i></div>
            </div>
            <div class="bg-white rounded-3xl p-6 shadow-sm smooth card-hover flex items-center justify-between">
                <div><p class="text-gray-500">Permintaan Hari Ini</p><h2 class="text-4xl font-bold text-blue-600 mt-2"><?= $total_permintaan; ?></h2></div>
                <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-3xl"><i class="fa-solid fa-file-medical"></i></div>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
            <div class="p-6 border-b text-gray-800">
                <h2 class="text-2xl font-bold">Data Permintaan Ambulance Dari Masyarakat</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-red-50 text-gray-700 font-bold">
                        <tr>
                            <th class="text-left px-6 py-4">Ambulance</th>
                            <th class="text-left px-6 py-4">Nama Pasien</th>
                            <th class="text-left px-6 py-4">Tujuan</th>
                            <th class="text-left px-6 py-4">Poli</th>
                            <th class="text-left px-6 py-4">No HP</th>
                            <th class="text-left px-6 py-4">Status</th>
                            <th class="text-left px-6 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                    <?php while($d = mysqli_fetch_array($data)){ ?>
                        <tr class="hover:bg-gray-50/80 transition-all">
                            <td class="px-6 py-5 font-bold text-red-600">
                                <?= !empty($d['nama_ambulance']) ? htmlspecialchars($d['nama_ambulance']) : 'Unit Terhapus (ID: '.$d['id_ambulance'].')'; ?>
                            </td>
                            <td class="px-6 py-5 text-gray-700"><?= htmlspecialchars($d['nama_pasien']); ?></td>
                            <td class="px-6 py-5 text-gray-600"><?= htmlspecialchars($d['tujuan']); ?></td>
                            <td class="px-6 py-5 text-gray-600"><?= htmlspecialchars($d['poli']); ?></td>
                            <td class="px-6 py-5 text-gray-600"><?= htmlspecialchars($d['nohp']); ?></td>
                            <td class="px-6 py-5">
                                <?php if($d['status'] == 'Menunggu'): ?>
                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1.5 rounded-full text-xs font-bold">Menunggu</span>
                                <?php elseif($d['status'] == 'Diproses'): ?>
                                    <span class="bg-blue-100 text-blue-700 px-3 py-1.5 rounded-full text-xs font-bold">Diproses</span>
                                <?php else: ?>
                                    <span class="bg-green-100 text-green-700 px-3 py-1.5 rounded-full text-xs font-bold">Selesai</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex flex-col sm:flex-row gap-2">
                                <?php if($d['status'] == 'Menunggu'){ ?>
                                     <a href="terima.php?id=<?= $d['id']; ?>" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-xl text-sm font-medium inline-flex items-center justify-center gap-2 smooth shadow-sm">
                                         <i class="fa-solid fa-check"></i> Terima
                                     </a>
                                <?php } elseif($d['status'] == 'Diproses'){ ?>
                                    <span class="bg-blue-50 text-blue-700 px-3 py-2 rounded-xl text-xs font-semibold inline-flex items-center gap-1.5 border border-blue-200">
                                         <i class="fa-solid fa-truck-medical"></i> Aktif
                                    </span>
                                    <a href="selesai.php?id=<?= $d['id']; ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-sm font-medium inline-flex items-center justify-center gap-2 smooth shadow-sm">
                                         <i class="fa-solid fa-circle-check"></i> Selesai
                                    </a>
                                <?php } else { ?>
                                     <span class="bg-gray-100 text-gray-500 px-3 py-2 rounded-xl text-xs font-semibold inline-flex items-center gap-1.5">
                                         <i class="fa-solid fa-archive"></i> Pelayanan Selesai
                                     </span>
                                <?php } ?>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

</body>
</html>