<?php
$page_title = "Edit Absensi";
include "../koneksi.php";
include "../template/layout_top.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

$query_data = mysqli_query($koneksi, "SELECT * FROM absensi WHERE id_absensi='$id'");
$data = mysqli_fetch_assoc($query_data);

if (!$data) {
    echo "<script>alert('Waduh! Data absensi tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$mahasiswa = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY nama ASC");
$matakuliah = mysqli_query($koneksi, "SELECT * FROM matakuliah ORDER BY nama_mk ASC");

if (isset($_POST['update'])) {
    $nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $kode_mk = mysqli_real_escape_string($koneksi, $_POST['kode_mk']);
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);

    $update = mysqli_query($koneksi, "UPDATE absensi SET 
                nim='$nim', kode_mk='$kode_mk', tanggal='$tanggal', status='$status' 
                WHERE id_absensi='$id'");

    if ($update) {
        echo "<script>
                alert('ZAP! Catatan absensi berhasil diperbarui!'); 
                window.location='index.php';
              </script>";
    } else {
        echo "<script>alert('Gagal memperbarui absensi: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<div class="row justify-content-center mt-3">
    <div class="col-md-7 col-lg-6">
        
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php" class="text-dark fw-bold text-decoration-none">DASHBOARD</a></li>
                <li class="breadcrumb-item"><a href="index.php" class="text-dark fw-bold text-decoration-none">ABSENSI MAHASISWA</a></li>
                <li class="breadcrumb-item active text-muted fw-bold">EDIT</li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-header bg-warning py-3 text-dark text-center">
                <h4 class="mb-0 fw-extrabold text-dark text-center"><i class="bi bi-pencil-square me-2"></i>EDIT ABSENSI MAHASISWA</h4>
            </div>

            <div class="card-body p-4 p-lg-5">
                <form method="post">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-extrabold text-dark text-uppercase">Mahasiswa</label>
                        <div class="input-group">
                            <span class="input-group-text border-3 border-dark bg-warning" style="border-right: none;"><i class="bi bi-person-badge text-dark fw-bold"></i></span>
                            <select name="nim" class="form-select" style="border-left: none;" required>
                                <?php while($m = mysqli_fetch_assoc($mahasiswa)): ?>
                                    <option value="<?= $m['nim'] ?>" <?= ($m['nim'] == $data['nim']) ? 'selected' : '' ?>>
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
                                <?php while($mk = mysqli_fetch_assoc($matakuliah)): ?>
                                    <option value="<?= $mk['kode_mk'] ?>" <?= ($mk['kode_mk'] == $data['kode_mk']) ? 'selected' : '' ?>>
                                        <?= $mk['nama_mk'] ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-extrabold text-dark text-uppercase">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= htmlspecialchars($data['tanggal']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label small fw-extrabold text-dark text-uppercase">Status Kehadiran</label>
                            <select name="status" class="form-select" required>
                                <?php $statuses = ['Hadir', 'Sakit', 'Izin', 'Alpa'];
                                foreach($statuses as $s): ?>
                                    <option value="<?= $s ?>" <?= ($s == $data['status']) ? 'selected' : '' ?>><?= $s ?></option>
                                <?php endforeach; ?>
                            </select>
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