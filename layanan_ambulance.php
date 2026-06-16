<?php
include 'admin/koneksi.php';

// Ambil nama file ini sendiri secara otomatis tanpa ekstensi untuk keselarasan .htaccess
$nama_file_ini = basename($_SERVER['PHP_SELF'], ".php");

if(isset($_POST['kirim'])){

    // Amankan input data dari karakter berbahaya (SQL Injection)
    $id_ambulance     = mysqli_real_escape_string($koneksi, $_POST['id_ambulance']);
    $tanggal          = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $jam              = mysqli_real_escape_string($koneksi, $_POST['jam']);
    $nama_pasien      = mysqli_real_escape_string($koneksi, $_POST['nama_pasien']);
    $alamat           = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $tujuan           = mysqli_real_escape_string($koneksi, $_POST['tujuan']);
    $poli             = mysqli_real_escape_string($koneksi, $_POST['poli']);
    $posisi           = mysqli_real_escape_string($koneksi, $_POST['posisi']);
    $oksigen          = mysqli_real_escape_string($koneksi, $_POST['oksigen']);
    $diagnosa         = mysqli_real_escape_string($koneksi, $_POST['diagnosa']);
    $faskes           = mysqli_real_escape_string($koneksi, $_POST['faskes']);
    $pendamping       = mysqli_real_escape_string($koneksi, $_POST['pendamping']);
    $nama_pendamping  = mysqli_real_escape_string($koneksi, $_POST['nama_pendamping']);
    $nohp             = mysqli_real_escape_string($koneksi, $_POST['nohp']);

    // Input data pendaftaran ke database dengan status awal 'Menunggu' (Belum Diterima Admin)
    $query = mysqli_query($koneksi,"
        INSERT INTO ambulance (
            id_ambulance, tanggal, jam, nama_pasien, alamat, tujuan, poli, 
            posisi, oksigen, diagnosa, faskes, pendamping, nama_pendamping, nohp, status
        ) VALUES (
            '$id_ambulance', '$tanggal', '$jam', '$nama_pasien', '$alamat', '$tujuan', '$poli', 
            '$posisi', '$oksigen', '$diagnosa', '$faskes', '$pendamping', '$nama_pendamping', '$nohp', 'Menunggu'
        )
    ");

    if($query){
        // Fitur SweetAlert2 agar lebih modern & interaktif
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            setTimeout(function() {
                Swal.fire({
                    title: 'Permintaan Dikirim!',
                    text: 'Pendaftaran ambulance berhasil terkirim. Status saat ini: Diproses (Menunggu Konfirmasi Admin).',
                    icon: 'success'
                }).then(function() {
                    window.location.href = '$nama_file_ini';
                });
            }, 100);
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Gagal mengirim data: " . mysqli_error($koneksi) . "');
            window.history.back();
        </script>
        ";
    }
}

// Mengambil seluruh armada ambulance
$dataAmbulance = mysqli_query($koneksi,"
    SELECT * FROM data_ambulance
    ORDER BY id ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Ambulance PMI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body{ background: linear-gradient(135deg,#f5f5f5,#ffe5e5); }
        .glass{ background: rgba(255,255,255,0.88); backdrop-filter: blur(12px); }
        .gradient-pmi{ background: linear-gradient(135deg,#b91c1c,#ef4444); }
        .smooth{ transition: all .3s ease; }
        .hover-card:hover{ transform: translateY(-6px); }
    </style>
</head>
<body class="font-sans min-h-screen">

<nav class="bg-white shadow-md sticky top-0 z-50 mb-6">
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
            <a href="layanan_pmi.php" class="hover:text-red-600 smooth">Layanan PMI</a>
            <a href="donor_darah_info" class="hover:text-red-600 smooth">Info Donor</a>
        </div>
        <div>
            <a href="layanan_pmi" class="border border-gray-300 text-gray-700 px-4 py-2 rounded-xl text-sm font-medium hover:bg-gray-50 smooth">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
    </div>
</nav>

<div class="max-w-7xl mx-auto px-4 py-4">

    <div class="gradient-pmi rounded-[30px] p-6 text-white shadow-2xl relative overflow-hidden mb-8">
        <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -mr-24 -mt-24"></div>
        <div class="relative z-10 grid md:grid-cols-2 gap-20 items-center">
            <div class="md:pr-10">
                <span class="bg-white/20 px-4 py-2 rounded-full text-sm font-semibold">PMI Indonesia</span>
                <h1 class="text-3xl md:text-4xl font-black mt-4 leading-tight">
                    Layanan Ambulance <br> Gratis PMI Kabupaten Kebumen
                </h1>
                <p class="mt-5 text-red-100 text-lg leading-relaxed">
                    PMI Kabupaten Kebumen menyediakan layanan ambulance gratis untuk membantu mobilitas medis darurat masyarakat.
                </p>
            </div>
            <div class="flex justify-center">
                <img src="assets/gambarambulance.png" class="w-full max-w-xs rounded-[25px] shadow-2xl border-4 border-white/20 object-cover" onerror="this.src='https://placehold.co/400x300?text=Ambulance+PMI'">
            </div>
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-6 mb-6">
    <?php 
    while($a = mysqli_fetch_array($dataAmbulance)){ 
        $id_amb = $a['id'];

        // Cek apakah ada permintaan masuk dari masyarakat untuk ID ambulance ini yang statusnya masih 'Menunggu'
        $cek_permintaan = mysqli_query($koneksi, "SELECT * FROM ambulance WHERE id_ambulance = '$id_amb' AND status = 'Menunggu' LIMIT 1");
        $ada_request = mysqli_num_rows($cek_permintaan);

        // Menentukan status visual kartu berdasarkan kondisi database
        if ($ada_request > 0) {
            $status_tampil = "Diproses";
            $bg_color = "border-blue-200 opacity-90";
            $badge_color = "bg-blue-100 text-blue-700";
            $icon_color = "bg-blue-100 text-blue-600";
            $keterangan = "Permintaan Anda sedang ditinjau dan divalidasi oleh petugas admin.";
            $action_click = "onclick=\"Swal.fire('Mohon Tunggu','Ambulance ini sedang dalam tahap verifikasi penugasan oleh Admin.','warning')\"";
        } elseif ($a['status'] == 'Kosong') {
            $status_tampil = "Kosong";
            $bg_color = "cursor-pointer border-4 border-green-200 hover:border-green-400";
            $badge_color = "bg-green-100 text-green-700";
            $icon_color = "bg-green-100 text-green-600";
            $keterangan = "Klik untuk mengisi formulir pendaftaran peminjaman ambulance gratis.";
            $action_click = "onclick='bukaForm(".$id_amb.")'";
        } else {
            $status_tampil = "Terisi";
            $bg_color = "border-4 border-red-200 opacity-80";
            $badge_color = "bg-red-100 text-red-700";
            $icon_color = "bg-red-100 text-red-600";
            $keterangan = "Ambulance sedang bertugas di lapangan melayani pasien lain.";
            $action_click = "onclick=\"Swal.fire('Unit Sibuk','Ambulance ini sedang tidak tersedia karena sedang menjalankan pelayanan medis.','error')\"";
        }
    ?>
        
        <div <?= $action_click; ?> class="glass rounded-[35px] p-8 shadow-xl smooth hover-card <?= $bg_color; ?>">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">
                        Ambulance PMI <?= str_pad($a['id'],2,'0',STR_PAD_LEFT); ?>
                    </h2>
                    <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                        <?= $keterangan; ?>
                    </p>
                </div>
                <div class="w-20 h-20 rounded-3xl flex items-center justify-center text-4xl <?= $icon_color; ?> shrink-0">
                    <i class="fa-solid fa-truck-medical"></i>
                </div>
            </div>

            <div class="px-5 py-3 rounded-2xl inline-block font-bold <?= $badge_color; ?>">
                Status : <?= $status_tampil; ?>
            </div>
        </div>

    <?php } ?>
    </div>

    <div id="formAmbulance" class="glass rounded-[30px] shadow-xl p-6 hidden mt-10 border border-gray-100">
        <div class="mb-6 border-b border-gray-100 pb-4">
            <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="fa-solid fa-file-invoice text-red-600"></i> Formulir Permintaan Ambulance <span id="label_id" class="text-red-600"></span>
            </h3>
            <p class="text-sm text-gray-500 mt-1">Lengkapi data di bawah ini secara valid untuk mempermudah koordinasi lapangan.</p>
        </div>

        <form action="" method="POST" class="grid md:grid-cols-2 gap-6">
            <input type="hidden" name="id_ambulance" id="id_ambulance">

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-2 uppercase">Tanggal Penggunaan</label>
                <input type="date" name="tanggal" required class="w-full bg-white border border-gray-200 rounded-2xl p-4 focus:outline-none focus:border-red-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-2 uppercase">Jam Keberangkatan</label>
                <input type="time" name="jam" required class="w-full bg-white border border-gray-200 rounded-2xl p-4 focus:outline-none focus:border-red-500">
            </div>
            
            <input type="text" name="nama_pasien" placeholder="Nama Lengkap Pasien" required class="w-full bg-white border border-gray-200 rounded-2xl p-4 focus:outline-none focus:border-red-500">
            <input type="text" name="alamat" placeholder="Alamat Penjemputan Rumah Pasien" required class="w-full bg-white border border-gray-200 rounded-2xl p-4 focus:outline-none focus:border-red-500">
            <input type="text" name="tujuan" placeholder="Rumah Sakit / Lokasi Tujuan" required class="w-full bg-white border border-gray-200 rounded-2xl p-4 focus:outline-none focus:border-red-500">
            <input type="text" name="poli" placeholder="Poli Tujuan Rujukan (Contoh: Saraf / Umum)" required class="w-full bg-white border border-gray-200 rounded-2xl p-4 focus:outline-none focus:border-red-500">

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-2 uppercase">Kondisi Posisi Pasien</label>
                <select name="posisi" class="w-full bg-white border border-gray-200 rounded-2xl p-4 focus:outline-none focus:border-red-500">
                    <option>Berbaring</option>
                    <option>Duduk</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-2 uppercase">Butuh Tabung Oksigen?</label>
                <select name="oksigen" class="w-full bg-white border border-gray-200 rounded-2xl p-4 focus:outline-none focus:border-red-500">
                    <option>Ya</option>
                    <option>Tidak</option>
                </select>
            </div>

            <input type="text" name="diagnosa" placeholder="Diagnosa Singkat Penyakit Pasien" required class="w-full bg-white border border-gray-200 rounded-2xl p-4 focus:outline-none focus:border-red-500">
            <input type="text" name="faskes" placeholder="Faskes Perujuk (Contoh: Puskesmas Gombong)" required class="w-full bg-white border border-gray-200 rounded-2xl p-4 focus:outline-none focus:border-red-500">

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-2 uppercase">Keluarga Pendamping</label>
                <select name="pendamping" class="w-full bg-white border border-gray-200 rounded-2xl p-4 focus:outline-none focus:border-red-500">
                    <option>Ada</option>
                    <option>Tidak Ada</option>
                </select>
            </div>

            <input type="text" name="nama_pendamping" placeholder="Nama Lengkap Keluarga Penanggung Jawab" class="w-full bg-white border border-gray-200 rounded-2xl p-4 focus:outline-none focus:border-red-500">

            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-gray-600 mb-2 uppercase">Nomor WhatsApp / HP Aktif</label>
                <input type="text" name="nohp" placeholder="Contoh: 08123456789" required class="w-full bg-white border border-gray-200 rounded-2xl p-4 focus:outline-none focus:border-red-500">
            </div>

            <div class="md:col-span-2">
                <button type="submit" name="kirim" class="w-full gradient-pmi text-white font-bold py-5 rounded-2xl shadow-xl smooth hover:opacity-90 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-paper-plane"></i> Kirim Pendaftaran Ambulance
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function bukaForm(id){
    // Pad ID ke format 2 digit untuk tampilan judul formulir yang estetik
    let formattedId = id.toString().padStart(2, '0');
    
    document.getElementById('id_ambulance').value = id;
    document.getElementById('label_id').innerText = "(Ambulance PMI " + formattedId + ")";
    document.getElementById('formAmbulance').classList.remove('hidden');
    document.getElementById('formAmbulance').scrollIntoView({ behavior: 'smooth' });
}
</script>
</body>
</html>