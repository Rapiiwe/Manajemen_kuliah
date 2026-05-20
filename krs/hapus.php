<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$nim = mysqli_real_escape_string($koneksi, $_GET['nim']);

// Proses Hapus
$hapus = mysqli_query($koneksi, "DELETE FROM krs WHERE id='$id'");

if ($hapus) {
    header("Location: ambil.php?nim=$nim&pesan=hapus_berhasil");
} else {
    header("Location: ambil.php?nim=$nim&pesan=hapus_gagal");
}
exit();
?>