<?php
$page_title = "Edit Nilai";
include "../koneksi.php";
include "../template/layout_top.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

$query_nilai = mysqli_query($koneksi, "SELECT * FROM nilai WHERE id_nilai = '$id'");
$data = mysqli_fetch_assoc($query_nilai);

if (!$data) {
    echo "<script>alert('Waduh! Data nilai tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$data_mhs = mysqli_query($koneksi, "SELECT nim, nama FROM mahasiswa ORDER BY nama ASC");
$data_mk = mysqli_query($koneksi, "SELECT nama_mk FROM matakuliah ORDER BY nama_mk ASC");

if (isset($_POST['update'])) {
    $nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $mata_kuliah = mysqli_real_escape_string($koneksi, $_POST['mata_kuliah']);
    $nilai_angka = mysqli_real_escape_string($koneksi, $_POST['nilai_angka']);
    $nilai_huruf = mysqli_real_escape_string($koneksi, $_POST['nilai_huruf']);

    $query_update = "UPDATE nilai SET 
                     nim = '$nim', 
                     mata_kuliah = '$mata_kuliah', 
                     nilai_angka = '$nilai_angka', 
                     nilai_huruf = '$nilai_huruf' 
                     WHERE id_nilai = '$id'";

    if (mysqli_query($koneksi, $query_update)) {
        echo "<script>
                alert('WHAM! Data Nilai berhasil diperbarui!'); 
                window.location='index.php';
              </script>";
    } else {
        echo "<script>alert('Gagal Update: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<div class="row justify-content-center mt-3">
    <div class="col-md-7 col-lg-6">
        
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php" class="text-dark fw-bold text-decoration-none">DASHBOARD</a></li>
                <li class="breadcrumb-item"><a href="index.php" class="text-dark fw-bold text-decoration-none">NILAI MAHASISWA</a></li>
                <li class="breadcrumb-item active text-muted fw-bold">EDIT</li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-header bg-warning py-3 text-dark text-center">
                <h4 class="mb-0 fw-extrabold text-dark text-center"><i class="bi bi-pencil-square me-2"></i>EDIT DATA NILAI</h4>
            </div>

            <div class="card-body p-4 p-lg-5">
                <form method="post">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-extrabold text-dark text-uppercase">Mahasiswa</label>
                        <div class="input-group">
                            <span class="input-group-text border-3 border-dark bg-warning" style="border-right: none;"><i class="bi bi-person-badge text-dark fw-bold"></i></span>
                            <select name="nim" class="form-select" style="border-left: none;" required>
                                <?php while($mhs = mysqli_fetch_assoc($data_mhs)): ?>
                                    <option value="<?= $mhs['nim']; ?>" <?= ($mhs['nim'] == $data['nim']) ? 'selected' : ''; ?>>
                                        <?= $mhs['nim']; ?> - <?= $mhs['nama']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-extrabold text-dark text-uppercase">Mata Kuliah</label>
                        <div class="input-group">
                            <span class="input-group-text border-3 border-dark bg-warning" style="border-right: none;"><i class="bi bi-journal-text text-dark fw-bold"></i></span>
                            <select name="mata_kuliah" class="form-select" style="border-left: none;" required>
                                <?php while($mk = mysqli_fetch_assoc($data_mk)): ?>
                                    <option value="<?= $mk['nama_mk']; ?>" <?= ($mk['nama_mk'] == $data['mata_kuliah']) ? 'selected' : ''; ?>>
                                        <?= $mk['nama_mk']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-extrabold text-dark text-uppercase">Nilai Angka</label>
                            <input type="number" name="nilai_angka" id="nilai_angka" class="form-control" value="<?= htmlspecialchars($data['nilai_angka']) ?>" min="0" max="100" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label small fw-extrabold text-dark text-uppercase">Nilai Huruf</label>
                            <select name="nilai_huruf" id="nilai_huruf" class="form-select" required>
                                <?php 
                                $grades = ['A', 'B', 'C', 'D', 'E'];
                                foreach($grades as $g) {
                                    $selected = ($data['nilai_huruf'] == $g) ? 'selected' : '';
                                    echo "<option value='$g' $selected>$g</option>";
                                }
                                ?>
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

<script>
document.getElementById('nilai_angka').addEventListener('input', function() {
    let score = parseFloat(this.value);
    let gradeSelect = document.getElementById('nilai_huruf');
    
    if (isNaN(score) || score < 0 || score > 100) {
        gradeSelect.value = '';
        return;
    }
    
    let grade = 'E';
    if (score >= 80) grade = 'A';
    else if (score >= 70) grade = 'B';
    else if (score >= 60) grade = 'C';
    else if (score >= 50) grade = 'D';
    
    gradeSelect.value = grade;
});
</script>

<?php include "../template/layout_bottom.php"; ?>