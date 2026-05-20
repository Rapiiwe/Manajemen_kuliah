<?php
$page_title = "Edit Mahasiswa";
include "../koneksi.php";
include "../template/layout_top.php";

if (!isset($_GET['nim'])) {
    header("Location: index.php");
    exit;
}

$nim = mysqli_real_escape_string($koneksi, $_GET['nim']);
$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE nim='$nim'");
$m = mysqli_fetch_assoc($data);

if (!$m) {
    echo "<script>alert('Waduh! Data mahasiswa tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $prodi = mysqli_real_escape_string($koneksi, $_POST['prodi']);
    $semester = mysqli_real_escape_string($koneksi, $_POST['semester']);

    $update = mysqli_query($koneksi, "UPDATE mahasiswa SET
        nama='$nama',
        prodi='$prodi',
        semester='$semester'
        WHERE nim='$nim'
    ");

    if ($update) {
        echo "<script>
                alert('WHOOSH! Data mahasiswa berhasil diperbarui!');
                window.location='index.php'; 
            </script>";
    } else {
        echo "<script>alert('Gagal update data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<div class="row justify-content-center mt-3">
    <div class="col-md-7 col-lg-6">
        
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php" class="text-dark fw-bold text-decoration-none">DASHBOARD</a></li>
                <li class="breadcrumb-item"><a href="index.php" class="text-dark fw-bold text-decoration-none">MAHASISWA</a></li>
                <li class="breadcrumb-item active text-muted fw-bold">EDIT</li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-header bg-warning py-3 text-dark text-center">
                <h4 class="mb-0 fw-extrabold text-dark text-center"><i class="bi bi-pencil-square me-2"></i>EDIT DATA MAHASISWA</h4>
            </div>

            <div class="card-body p-4 p-lg-5">
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label small fw-extrabold text-dark text-uppercase">NOMOR INDUK MAHASISWA (NIM)</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($m['nim']) ?>" readonly style="background-color: #eee !important; cursor: not-allowed;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-extrabold text-dark text-uppercase">NAMA LENGKAP</label>
                        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($m['nama']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-extrabold text-dark text-uppercase">PROGRAM STUDI</label>
                        <input type="text" name="prodi" class="form-control" value="<?= htmlspecialchars($m['prodi']) ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-extrabold text-dark text-uppercase">SEMESTER</label>
                        <select name="semester" class="form-select" required>
                            <?php for ($i=1; $i<=8; $i++) { ?>
                                <option value="<?= $i ?>" <?= ($m['semester'] == $i) ? 'selected' : '' ?>>Semester <?= $i ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="d-grid gap-3 pt-2">
                        <button type="submit" name="update" class="btn btn-warning py-3 fw-bold shake-on-hover">
                            <i class="bi bi-check-circle-fill me-2"></i>UPDATE DATA!
                        </button>
                        <a href="index.php" class="btn btn-light py-2 text-dark">
                            BATAL
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "../template/layout_bottom.php"; ?>
