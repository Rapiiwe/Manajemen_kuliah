<?php
$page_title = "Ambil KRS";
include "../koneksi.php";
include "../template/layout_top.php";

$nim = mysqli_real_escape_string($koneksi, $_GET['nim']);
$mhs_query = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE nim='$nim'");
$mhs = mysqli_fetch_assoc($mhs_query);

if (!$mhs) {
    echo "<script>alert('Waduh! Mahasiswa tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// Save KRS
if (isset($_POST['simpan'])) {
    if(!empty($_POST['kode_mk'])) {
        foreach ($_POST['kode_mk'] as $mk) {
            $mk_clean = mysqli_real_escape_string($koneksi, $mk);
            // Verify if already taken
            $check = mysqli_query($koneksi, "SELECT id FROM krs WHERE nim='$nim' AND kode_mk='$mk_clean'");
            if (mysqli_num_rows($check) == 0) {
                mysqli_query($koneksi, "INSERT INTO krs (nim, kode_mk, semester) 
                VALUES ('$nim', '$mk_clean', '$mhs[semester]')");
            }
        }
        echo "<script>alert('WHACK! KRS berhasil disimpan!'); window.location='ambil.php?nim=$nim';</script>";
        exit;
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-extrabold mb-0 text-dark">Kelola KRS Mahasiswa</h3>
        <p class="text-muted small fw-bold mb-0">Isi dan review pengambilan mata kuliah semester mahasiswa</p>
    </div>
    <div>
        <a href="index.php" class="btn btn-light shadow-sm">
            <i class="bi bi-arrow-left-circle me-2"></i>Kembali
        </a>
    </div>
</div>

<!-- Mahasiswa Details Card -->
<div class="card mb-4 bg-white">
    <div class="card-body p-4">
        <div class="row align-items-center">
            <div class="col-md-auto mb-3 mb-md-0 text-center">
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($mhs['nama']) ?>&background=FFE600&color=1A1A1A&bold=true" 
                     class="rounded-circle border border-3 border-dark img-fluid shadow-comic-sm" style="width: 80px; height: 80px;">
            </div>
            <div class="col-md">
                <h4 class="fw-extrabold text-dark mb-1"><?= $mhs['nama'] ?></h4>
                <div class="d-flex flex-wrap gap-2 mt-2">
                    <span class="badge badge-blue">NIM: <?= $mhs['nim'] ?></span>
                    <span class="badge badge-sakit">Prodi: <?= $mhs['prodi'] ?></span>
                    <span class="badge badge-hadir">Semester: <?= $mhs['semester'] ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Left Column: Add course form -->
    <div class="col-lg-5 mb-4">
        <div class="card h-100">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-extrabold text-dark"><i class="bi bi-journal-plus me-2 text-primary"></i>Pilih Mata Kuliah</h5>
            </div>
            <div class="card-body p-4">
                <?php
                // Select only courses that this student hasn't taken yet
                $matakuliah = mysqli_query($koneksi, "
                    SELECT * FROM matakuliah 
                    WHERE kode_mk NOT IN (SELECT kode_mk FROM krs WHERE nim='$nim') 
                    ORDER BY nama_mk ASC
                ");
                
                if (mysqli_num_rows($matakuliah) > 0) {
                ?>
                    <form method="post">
                        <p class="text-muted small fw-bold mb-3">Pilih mata kuliah di bawah untuk ditambahkan ke KRS mahasiswa:</p>
                        <div class="list-group border border-3 border-dark rounded-3 overflow-hidden shadow-comic-sm mb-4" style="max-height: 320px; overflow-y: auto;">
                            <?php while ($mk = mysqli_fetch_assoc($matakuliah)) { ?>
                                <label class="list-group-item d-flex align-items-center justify-content-between p-3 border-bottom border-2 border-dark" style="background-color: #fff; cursor: pointer;">
                                    <div class="d-flex align-items-center">
                                        <input type="checkbox" name="kode_mk[]" value="<?= $mk['kode_mk'] ?>" class="custom-checkbox me-3">
                                        <div>
                                            <span class="fw-extrabold text-dark"><?= $mk['nama_mk'] ?></span><br>
                                            <small class="text-muted fw-bold">Kode: <?= $mk['kode_mk'] ?></small>
                                        </div>
                                    </div>
                                    <span class="badge badge-hadir"><?= $mk['sks'] ?> SKS</span>
                                </label>
                            <?php } ?>
                        </div>
                        <button type="submit" name="simpan" class="btn btn-warning w-100 py-3 fw-bold shake-on-hover">
                            <i class="bi bi-save2-fill me-2"></i>TAMBAHKAN KE KRS!
                        </button>
                    </form>
                <?php } else { ?>
                    <div class="text-center py-5">
                        <div class="icon-box bg-success text-dark border border-3 border-dark rounded-circle p-3 mb-3 mx-auto" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; box-shadow: 2px 2px 0px #1A1A1A;">
                            <i class="bi bi-emoji-smile-fill fs-3"></i>
                        </div>
                        <h6 class="fw-extrabold text-dark">SEMUA MATKUL DIAMBIL!</h6>
                        <p class="text-muted small fw-bold mb-0">Mahasiswa ini sudah mengambil semua mata kuliah yang tersedia.</p>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- Right Column: Registered courses -->
    <div class="col-lg-7 mb-4">
        <div class="card h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-extrabold text-dark"><i class="bi bi-file-earmark-text-fill me-2 text-warning"></i>KRS Terdaftar</h5>
                <span class="badge badge-sakit" id="total-sks">0 SKS Terdaftar</span>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="px-3 py-3" style="width: 100px;">Kode MK</th>
                                <th class="py-3">Mata Kuliah</th>
                                <th class="py-3 text-center" style="width: 80px;">SKS</th>
                                <th class="py-3 text-center" style="width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $krs_list = mysqli_query($koneksi, "
                                SELECT krs.id, krs.kode_mk, matakuliah.nama_mk, matakuliah.sks 
                                FROM krs 
                                JOIN matakuliah ON krs.kode_mk = matakuliah.kode_mk 
                                WHERE krs.nim = '$nim'
                            ");
                            
                            $total_sks = 0;
                            if (mysqli_num_rows($krs_list) > 0) {
                                while ($k = mysqli_fetch_assoc($krs_list)) {
                                    $total_sks += $k['sks'];
                                ?>
                                <tr>
                                    <td class="px-3 fw-extrabold text-primary"><?= $k['kode_mk'] ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= $k['nama_mk'] ?></div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark fw-bold"><?= $k['sks'] ?></span>
                                    </td>
                                    <td class="text-center">
                                        <a href="hapus.php?id=<?= $k['id'] ?>&nim=<?= $nim ?>" 
                                           class="btn btn-danger btn-sm" 
                                           onclick="return confirm('Hapus <?= $k['nama_mk'] ?> dari KRS?')">
                                            <i class="bi bi-trash-fill"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">Belum ada mata kuliah yang diambil untuk KRS.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Live update total SKS count badge
    document.getElementById('total-sks').innerText = '<?= $total_sks ?> SKS TERDAFTAR';
</script>

<?php include "../template/layout_bottom.php"; ?>