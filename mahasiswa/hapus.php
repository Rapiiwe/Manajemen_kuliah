<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

$nim = mysqli_real_escape_string($koneksi, $_GET['nim']);

$hapus = mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE nim='$nim'");

if ($hapus) {
    header("Location: index.php?pesan=hapus_sukses");
} else {
    header("Location: index.php?pesan=hapus_gagal");
}
exit();
?>