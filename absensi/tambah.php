<?php
$page_title = "Catat Absensi";
include "../koneksi.php";
include "../template/layout_top.php";

$mahasiswa = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY nama ASC");
$matakuliah = mysqli_query($koneksi, "SELECT * FROM matakuliah ORDER BY nama_mk ASC");

if (isset($_POST['simpan'])) {
    $nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $kode_mk = mysqli_real_escape_string($koneksi, $_POST['kode_mk']);
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);

    $simpan = mysqli_query($koneksi, "INSERT INTO absensi (nim, kode_mk, tanggal, status) 
                                      VALUES ('$nim', '$kode_mk', '$tanggal', '$status')");

    if ($simpan) {
        echo "<script>
                alert('ZING! Data absensi berhasil disimpan!');
                window.location='index.php';
              </script>";
    } else {
        echo "<script>alert('Gagal mencatat absensi: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<div class="row justify-content-center mt-3">
    <div class="col-md-7 col-lg-6">
        
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php" class="text-dark fw-bold text-decoration-none">DASHBOARD</a></li>
                <li class="breadcrumb-item"><a href="index.php" class="text-dark fw-bold text-decoration-none">ABSENSI MAHASISWA</a></li>
                <li class="breadcrumb-item active text-muted fw-bold">INPUT</li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-header bg-primary py-3 text-white text-center">
                <h4 class="mb-0 fw-extrabold text-white text-center"><i class="bi bi-calendar-plus-fill me-2"></i>CATAT KEHADIRAN</h4>
            </div>

            <div class="card-body p-4 p-lg-5">
                <form method="post">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-extrabold text-dark text-uppercase">Mahasiswa</label>
                        <div class="input-group">
                            <span class="input-group-text border-3 border-dark bg-warning" style="border-right: none;"><i class="bi bi-person-badge text-dark fw-bold"></i></span>
                            <select name="nim" class="form-select" style="border-left: none;" required>
                                <option value="" disabled selected>-- Pilih Mahasiswa --</option>
                                <?php while($m = mysqli_fetch_assoc($mahasiswa)): ?>
                                    <option value="<?= $m['nim'] ?>">
                                        <?= $m['nim'] ?> - <?= $m['nama'] ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-extrabold text-dark text-uppercase">Mata Kuliah</label>
                        <div class="input-group">
                            <span class="input-group-text border-3 border-dark bg-warning" style="border-right: none;"><i class="bi bi-journal-text text-dark fw-bold"></i></span>
                            <select name="kode_mk" class="form-select" style="border-left: none;" required>
                                <option value="" disabled selected>-- Pilih Mata Kuliah --</option>
                                <?php while($mk = mysqli_fetch_assoc($matakuliah)): ?>
                                    <option value="<?= $mk['kode_mk'] ?>">
                                        <?= $mk['nama_mk'] ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-extrabold text-dark text-uppercase">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label small fw-extrabold text-dark text-uppercase">Status Kehadiran</label>
                            <select name="status" class="form-select" required>
                                <option value="" disabled selected>-- Pilih Status --</option>
                                <option value="Hadir">Hadir</option>
                                <option value="Sakit">Sakit</option>
                                <option value="Izin">Izin</option>
                                <option value="Alpa">Alpa</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-grid gap-3 pt-2">
                        <button type="submit" name="simpan" class="btn btn-warning py-3 fw-bold shake-on-hover">
                            <i class="bi bi-save-fill me-2"></i>SIMPAN ABSENSI!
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