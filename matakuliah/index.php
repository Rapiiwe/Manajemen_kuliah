<?php 
$page_title = "Data Mata Kuliah";
include "../koneksi.php"; 
include "../template/layout_top.php"; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-extrabold mb-0 text-dark">Data Mata Kuliah</h3>
        <p class="text-muted small fw-bold mb-0">Kelola kurikulum dan bobot SKS program studi</p>
    </div>
    <div>
        <a href="tambah.php" class="btn btn-warning shadow-sm">
            <i class="bi bi-journal-plus me-2"></i>Tambah Mata Kuliah
        </a>
    </div>
</div>

<?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'hapus_sukses'): ?>
    <div class="comic-bubble bg-success text-dark border-dark">
        <i class="bi bi-check-circle-fill me-2"></i> KABOOM! Mata kuliah berhasil didelete!
    </div>
<?php elseif (isset($_GET['pesan']) && $_GET['pesan'] == 'hapus_gagal'): ?>
    <div class="comic-bubble bg-danger text-white border-dark">
        <i class="bi bi-exclamation-octagon-fill me-2"></i> WADUH! Gagal menghapus mata kuliah karena masih terikat di data KRS mahasiswa.
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header bg-white py-3">
        <div class="row align-items-center g-3">
            <div class="col">
                <h5 class="mb-0 fw-extrabold text-dark"><i class="bi bi-book-half me-2 text-primary"></i>Daftar Kurikulum</h5>
            </div>
            <div class="col-auto">
                <div class="input-group" style="width: 280px;">
                    <span class="input-group-text border-3 border-dark bg-warning" style="border-right: none;"><i class="bi bi-search text-dark"></i></span>
                    <input type="text" id="search-input" class="form-control" placeholder="Cari nama atau kode MK..." style="border-left: none;">
                </div>
            </div>
        </div>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="mk-table">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-center" style="width: 80px;">No</th>
                        <th class="py-3" style="width: 180px;">Kode MK</th>
                        <th class="py-3">Nama Mata Kuliah</th>
                        <th class="py-3 text-center" style="width: 150px;">SKS</th>
                        <th class="py-3 text-center" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="mk-table-body">
                    <?php
                    $no = 1;
                    $data = mysqli_query($koneksi, "SELECT * FROM matakuliah ORDER BY kode_mk ASC");
                    if (mysqli_num_rows($data) > 0) {
                        while ($m = mysqli_fetch_assoc($data)) {
                            // Comic color mapping for SKS badges
                            $sks_class = ($m['sks'] >= 4) ? 'badge-alpa' : (($m['sks'] >= 3) ? 'badge-blue' : 'badge-hadir');
                        ?>
                        <tr data-kode="<?= htmlspecialchars($m['kode_mk']) ?>" data-nama="<?= htmlspecialchars($m['nama_mk']) ?>">
                            <td class="px-4 text-center text-muted"><?= $no++ ?></td>
                            <td><span class="fw-extrabold text-primary"><?= $m['kode_mk'] ?></span></td>
                            <td>
                                <div class="fw-extrabold text-dark"><?= $m['nama_mk'] ?></div>
                                <div class="text-muted small fw-bold">Mata Kuliah Program Studi</div>
                            </td>
                            <td class="text-center">
                                <span class="badge <?= $sks_class ?> px-3">
                                    <?= $m['sks'] ?> SKS
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="edit.php?kode_mk=<?= $m['kode_mk'] ?>" class="btn btn-warning btn-sm me-2" title="Edit">
                                        <i class="bi bi-pencil-square text-dark"></i>
                                    </a>
                                    <a href="hapus.php?kode_mk=<?= $m['kode_mk'] ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Hapus Mata Kuliah <?= $m['nama_mk'] ?>? Mahasiswa yang mengambil matkul ini akan kehilangan datanya di KRS.')">
                                        <i class="bi bi-trash3-fill"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php }
                    } else { ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                Ops! Data mata kuliah masih kosong.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="card-footer bg-white py-3 border-0">
        <p class="text-muted small fw-bold mb-0">Total: <b id="mk-count"><?= mysqli_num_rows($data) ?></b> Mata Kuliah tersedia.</p>
    </div>
</div>

<script>
document.getElementById('search-input').addEventListener('keyup', function() {
    let q = this.value.toLowerCase();
    let rows = document.querySelectorAll('#mk-table-body tr');
    let visibleCount = 0;
    
    rows.forEach(row => {
        let kodeAttr = row.getAttribute('data-kode');
        let namaAttr = row.getAttribute('data-nama');
        
        if (!kodeAttr || !namaAttr) return;
        
        let kode = kodeAttr.toLowerCase();
        let nama = namaAttr.toLowerCase();
        
        if (kode.includes(q) || nama.includes(q)) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    document.getElementById('mk-count').innerText = visibleCount;
});
</script>

<?php include "../template/layout_bottom.php"; ?>