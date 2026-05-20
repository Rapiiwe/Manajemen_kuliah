<?php
$page_title = "Tambah Mata Kuliah";
include "../koneksi.php";
include "../template/layout_top.php";

if (isset($_POST['simpan'])) {
    $kode_mk = mysqli_real_escape_string($koneksi, $_POST['kode_mk']);
    $nama_mk = mysqli_real_escape_string($koneksi, $_POST['nama_mk']);
    $sks = mysqli_real_escape_string($koneksi, $_POST['sks']);

    $simpan = mysqli_query($koneksi,
        "INSERT INTO matakuliah (kode_mk, nama_mk, sks) VALUES ('$kode_mk','$nama_mk','$sks')"
    );

    if ($simpan) {
        echo "<script>
                alert('BAM! Mata kuliah baru berhasil disimpan!');
                window.location='index.php';
              </script>";
    } else {
        echo "<script>alert('Gagal menambahkan mata kuliah: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<div class="row justify-content-center mt-3">
    <div class="col-md-7 col-lg-6">
        
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php" class="text-dark fw-bold text-decoration-none">DASHBOARD</a></li>
                <li class="breadcrumb-item"><a href="index.php" class="text-dark fw-bold text-decoration-none">MATA KULIAH</a></li>
                <li class="breadcrumb-item active text-muted fw-bold">TAMBAH</li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-header bg-primary py-3 text-white text-center">
                <h4 class="mb-0 fw-extrabold text-white text-center"><i class="bi bi-journal-plus me-2"></i>TAMBAH MATA KULIAH</h4>
            </div>

            <div class="card-body p-4 p-lg-5">
                <form method="post">

                    <div class="mb-3">
                        <label class="form-label small fw-extrabold text-dark text-uppercase">Kode Mata Kuliah</label>
                        <div class="input-group">
                            <span class="input-group-text border-3 border-dark bg-warning" style="border-right: none;"><i class="bi bi-hash text-dark fw-bold"></i></span>
                            <input type="text" name="kode_mk" class="form-control" placeholder="Contoh: MK001" required style="border-left: none;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-extrabold text-dark text-uppercase">Nama Mata Kuliah</label>
                        <div class="input-group">
                            <span class="input-group-text border-3 border-dark bg-warning" style="border-right: none;"><i class="bi bi-journal-text text-dark fw-bold"></i></span>
                            <input type="text" name="nama_mk" class="form-control" placeholder="Masukkan nama mata kuliah" required style="border-left: none;">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-extrabold text-dark text-uppercase">Bobot SKS</label>
                        <div class="input-group">
                            <span class="input-group-text border-3 border-dark bg-warning" style="border-right: none;"><i class="bi bi-layers-fill text-dark fw-bold"></i></span>
                            <select name="sks" class="form-select" required style="border-left: none;">
                                <option value="" disabled selected>-- Pilih SKS --</option>
                                <?php for ($i=1; $i<=4; $i++) { ?>
                                    <option value="<?= $i ?>"><?= $i ?> SKS</option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <div class="d-grid gap-3 pt-2">
                        <button type="submit" name="simpan" class="btn btn-warning py-3 fw-bold shake-on-hover">
                            <i class="bi bi-save-fill me-2"></i>SIMPAN MATA KULIAH!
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