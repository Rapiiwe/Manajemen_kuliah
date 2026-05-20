<?php 
$page_title = "Absensi Mahasiswa";
include "../koneksi.php"; 
include "../template/layout_top.php"; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-extrabold mb-0 text-dark">Absensi Mahasiswa</h3>
        <p class="text-muted small fw-bold mb-0">Catat dan pantau kehadiran harian mahasiswa perkuliahan</p>
    </div>
    <div>
        <a href="tambah.php" class="btn btn-warning shadow-sm">
            <i class="bi bi-calendar-plus-fill me-2"></i>Catat Kehadiran
        </a>
    </div>
</div>

<?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'hapus_sukses'): ?>
    <div class="comic-bubble bg-success text-dark border-dark">
        <i class="bi bi-check-circle-fill me-2"></i> KABOOM! Catatan absensi berhasil dihapus!
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header bg-white py-3">
        <div class="row align-items-center g-3">
            <div class="col">
                <h5 class="mb-0 fw-extrabold text-dark"><i class="bi bi-calendar-check-fill me-2 text-primary"></i>Log Kehadiran</h5>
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
            <table class="table table-hover align-middle mb-0" id="absensi-table">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-center" style="width: 80px;">No</th>
                        <th class="py-3">Mahasiswa</th>
                        <th class="py-3">Mata Kuliah</th>
                        <th class="py-3 text-center" style="width: 150px;">Tanggal</th>
                        <th class="py-3 text-center" style="width: 120px;">Status</th>
                        <th class="py-3 text-center" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="absensi-table-body">
                    <?php
                    $no = 1;
                    $query = "SELECT absensi.id_absensi, absensi.nim, mahasiswa.nama, matakuliah.nama_mk, absensi.tanggal, absensi.status 
                              FROM absensi 
                              JOIN mahasiswa ON absensi.nim = mahasiswa.nim 
                              JOIN matakuliah ON absensi.kode_mk = matakuliah.kode_mk 
                              ORDER BY absensi.tanggal DESC, mahasiswa.nama ASC";
                    $data = mysqli_query($koneksi, $query);
                    if (mysqli_num_rows($data) > 0) {
                        while ($a = mysqli_fetch_assoc($data)) {
                            // Attendance status color mapping
                            $status = $a['status'];
                            $badge_class = 'badge-hadir';
                            if ($status == 'Sakit') $badge_class = 'badge-sakit';
                            else if ($status == 'Izin') $badge_class = 'badge-izin';
                            else if ($status == 'Alpa') $badge_class = 'badge-alpa';
                        ?>
                        <tr data-nama="<?= htmlspecialchars($a['nama']) ?>" data-nim="<?= htmlspecialchars($a['nim']) ?>" data-matkul="<?= htmlspecialchars($a['nama_mk']) ?>">
                            <td class="px-4 text-center text-muted"><?= $no++ ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($a['nama']) ?>&background=00CC66&color=1A1A1A&bold=true" 
                                        class="rounded-circle me-3 border border-2 border-dark" width="36" height="36">
                                    <div>
                                        <div class="fw-extrabold text-dark"><?= $a['nama'] ?></div>
                                        <div class="text-muted small fw-bold">NIM: <?= $a['nim'] ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?= $a['nama_mk'] ?></div>
                            </td>
                            <td class="text-center">
                                <span class="fw-bold"><?= date('d-m-Y', strtotime($a['tanggal'])) ?></span>
                            </td>
                            <td class="text-center">
                                <span class="badge <?= $badge_class ?> px-3">
                                    <?= $status ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="edit.php?id=<?= $a['id_absensi'] ?>" class="btn btn-warning btn-sm me-2" title="Edit">
                                        <i class="bi bi-pencil-square text-dark"></i>
                                    </a>
                                    <a href="hapus.php?id=<?= $a['id_absensi'] ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Hapus log kehadiran <?= $a['nama'] ?> untuk matkul <?= $a['nama_mk'] ?>?')">
                                        <i class="bi bi-trash3-fill"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php }
                    } else { ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                Ops! Belum ada data absensi yang dicatat.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="card-footer bg-white py-3 border-0">
        <p class="text-muted small fw-bold mb-0">Total: <b id="absensi-count"><?= mysqli_num_rows($data) ?></b> record absensi tersimpan.</p>
    </div>
</div>

<script>
document.getElementById('search-input').addEventListener('keyup', function() {
    let q = this.value.toLowerCase();
    let rows = document.querySelectorAll('#absensi-table-body tr');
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
    
    document.getElementById('absensi-count').innerText = visibleCount;
});
</script>

<?php include "../template/layout_bottom.php"; ?>