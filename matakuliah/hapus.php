<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

$kode_mk = mysqli_real_escape_string($koneksi, $_GET['kode_mk']);


$hapus = mysqli_query($koneksi, "DELETE FROM matakuliah WHERE kode_mk='$kode_mk'");

if ($hapus) {
    header("Location: index.php?pesan=hapus_sukses");
} else {
    header("Location: index.php?pesan=hapus_gagal");
}
exit();
?>