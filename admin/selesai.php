<?php
session_start();

// 1. Pastikan admin sudah login sebelum bisa mengakses file ini
if (!isset($_SESSION['email'])) {
    header("Location: login_admin.php");
    exit;
}

include 'koneksi.php';

// 2. VALIDASI: Pastikan parameter 'id' ada di URL dan tidak kosong
if (isset($_GET['id']) && !empty($_GET['id'])) {
    
    // Amankan input ID dari SQL Injection
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);

    /*
    |--------------------------------------------------------
    | AMBIL DATA AMBULANCE YANG SELESAI BERTUGAS
    |--------------------------------------------------------
    | Kita cari tahu dulu, pasien ini kemarin menggunakan ambulance dengan ID berapa
    */
    $cek_ambulance = mysqli_query($koneksi, "SELECT id_ambulance FROM ambulance WHERE id = '$id'");
    $row = mysqli_fetch_assoc($cek_ambulance);
    
    if ($row) {
        $id_ambulance_terpilih = $row['id_ambulance'];

        /*
        |--------------------------------------------------------
        | UPDATE STATUS PERMINTAAN MENJADI SELESAI
        |--------------------------------------------------------
        */
        mysqli_query($koneksi, "
            UPDATE ambulance
            SET status='Selesai'
            WHERE id='$id'
        ");

        /*
        |--------------------------------------------------------
        | UPDATE STATUS AMBULANCE MENJADI KOSONG KEMBALI
        |--------------------------------------------------------
        | Menggunakan $id_ambulance_terpilih agar ambulance yang selesai 
        | bertugas otomatis tersedia kembali (Kosong).
        */
        if (!empty($id_ambulance_terpilih)) {
            mysqli_query($koneksi, "
                UPDATE data_ambulance
                SET status='Kosong'
                WHERE id='$id_ambulance_terpilih'
            ");
        }
    }

    /*
    |--------------------------------------------------------
    | PERBAIKAN LOGIKA: KEMBALI KE HALAMAN DATA AMBULANCE
    |--------------------------------------------------------
    | Diarahkan ke data_ambulance.php agar notifikasi sukses 
    | dari SweetAlert bisa terpanggil dengan normal!
    */
    header("Location: data_ambulance.php?status=sukses_selesai");
    exit;

} else {
    // Jika mencoba akses langsung selesai.php tanpa ID, kembalikan ke halaman data ambulance
    header("Location: data_ambulance.php");
    exit;
}
?>