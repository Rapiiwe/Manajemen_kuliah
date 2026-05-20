<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once __DIR__ . "/../koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: " . $base_url . "login.php");
    exit;
}

$current_page = $_SERVER['PHP_SELF'];
$is_dashboard = (strpos($current_page, 'index.php') !== false && strpos($current_page, 'mahasiswa') === false && strpos($current_page, 'matakuliah') === false && strpos($current_page, 'krs') === false && strpos($current_page, 'nilai') === false && strpos($current_page, 'absensi') === false);
$is_mahasiswa = (strpos($current_page, '/mahasiswa/') !== false);
$is_matakuliah = (strpos($current_page, '/matakuliah/') !== false);
$is_krs = (strpos($current_page, '/krs/') !== false);
$is_nilai = (strpos($current_page, '/nilai/') !== false);
$is_absensi = (strpos($current_page, '/absensi/') !== false);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Sistem Akademik' ?> | UPI YPTK</title>
    
    <!-- Google Fonts for Neobrutalism Comic Aesthetic -->
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= $base_url ?>assets/css/style.css">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <div class="p-4 d-flex flex-column" id="sidebar-wrapper">
        <div class="d-flex align-items-center mb-4 px-2">
            <div class="logo-box bg-warning text-dark d-flex align-items-center justify-content-center me-2 hover-grow" style="width: 45px; height: 45px; border: 3px solid #1A1A1A; box-shadow: 2px 2px 0px #1A1A1A; border-radius: 8px;">
                <i class="bi bi-mortarboard-fill fs-4"></i>
            </div>
            <h4 class="mb-0 fw-extrabold text-dark tracking-tight font-comic" style="font-size: 1.3rem;">UPI YPTK</h4>
        </div>
        
        <hr class="border-2 border-dark opacity-100 my-3">

        <ul class="nav flex-column gap-2 mt-2">
            <li class="nav-item">
                <a href="<?= $base_url ?>index.php" class="nav-btn <?= $is_dashboard ? 'active' : '' ?>">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a href="<?= $base_url ?>mahasiswa/index.php" class="nav-btn <?= $is_mahasiswa ? 'active' : '' ?>">
                    <i class="bi bi-people"></i>
                    <span>Mahasiswa</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a href="<?= $base_url ?>matakuliah/index.php" class="nav-btn <?= $is_matakuliah ? 'active' : '' ?>">
                    <i class="bi bi-book"></i>
                    <span>Mata Kuliah</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a href="<?= $base_url ?>krs/index.php" class="nav-btn <?= $is_krs ? 'active' : '' ?>">
                    <i class="bi bi-file-earmark-ruled"></i>
                    <span>KRS</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="<?= $base_url ?>nilai/index.php" class="nav-btn <?= $is_nilai ? 'active' : '' ?>">
                    <i class="bi bi-journal-check"></i>
                    <span>Nilai</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="<?= $base_url ?>absensi/index.php" class="nav-btn <?= $is_absensi ? 'active' : '' ?>">
                    <i class="bi bi-calendar-check"></i>
                    <span>Absensi</span>
                </a>
            </li>

            <li class="nav-item mt-4">
                <hr class="border-2 border-dark opacity-100 my-2">
                <a href="<?= $base_url ?>logout.php" class="nav-btn nav-btn-danger">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>
                </a>
            </li>
        </ul>

        <div class="mt-auto p-3 bg-white border border-3 border-dark rounded-4 shadow-comic-sm" style="box-shadow: 3px 3px 0px #1A1A1A;">
            <div class="d-flex align-items-center">
                <div class="avatar-circle me-2 bg-info text-dark border border-2 border-dark fw-bold text-center" style="width: 38px; height: 38px; line-height: 34px; border-radius: 50%; font-size: 0.85rem;">
                    <?= strtoupper(substr($_SESSION['nama'] ?? 'AD', 0, 2)) ?>
                </div>
                <div class="small text-truncate">
                    <p class="mb-0 fw-extrabold text-dark text-truncate" style="font-size: 0.85rem;"><?= $_SESSION['nama'] ?? 'Admin' ?></p>
                    <p class="mb-0 text-success fw-bold" style="font-size: 0.75rem;"><i class="bi bi-circle-fill me-1"></i>online</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Page Content Wrapper -->
    <div id="page-content-wrapper" class="w-100 d-flex flex-column">
        
        <!-- Header / Navbar -->
        <nav class="navbar navbar-expand-lg sticky-top border-bottom border-3 border-dark bg-white py-3">
            <div class="container-fluid px-4">
                <div>
                    <h5 class="mb-0 fw-extrabold text-dark font-comic" style="font-size: 1.15rem;">
                        <span class="text-muted fw-bold">SISTEM</span> / <?= strtoupper($page_title ?? 'DASHBOARD') ?>
                    </h5>
                </div>

                <div class="ms-auto d-flex align-items-center">
                    <div class="me-3 text-end d-none d-sm-block">
                        <small class="text-muted d-block fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px;">SELAMAT DATANG,</small>
                        <span class="fw-extrabold text-dark" style="font-size: 0.95rem;">
                            <?= $_SESSION['nama'] ?? 'Administrator' ?>
                        </span>
                    </div>

                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama'] ?? 'User') ?>&background=FF8800&color=1A1A1A&bold=true" 
                                 alt="profile" width="40" height="40" class="rounded-circle border border-2 border-dark" style="box-shadow: 2px 2px 0px #1A1A1A;">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border border-3 border-dark mt-3 p-2" style="box-shadow: 4px 4px 0px #1A1A1A;" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item py-2 fw-bold" href="#"><i class="bi bi-person me-2"></i> Profil Saya</a></li>
                            <li><a class="dropdown-item py-2 fw-bold" href="#"><i class="bi bi-gear me-2"></i> Pengaturan</a></li>
                            <li><hr class="dropdown-divider border-top border-2 border-dark"></li>
                            <li>
                                <a href="<?= $base_url ?>logout.php" class="dropdown-item py-2 text-danger fw-bold">
                                    <i class="bi bi-box-arrow-right me-2"></i> Keluar
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content Area -->
        <div class="container-fluid p-4 flex-grow-1">
            <div class="content-animate">
