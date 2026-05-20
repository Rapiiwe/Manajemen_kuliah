<?php 
$page_title = "KRS Mahasiswa";
include "../koneksi.php"; 
include "../template/layout_top.php"; 
?>

<div class="row justify-content-center mt-4">
    <div class="col-md-7 col-lg-6">
        
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php" class="text-dark fw-bold text-decoration-none">DASHBOARD</a></li>
                <li class="breadcrumb-item active text-muted fw-bold">KRS MAHASISWA</li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-header bg-warning py-4 text-center">
                <div class="icon-shape bg-warning text-dark border border-3 border-dark rounded-circle p-3 mb-2 mx-auto" style="width: 65px; height: 65px; display: flex; align-items: center; justify-content: center; box-shadow: 3px 3px 0px #1A1A1A;">
                    <i class="bi bi-file-earmark-text-fill fs-3"></i>
                </div>
                <h4 class="fw-extrabold text-dark mt-2 mb-1">KARTU RENCANA STUDI</h4>
                <p class="text-muted small fw-bold mb-0 px-4">Silakan pilih mahasiswa untuk mengelola pengambilan mata kuliah semester ini.</p>
            </div>

            <div class="card-body p-4 p-lg-5">
                <form method="get" action="ambil.php">
                    <div class="mb-4">
                        <label class="form-label small fw-extrabold text-dark text-uppercase mb-2">Pilih Mahasiswa</label>
                        <div class="input-group">
                            <span class="input-group-text border-3 border-dark bg-warning" style="border-right: none;"><i class="bi bi-person-fill text-dark fw-bold"></i></span>
                            <select name="nim" class="form-select" style="border-left: none;" required>
                                <option value="" disabled selected>-- Pilih Nama atau NIM --</option>
                                <?php
                                $mhs = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY nama ASC");
                                while ($m = mysqli_fetch_assoc($mhs)) {
                                    echo "<option value='$m[nim]'>$m[nim] - $m[nama] (Smst $m[semester])</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="d-grid gap-3">
                        <button type="submit" class="btn btn-warning py-3 fw-bold shake-on-hover">
                            <i class="bi bi-arrow-right-circle-fill me-2"></i>KELOLA KRS MAHASISWA
                        </button>
                        <a href="../index.php" class="btn btn-light py-2 text-dark">
                            BATAL
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="text-center mt-4">
            <div class="badge bg-white text-dark shadow-sm px-3 py-2 border rounded-pill small fw-bold">
                <i class="bi bi-info-circle-fill me-1 text-primary"></i> Pastikan NIM mahasiswa sudah terdaftar secara resmi.
            </div>
        </div>

    </div>
</div>

<?php include "../template/layout_bottom.php"; ?>