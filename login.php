<?php
session_start();
include "koneksi.php";

if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['nama']  = $user['nama'];
        header("Location: index.php");
        exit();
    } else {
        $error = "EITS! Username atau password kamu salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Sistem | UPI YPTK</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@700;800&family=Plus+Jakarta+Sans:wght@500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            background-color: var(--comic-blue);
            background-image: radial-gradient(rgba(0,0,0,0.15) 15%, transparent 16%),
                              radial-gradient(rgba(0,0,0,0.15) 15%, transparent 16%);
            background-size: 20px 20px;
            background-position: 0 0, 10px 10px;
        }
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            max-width: 420px;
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

<div class="login-container">
    <div class="card login-card p-4 pt-5 mt-5">
        <div class="text-center position-relative">
            <div class="comic-header-logo position-absolute top-0 start-50 translate-middle">
                <i class="bi bi-mortarboard-fill fs-1 text-dark"></i>
            </div>
            <h2 class="fw-extrabold text-dark mt-4 mb-1">UPI YPTK</h2>
            <p class="text-muted small fw-bold">SISTEM INFORMASI AKADEMIK</p>
        </div>

        <div class="card-body px-2 pb-2 mt-2">
            <?php if(isset($error)): ?>
                <div class="comic-bubble bg-danger text-white border-dark">
                    <i class="bi bi-exclamation-octagon-fill me-2"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'registrasi_berhasil'): ?>
                <div class="comic-bubble bg-success text-dark border-dark">
                    <i class="bi bi-check-circle-fill me-2"></i> Mantap! Registrasi berhasil. Silakan masuk!
                </div>
            <?php endif; ?>

            <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'logout'): ?>
                <div class="comic-bubble bg-warning text-dark border-dark">
                    <i class="bi bi-info-circle-fill me-2"></i> Kamu telah keluar dari sistem. Sampai jumpa!
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label small fw-extrabold text-dark text-uppercase">Username</label>
                    <div class="input-group">
                        <span class="input-group-text border-3 border-dark bg-warning" style="border-right: none;"><i class="bi bi-person-fill text-dark fw-bold"></i></span>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required style="border-left: none;">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-extrabold text-dark text-uppercase">Password</label>
                    <div class="input-group">
                        <span class="input-group-text border-3 border-dark bg-warning" style="border-right: none;"><i class="bi bi-lock-fill text-dark fw-bold"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required style="border-left: none;">
                    </div>
                </div>

                <button type="submit" name="login" class="btn btn-warning w-100 py-3 shadow-sm mb-3 shake-on-hover">
                    <i class="bi bi-box-arrow-in-right me-2"></i> MASUK SEKARANG!
                </button>
            </form>

            <div class="text-center mt-3 border-top border-2 border-dark pt-3">
                <p class="small fw-bold text-muted mb-1">Belum punya akun?</p>
                <a href="register.php" class="btn btn-light btn-sm text-decoration-none">
                    <i class="bi bi-person-plus-fill me-1"></i> DAFTAR AKUN BARU
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>