<?php
$koneksi = mysqli_connect("localhost", "root", "", "manajemen_perkuliahan");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Dynamic base URL to support both http://localhost/manajemen_perkuliahan/ and virtual hosts (e.g., http://manajemen_perkuliahan.test/)
$project_dir = 'manajemen_perkuliahan';
if (strpos($_SERVER['REQUEST_URI'], '/' . $project_dir) !== false) {
    $base_url = '/' . $project_dir . '/';
} else {
    $base_url = '/';
}
?>