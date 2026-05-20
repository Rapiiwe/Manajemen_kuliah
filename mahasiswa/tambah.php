<?php
$page_title = "Tambah Mahasiswa";
include "../koneksi.php";
include "../template/layout_top.php";

if (isset($_POST['simpan'])) {
    $nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $prodi = mysqli_real_escape_string($koneksi, $_POST['prodi']);
    $semester = mysqli_real_escape_string($koneksi, $_POST['semester']);

    $simpan = mysqli_query($koneksi, 
        "INSERT INTO mahasiswa (nim, nama, prodi, semester) VALUES ('$nim','$nama','$prodi','$semester')"
    );

    if ($simpan) {
        echo "<script>
                alert('ZAP! Mahasiswa baru berhasil ditambahkan!');
                window.location='index.php'; 
            </script>";
    } else {
        echo "<script>alert('Gagal menyimpan data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<div class="row justify-content-center mt-3">
    <div class="col-md-7 col-lg-6">
        
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php" class="text-dark fw-bold text-decoration-none">DASHBOARD</a></li>
                <li class="breadcrumb-item"><a href="index.php" class="text-dark fw-bold text-decoration-none">MAHASISWA</a></li>
                <li class="breadcrumb-item active text-muted fw-bold">TAMBAH</li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-header bg-primary py-3 text-white text-center">
                <h4 class="mb-0 fw-extrabold text-white text-center"><i class="bi bi-person-plus-fill me-2"></i>TAMBAH MAHASISWA BARU</h4>
            </div>

            <div class="card-body p-4 p-lg-5">
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label small fw-extrabold text-dark text-uppercase">NOMOR INDUK MAHASISWA (NIM)</label>
                        <input type="text" name="nim" class="form-control" placeholder="Contoh: 240177" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-extrabold text-dark text-uppercase">NAMA LENGKAP</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama mahasiswa" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-extrabold text-dark text-uppercase">PROGRAM STUDI</label>
                        <input type="text" name="prodi" class="form-control" placeholder="Contoh: Sistem Informasi" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-extrabold text-dark text-uppercase">SEMESTER</label>
                        <select name="semester" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Semester --</option>
                            <?php for ($i=1; $i<=8; $i++) { ?>
                                <option value="<?= $i ?>">Semester <?= $i ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="d-grid gap-3 pt-2">
                        <button type="submit" name="simpan" class="btn btn-warning py-3 fw-bold shake-on-hover">
                            <i class="bi bi-save-fill me-2"></i>SIMPAN DATA!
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