<?php
$page_title = "Edit Mata Kuliah";
include "../koneksi.php";
include "../template/layout_top.php";

if (!isset($_GET['kode_mk'])) {
    header("Location: index.php");
    exit;
}

$kode_mk = mysqli_real_escape_string($koneksi, $_GET['kode_mk']);
$query = mysqli_query($koneksi, "SELECT * FROM matakuliah WHERE kode_mk='$kode_mk'");
$mk = mysqli_fetch_assoc($query);

if (!$mk) {
    echo "<script>alert('Waduh! Data mata kuliah tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

if (isset($_POST['update'])) {
    $nama_mk = mysqli_real_escape_string($koneksi, $_POST['nama_mk']);
    $sks = mysqli_real_escape_string($koneksi, $_POST['sks']);

    $update = mysqli_query($koneksi, "UPDATE matakuliah SET 
        nama_mk='$nama_mk', 
        sks='$sks' 
        WHERE kode_mk='$kode_mk'
    ");

    if ($update) {
        echo "<script>
                alert('POW! Mata kuliah berhasil diupdate!');
                window.location='index.php';
              </script>";
    } else {
        echo "<script>alert('Gagal update data!');</script>";
    }
}
?>

<div class="row justify-content-center mt-3">
    <div class="col-md-7 col-lg-6">
        
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php" class="text-dark fw-bold text-decoration-none">DASHBOARD</a></li>
                <li class="breadcrumb-item"><a href="index.php" class="text-dark fw-bold text-decoration-none">MATA KULIAH</a></li>
                <li class="breadcrumb-item active text-muted fw-bold">EDIT</li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-header bg-warning py-3 text-dark text-center">
                <h4 class="mb-0 fw-extrabold text-dark text-center"><i class="bi bi-pencil-square me-2"></i>EDIT MATA KULIAH</h4>
            </div>

            <div class="card-body p-4 p-lg-5">
                <form method="post">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-extrabold text-dark text-uppercase">KODE MATA KULIAH</label>
                        <div class="input-group">
                            <span class="input-group-text border-3 border-dark bg-warning" style="border-right: none;">
                                <i class="bi bi-key-fill text-dark fw-bold"></i>
                            </span>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($mk['kode_mk']) ?>" readonly style="background-color: #eee !important; cursor: not-allowed; border-left: none;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-extrabold text-dark text-uppercase">NAMA MATA KULIAH</label>
                        <div class="input-group">
                            <span class="input-group-text border-3 border-dark bg-warning" style="border-right: none;">
                                <i class="bi bi-journal-text text-dark fw-bold"></i>
                            </span>
                            <input type="text" name="nama_mk" class="form-control" value="<?= htmlspecialchars($mk['nama_mk']) ?>" required style="border-left: none;">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-extrabold text-dark text-uppercase">JUMLAH SKS</label>
                        <div class="input-group">
                            <span class="input-group-text border-3 border-dark bg-warning" style="border-right: none;">
                                <i class="bi bi-hash text-dark fw-bold"></i>
                            </span>
                            <input type="number" name="sks" class="form-control" value="<?= htmlspecialchars($mk['sks']) ?>" min="1" max="6" required style="border-left: none;">
                        </div>
                    </div>

                    <div class="d-grid gap-3 pt-2">
                        <button type="submit" name="update" class="btn btn-warning py-3 fw-bold shake-on-hover">
                            <i class="bi bi-check-circle-fill me-2"></i>SIMPAN PERUBAHAN!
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