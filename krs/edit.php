<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="krs/index.php" class="text-decoration-none">KRS</a></li>
                    <li class="breadcrumb-item active">Edit Data</li>
                </ol>
            </nav>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-warning bg-opacity-10 border-0 py-3 text-center">
                    <h5 class="mb-0 fw-bold text-warning-emphasis">
                        <i class="bi bi-pencil-square me-2"></i>Edit Kartu Rencana Studi
                    </h5>
                </div>

                <div class="card-body p-4">
                    <form method="post">
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted text-uppercase">Mahasiswa</label>
                            <div class="p-3 bg-light rounded-3 border-start border-4 border-warning">
                                <p class="mb-0 fw-bold"><?= $row['nama'] ?></p>
                                <p class="mb-0 small text-muted">NIM: <?= $row['nim'] ?></p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted text-uppercase">Pilih Mata Kuliah</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="bi bi-book text-muted"></i>
                                </span>
                                <select name="kode_mk" class="form-select border-start-0 ps-0" required>
                                    <option value="" disabled>-- Pilih Mata Kuliah --</option>
                                    <?php
                                    $mk = mysqli_query($koneksi,"SELECT * FROM matakuliah");
                                    while ($m = mysqli_fetch_assoc($mk)) {
                                        $selected = ($m['kode_mk'] == $row['kode_mk']) ? "selected" : "";
                                        echo "<option value='{$m['kode_mk']}' $selected>
                                                {$m['nama_mk']} ({$m['sks']} SKS)
                                            </option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-between pt-3">
                            <a href="index.php" class="btn btn-light px-4 rounded-3 border">
                                <i class="bi bi-arrow-left me-2"></i>Batal
                            </a>
                            <button type="submit" name="update" class="btn btn-warning px-4 rounded-3 fw-bold text-dark shadow-sm">
                                <i class="bi bi-check2-circle me-2"></i>Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <p class="text-center text-muted small mt-4">Pastikan data yang Anda ubah sudah sesuai dengan jadwal akademik.</p>
        </div>
    </div>
</div>