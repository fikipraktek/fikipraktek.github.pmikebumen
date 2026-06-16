<?php
include '../admin/koneksi.php';

// Ambil nama file ini sendiri secara otomatis untuk pengalihan halaman nanti
$nama_file_ini = basename($_SERVER['PHP_SELF']);

if(isset($_POST['daftar_donor'])){
    // Amankan input data dari karakter berbahaya (SQL Injection)
    $nama          = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $nik           = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $gol_darah     = mysqli_real_escape_string($koneksi, $_POST['gol_darah']);
    $rhesus        = mysqli_real_escape_string($koneksi, $_POST['rhesus']);
    $nohp          = mysqli_real_escape_string($koneksi, $_POST['nohp']);
    $tanggal_donor = mysqli_real_escape_string($koneksi, $_POST['tanggal_donor']);
    $tempat_donor  = mysqli_real_escape_string($koneksi, $_POST['tempat_donor']);

    // Input data pendaftaran donor darah ke database (Status awal: Menunggu)
    // *Catatan: Pastikan Anda memiliki tabel bernama 'pendaftaran_donor' di database Anda*
    $query = mysqli_query($koneksi, "
        INSERT INTO pendaftaran_donor (
            nama, nik, gol_darah, rhesus, nohp, tanggal_donor, tempat_donor, status
        ) VALUES (
            '$nama', '$nik', '$gol_darah', '$rhesus', '$nohp', '$tanggal_donor', '$tempat_donor', 'Menunggu'
        )
    ");

    if($query){
        echo "
        <script>
            Swal.fire({
                title: 'Pendaftaran Berhasil!',
                text: 'Terima kasih telah bersedia mendonorkan darah Anda. Silakan datang sesuai jadwal.',
                icon: 'success'
            }).then(function() {
                window.location.href = '$nama_file_ini';
            });
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Gagal mendaftar: " . mysqli_error($koneksi) . "');
            window.history.back();
        </script>
        ";
    }
}

/** * SIMULASI DATA STOK DARAH
 * Jika Anda sudah memiliki tabel stok darah di database, silakan ganti array di bawah ini 
 * dengan query database asli, contoh: $stok_darah = mysqli_query($koneksi, "SELECT * FROM stok_darah");
 */
$stok_darah = [
    ['gol' => 'A', 'pos' => 45, 'neg' => 5],
    ['gol' => 'B', 'pos' => 12, 'neg' => 2], // Angka kecil untuk simulasi status "Kritis"
    ['gol' => 'AB', 'pos' => 28, 'neg' => 4],
    ['gol' => 'O', 'pos' => 88, 'neg' => 12],
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Donor Darah - PMI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background: linear-gradient(135deg, #fcfcfc, #fff0f0); }
        .glass { background: rgba(255, 255, 255, 0.88); backdrop-filter: blur(12px); }
        .gradient-pmi { background: linear-gradient(135deg, #b91c1c, #ef4444); }
        .smooth { transition: all .3s ease; }
        .card-hover:hover { transform: translateY(-6px); }
    </style>
</head>
<body class="font-sans text-gray-800 antialiased min-h-screen">

    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 gradient-pmi text-white rounded-xl flex items-center justify-center text-xl font-bold shadow-md">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-tight text-gray-900">Palang Merah Indonesia</h1>
                    <p class="text-xs text-gray-500 font-medium">Kabupaten Kebumen</p>
                </div>
            </div>
            
            <div class="hidden md:flex items-center gap-8 font-medium text-gray-600">
                <a href="../masyarakat/dashboard_masyarakat.php" class="hover:text-red-600 smooth">Beranda</a>
                <a href="../layanan_pmi.php" class="hover:text-red-600 smooth">Layanan PMI</a>
                <a href="donor_darah_info.php" class="text-red-600 font-semibold border-b-2 border-red-600 pb-1">Info Donor</a>
                <a href="pendaftaran_relawan.php" class="hover:text-red-600 smooth">Gabung Relawan</a>
            </div>

            <div>
                <a href="layanan_pmi.php" class="border border-gray-300 text-gray-700 px-4 py-2 rounded-xl text-sm font-medium hover:bg-gray-50 smooth">
                    <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-10">
        
        <div class="gradient-pmi rounded-[30px] p-8 text-white shadow-2xl relative overflow-hidden mb-12">
            <div class="absolute top-0 right-0 w-80 h-80 bg-white/10 rounded-full -mr-20 -mt-20"></div>
            <div class="relative z-10 grid md:grid-cols-2 gap-8 items-center">
                <div>
                    <span class="bg-white/20 text-white text-xs px-4 py-1.5 rounded-full font-bold uppercase tracking-wider">Setetes Darah, Sejuta Harapan</span>
                    <h2 class="text-3xl md:text-5xl font-black mt-4 leading-tight">Dashboard Informasi & Pendaftaran Donor Darah</h2>
                    <p class="mt-4 text-red-100 text-sm md:text-base font-light leading-relaxed">
                        Pantau ketersediaan stok darah real-time di UDD PMI Kabupaten Kebumen dan daftarkan diri Anda menjadi pahlawan kemanusiaan hari ini.
                    </p>
                    <button onclick="scrollKeForm()" class="mt-6 bg-white text-red-600 font-bold px-6 py-3 rounded-xl shadow-lg hover:bg-red-50 smooth text-sm">
                        <i class="fa-solid fa-heart-pulse mr-1"></i> Daftar Donor Sekarang
                    </button>
                </div>
                <div class="flex justify-center md:justify-end">
                    <div class="w-24 h-24 md:w-36 md:w-36 bg-white/20 rounded-full flex items-center justify-center text-5xl md:text-7xl animate-bounce">
                        <i class="fa-solid fa-droplet text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-12">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-2xl font-extrabold text-gray-900">Stok Darah Real-Time</h3>
                    <p class="text-sm text-gray-500 mt-1">Status ketersediaan kantong darah di Unit Donor Darah (UDD)</p>
                </div>
                <div class="text-xs font-semibold bg-gray-100 text-gray-600 px-3 py-1.5 rounded-lg border border-gray-200">
                    <i class="fa-solid fa-rotate mr-1"></i> Diperbarui hari ini
                </div>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach($stok_darah as $sd) { 
                    $total_stok = $sd['pos'] + $sd['neg'];
                    // Indikator jika total stok di bawah 20 kantong dianggap KRITIS
                    $is_kritis = ($total_stok < 20);
                ?>
                    <div class="glass border rounded-[28px] p-6 shadow-sm smooth card-hover <?= $is_kritis ? 'border-red-300 bg-red-50/50' : 'border-gray-100' ?>">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-14 h-14 rounded-2xl font-black text-2xl flex items-center justify-center <?= $is_kritis ? 'bg-red-600 text-white animate-pulse' : 'bg-red-50 text-red-600' ?>">
                                <?= $sd['gol']; ?>
                            </div>
                            <span class="text-xs font-bold px-3 py-1 rounded-full <?= $is_kritis ? 'bg-red-200 text-red-800' : 'bg-green-100 text-green-800' ?>">
                                <?= $is_kritis ? 'Stok Kritis' : 'Tersedia' ?>
                            </span>
                        </div>
                        
                        <div class="space-y-2 mt-4">
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Rhesus (+) :</span>
                                <span class="font-bold text-gray-900"><?= $sd['pos']; ?> Kantong</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Rhesus (-) :</span>
                                <span class="font-bold text-gray-900"><?= $sd['neg']; ?> Kantong</span>
                            </div>
                            <div class="border-t border-dashed border-gray-200 pt-2 flex justify-between text-base font-bold text-gray-900">
                                <span>Total:</span>
                                <span class="<?= $is_kritis ? 'text-red-600' : 'text-gray-900' ?>"><?= $total_stok; ?> Kantong</span>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>

        <div id="sectionForm" class="glass border border-gray-100 rounded-[30px] shadow-xl p-8 max-w-4xl mx-auto hidden mt-10">
            <div class="mb-8 border-b border-gray-100 pb-4 flex items-center gap-3">
                <div class="w-12 h-12 bg-red-50 text-red-600 rounded-xl flex items-center justify-center text-xl shadow-inner">
                    <i class="fa-solid fa-clipboard-user"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900">Formulir Pendaftaran Donor Darah</h3>
                    <p class="text-sm text-gray-500 mt-0.5">Isi data diri Anda secara lengkap dan benar untuk mempercepat verifikasi di lokasi.</p>
                </div>
            </div>

            <form action="" method="POST" class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-2 uppercase tracking-wide">Nama Lengkap Pendonor</label>
                    <input type="text" name="nama" placeholder="Contoh: Ahmad Subagyo" required class="w-full bg-white border border-gray-200 rounded-xl p-4 focus:outline-none focus:border-red-500 smooth">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-2 uppercase tracking-wide">Nomor Induk Kependudukan (NIK)</label>
                    <input type="number" name="nik" placeholder="16 Digit NIK KTP Anda" required class="w-full bg-white border border-gray-200 rounded-xl p-4 focus:outline-none focus:border-red-500 smooth">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-2 uppercase tracking-wide">Golongan Darah</label>
                    <select name="gol_darah" class="w-full bg-white border border-gray-200 rounded-xl p-4 focus:outline-none focus:border-red-500 smooth">
                        <option>A</option>
                        <option>B</option>
                        <option>AB</option>
                        <option>O</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-2 uppercase tracking-wide">Jenis Rhesus</label>
                    <select name="rhesus" class="w-full bg-white border border-gray-200 rounded-xl p-4 focus:outline-none focus:border-red-500 smooth">
                        <option>Positif (+)</option>
                        <option>Negatif (-)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-2 uppercase tracking-wide">Nomor WhatsApp Aktif</label>
                    <input type="text" name="nohp" placeholder="Contoh: 0812345678" required class="w-full bg-white border border-gray-200 rounded-xl p-4 focus:outline-none focus:border-red-500 smooth">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-2 uppercase tracking-wide">Rencana Tanggal Donor</label>
                    <input type="date" name="tanggal_donor" required class="w-full bg-white border border-gray-200 rounded-xl p-4 focus:outline-none focus:border-red-500 smooth">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-600 mb-2 uppercase tracking-wide">Lokasi Pelaksanaan Donor</label>
                    <select name="tempat_donor" class="w-full bg-white border border-gray-200 rounded-xl p-4 focus:outline-none focus:border-red-500 smooth">
                        <option>Markas PMI Cabang Kebumen (Jl. Jend. A. Yani)</option>
                        <option>Unit Bus Keliling PMI (Event Alun-Alun)</option>
                    </select>
                </div>

                <div class="md:col-span-2 mt-2">
                    <button type="submit" name="daftar_donor" class="w-full gradient-pmi text-white font-bold py-4 rounded-xl shadow-xl hover:opacity-95 smooth flex items-center justify-center gap-2 text-base">
                        <i class="fa-solid fa-paper-plane"></i> Kirim Pendaftaran Donor
                    </button>
                </div>
            </form>
        </div>
    </main>

    <footer class="bg-gray-900 text-white py-12 px-6 border-t border-gray-800 text-center mt-20">
        <div class="max-w-2xl mx-auto">
            <p class="text-sm text-gray-400">© 2026 Palang Merah Indonesia Kabupaten Kebumen. Layanan ini disediakan secara terbuka untuk umum.</p>
            <p class="text-xs text-gray-500 mt-2">Syarat donor dasar: Berusia 17-60 tahun, berat badan minimal 45 kg, tidur malam minimal 5 jam, serta sehat jasmani.</p>
        </div>
    </footer>

    <script>
    function scrollKeForm() {
        const formDiv = document.getElementById('sectionForm');
        formDiv.classList.remove('hidden');
        formDiv.scrollIntoView({ behavior: 'smooth' });
    }
    </script>
</body>
</html>