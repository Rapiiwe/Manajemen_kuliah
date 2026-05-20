<?php
$page_title = "Input Nilai";
include "../koneksi.php";
include "../template/layout_top.php";

$data_mhs = mysqli_query($koneksi, "SELECT nim, nama FROM mahasiswa ORDER BY nama ASC");
$data_mk = mysqli_query($koneksi, "SELECT nama_mk FROM matakuliah ORDER BY nama_mk ASC");

if (isset($_POST['simpan'])) {
    $nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $mata_kuliah = mysqli_real_escape_string($koneksi, $_POST['mata_kuliah']);
    $nilai_angka = mysqli_real_escape_string($koneksi, $_POST['nilai_angka']);
    $nilai_huruf = mysqli_real_escape_string($koneksi, $_POST['nilai_huruf']);

    $query = "INSERT INTO nilai (nim, mata_kuliah, nilai_angka, nilai_huruf) 
              VALUES ('$nim', '$mata_kuliah', '$nilai_angka', '$nilai_huruf')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('BOOM! Nilai mahasiswa berhasil diinput!');
                window.location='index.php';
              </script>";
    } else {
        echo "<script>alert('Gagal menyimpan: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<div class="row justify-content-center mt-3">
    <div class="col-md-7 col-lg-6">
        
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php" class="text-dark fw-bold text-decoration-none">DASHBOARD</a></li>
                <li class="breadcrumb-item"><a href="index.php" class="text-dark fw-bold text-decoration-none">NILAI MAHASISWA</a></li>
                <li class="breadcrumb-item active text-muted fw-bold">INPUT</li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-header bg-primary py-3 text-white text-center">
                <h4 class="mb-0 fw-extrabold text-white text-center"><i class="bi bi-patch-plus-fill me-2"></i>INPUT NILAI BARU</h4>
            </div>

            <div class="card-body p-4 p-lg-5">
                <form method="post">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-extrabold text-dark text-uppercase">Mahasiswa</label>
                        <div class="input-group">
                            <span class="input-group-text border-3 border-dark bg-warning" style="border-right: none;"><i class="bi bi-person-badge text-dark fw-bold"></i></span>
                            <select name="nim" class="form-select" style="border-left: none;" required>
                                <option value="" disabled selected>-- Pilih Mahasiswa --</option>
                                <?php while($mhs = mysqli_fetch_assoc($data_mhs)): ?>
                                    <option value="<?= $mhs['nim']; ?>">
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
                                <option value="" disabled selected>-- Pilih Mata Kuliah --</option>
                                <?php while($mk = mysqli_fetch_assoc($data_mk)): ?>
                                    <option value="<?= $mk['nama_mk']; ?>">
                                        <?= $mk['nama_mk']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-extrabold text-dark text-uppercase">Nilai Angka</label>
                            <input type="number" name="nilai_angka" id="nilai_angka" class="form-control" placeholder="0 - 100" min="0" max="100" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label small fw-extrabold text-dark text-uppercase">Nilai Huruf</label>
                            <select name="nilai_huruf" id="nilai_huruf" class="form-select" required>
                                <option value="" disabled selected>-- Grade --</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                                <option value="E">E</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-grid gap-3 pt-2">
                        <button type="submit" name="simpan" class="btn btn-warning py-3 fw-bold shake-on-hover">
                            <i class="bi bi-save-fill me-2"></i>SIMPAN NILAI!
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
// Auto grade calculator based on score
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