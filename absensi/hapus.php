<?php
session_start();
include "../koneksi.php";

// Proteksi: Cek login
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

// Ambil ID dan amankan
$id = mysqli_real_escape_string($koneksi, $_GET['id']);

// Eksekusi Hapus
$hapus = mysqli_query($koneksi, "DELETE FROM absensi WHERE id_absensi='$id'");

if ($hapus) {
    header("Location: index.php?pesan=hapus_sukses");
} else {
    header("Location: index.php?pesan=hapus_gagal");
}
exit();
?>