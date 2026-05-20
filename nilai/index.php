<?php 
$page_title = "Nilai Mahasiswa";
include "../koneksi.php"; 
include "../template/layout_top.php"; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-extrabold mb-0 text-dark">Nilai Mahasiswa</h3>
        <p class="text-muted small fw-bold mb-0">Kelola dan pantau pencapaian nilai akademis mahasiswa</p>
    </div>
    <div>
        <a href="tambah.php" class="btn btn-warning shadow-sm">
            <i class="bi bi-patch-plus-fill me-2"></i>Input Nilai
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white py-3">
        <div class="row align-items-center g-3">
            <div class="col">
                <h5 class="mb-0 fw-extrabold text-dark"><i class="bi bi-journal-check me-2 text-primary"></i>Daftar Prestasi Nilai</h5>
            </div>
            <div class="col-auto">
                <div class="input-group" style="width: 280px;">
                    <span class="input-group-text border-3 border-dark bg-warning" style="border-right: none;"><i class="bi bi-search text-dark"></i></span>
                    <input type="text" id="search-input" class="form-control" placeholder="Cari nama, NIM, atau matkul..." style="border-left: none;">
                </div>
            </div>
        </div>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="nilai-table">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-center" style="width: 80px;">No</th>
                        <th class="py-3">Mahasiswa</th>
                        <th class="py-3">Mata Kuliah</th>
                        <th class="py-3 text-center" style="width: 120px;">Nilai Angka</th>
                        <th class="py-3 text-center" style="width: 120px;">Nilai Huruf</th>
                        <th class="py-3 text-center" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="nilai-table-body">
                    <?php
                    $no = 1;
                    $query = "SELECT nilai.id_nilai, nilai.nim, mahasiswa.nama, nilai.mata_kuliah, nilai.nilai_angka, nilai.nilai_huruf 
                              FROM nilai 
                              JOIN mahasiswa ON nilai.nim = mahasiswa.nim 
                              ORDER BY mahasiswa.nama ASC";
                    $data = mysqli_query($koneksi, $query);
                    if (mysqli_num_rows($data) > 0) {
                        while ($n = mysqli_fetch_assoc($data)) {
                            // Grade color mapping
                            $grade = $n['nilai_huruf'];
                            $badge_class = 'badge-success';
                            if ($grade == 'B') $badge_class = 'badge-blue';
                            else if ($grade == 'C') $badge_class = 'badge-sakit';
                            else if ($grade == 'D' || $grade == 'E') $badge_class = 'badge-alpa';
                        ?>
                        <tr data-nama="<?= htmlspecialchars($n['nama']) ?>" data-nim="<?= htmlspecialchars($n['nim']) ?>" data-matkul="<?= htmlspecialchars($n['mata_kuliah']) ?>">
                            <td class="px-4 text-center text-muted"><?= $no++ ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($n['nama']) ?>&background=9A26FF&color=fff&bold=true" 
                                        class="rounded-circle me-3 border border-2 border-dark" width="36" height="36">
                                    <div>
                                        <div class="fw-extrabold text-dark"><?= $n['nama'] ?></div>
                                        <div class="text-muted small fw-bold">NIM: <?= $n['nim'] ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?= $n['mata_kuliah'] ?></div>
                            </td>
                            <td class="text-center">
                                <span class="fw-extrabold fs-6"><?= $n['nilai_angka'] ?></span>
                            </td>
                            <td class="text-center">
                                <span class="badge <?= $badge_class ?> px-3 fs-6">
                                    <?= $grade ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="edit.php?id=<?= $n['id_nilai'] ?>" class="btn btn-warning btn-sm me-2" title="Edit">
                                        <i class="bi bi-pencil-square text-dark"></i>
                                    </a>
                                    <a href="hapus.php?id=<?= $n['id_nilai'] ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Hapus input nilai mahasiswa <?= $n['nama'] ?> untuk matkul <?= $n['mata_kuliah'] ?>?')">
                                        <i class="bi bi-trash3-fill"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php }
                    } else { ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                Ops! Belum ada data nilai mahasiswa yang diinput.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="card-footer bg-white py-3 border-0">
        <p class="text-muted small fw-bold mb-0">Total: <b id="nilai-count"><?= mysqli_num_rows($data) ?></b> entri nilai tercatat.</p>
    </div>
</div>

<script>
document.getElementById('search-input').addEventListener('keyup', function() {
    let q = this.value.toLowerCase();
    let rows = document.querySelectorAll('#nilai-table-body tr');
    let visibleCount = 0;
    
    rows.forEach(row => {
        let namaAttr = row.getAttribute('data-nama');
        let nimAttr = row.getAttribute('data-nim');
        let matkulAttr = row.getAttribute('data-matkul');
        
        if (!namaAttr || !nimAttr || !matkulAttr) return;
        
        let nama = namaAttr.toLowerCase();
        let nim = nimAttr.toLowerCase();
        let matkul = matkulAttr.toLowerCase();
        
        if (nama.includes(q) || nim.includes(q) || matkul.includes(q)) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    document.getElementById('nilai-count').innerText = visibleCount;
});
</script>

<?php include "../template/layout_bottom.php"; ?>