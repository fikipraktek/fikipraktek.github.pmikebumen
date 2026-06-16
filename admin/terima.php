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
    | AMBIL DATA AMBULANCE YANG DIPILIH OLEH PASIEN
    |--------------------------------------------------------
    | Kita cari tahu dulu, pasien ini memesan ambulance dengan ID berapa
    */
    $cek_ambulance = mysqli_query($koneksi, "SELECT id_ambulance FROM ambulance WHERE id = '$id'");
    $row = mysqli_fetch_assoc($cek_ambulance);
    
    if ($row) {
        $id_ambulance_terpilih = $row['id_ambulance'];

        /*
        |--------------------------------------------------------
        | UPDATE STATUS PERMINTAAN MENJADI DIPROSES
        |--------------------------------------------------------
        | Mengubah status pesanan masyarakat menjadi 'Diproses'
        */
        mysqli_query($koneksi, "
            UPDATE ambulance
            SET status='Diproses'
            WHERE id='$id'
        ");

        /*
        |--------------------------------------------------------
        | UPDATE STATUS AMBULANCE MENJADI TERISI
        |--------------------------------------------------------
        | Menggunakan $id_ambulance_terpilih agar dinamis sesuai unitnya
        */
        if (!empty($id_ambulance_terpilih)) {
            mysqli_query($koneksi, "
                UPDATE data_ambulance
                SET status='Terisi'
                WHERE id='$id_ambulance_terpilih'
            ");
        }
    }

    /*
    |--------------------------------------------------------
    | PERBAIKAN: KEMBALI KE HALAMAN DATA AMBULANCE
    |--------------------------------------------------------
    | Diarahkan ke data_ambulance.php agar notifikasi SweetAlert suksesnya muncul kembali!
    */
    header("Location: data_ambulance.php?status=sukses_terima");
    exit;

} else {
    // Jika mencoba akses langsung terima.php tanpa ID, kembalikan ke halaman data ambulance
    header("Location: data_ambulance.php");
    exit;
}
?>