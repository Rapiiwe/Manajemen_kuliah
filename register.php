<?php
include "koneksi.php";

if (isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users (nama, username, password) VALUES ('$nama', '$username', '$password')";
    $simpan = mysqli_query($koneksi, $query);

    if ($simpan) {
        header("Location: login.php?pesan=registrasi_berhasil");
        exit();
    } else {
        $error = "WADUH! Gagal mendaftar: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | UPI YPTK</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@700;800&family=Plus+Jakarta+Sans:wght@500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            background-color: var(--comic-green);
            background-image: radial-gradient(rgba(0,0,0,0.15) 15%, transparent 16%),
                              radial-gradient(rgba(0,0,0,0.15) 15%, transparent 16%);
            background-size: 20px 20px;
            background-position: 0 0, 10px 10px;
        }
        .register-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .register-card {
            max-width: 440px;
            width: 100%;
            background-color: #fff;
            animation: bounceIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .comic-header-logo {
            width: 80px;
            height: 80px;
            border: 4px solid var(--comic-dark);
            box-shadow: 4px 4px 0px var(--comic-dark);
            background-color: var(--comic-yellow);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-top: -50px;
            transform: rotate(-5deg);
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="card register-card p-4 pt-5 mt-5">
        <div class="text-center position-relative">
            <div class="comic-header-logo position-absolute top-0 start-50 translate-middle">
                <i class="bi bi-person-plus-fill fs-1 text-dark"></i>
            </div>
            <h2 class="fw-extrabold text-dark mt-4 mb-1">DAFTAR AKUN</h2>
            <p class="text-muted small fw-bold">SISTEM INFORMASI AKADEMIK</p>
        </div>

        <div class="card-body px-2 pb-2 mt-2">
            <?php if(isset($error)): ?>
                <div class="comic-bubble bg-danger text-white border-dark">
                    <i class="bi bi-exclamation-octagon-fill me-2"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label small fw-extrabold text-dark text-uppercase">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text border-3 border-dark bg-warning" style="border-right: none;"><i class="bi bi-card-text text-dark fw-bold"></i></span>
                        <input type="text" name="nama" class="form-control" placeholder="Nama sesuai KTP" required style="border-left: none;">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-extrabold text-dark text-uppercase">Username</label>
                    <div class="input-group">
                        <span class="input-group-text border-3 border-dark bg-warning" style="border-right: none;"><i class="bi bi-person-fill text-dark fw-bold"></i></span>
                        <input type="text" name="username" class="form-control" placeholder="Buat username unik" required style="border-left: none;">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-extrabold text-dark text-uppercase">Password</label>
                    <div class="input-group">
                        <span class="input-group-text border-3 border-dark bg-warning" style="border-right: none;"><i class="bi bi-shield-lock-fill text-dark fw-bold"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required style="border-left: none;">
                    </div>
                </div>

                <button type="submit" name="register" class="btn btn-warning w-100 py-3 shadow-sm mb-3 shake-on-hover">
                    <i class="bi bi-check-circle me-2"></i> DAFTAR SEKARANG!
                </button>
            </form>

            <div class="text-center mt-3 border-top border-2 border-dark pt-3">
                <p class="small fw-bold text-muted mb-1">Sudah punya akun?</p>
                <a href="login.php" class="btn btn-light btn-sm text-decoration-none">
                    <i class="bi bi-box-arrow-in-right me-1"></i> LOGIN DI SINI
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>