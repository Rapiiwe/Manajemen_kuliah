<?php 
session_start();
// 1. Perbaikan Path: Naik satu tingkat ke folder utama
include '../koneksi.php'; 

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

// 2. Ambil ID dari URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 3. Gunakan variabel $koneksi (sesuai file koneksi.php kamu)
    $query = "DELETE FROM nilai WHERE id_nilai = '$id'";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='index.php';</script>";
    } else {
        // Tampilkan error jika gagal
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    // Jika tidak ada ID, balikkan ke halaman utama nilai
    header("Location: index.php");
}
?>