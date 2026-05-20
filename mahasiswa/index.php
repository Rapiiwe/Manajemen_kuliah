<?php 
$page_title = "Data Mahasiswa";
include "../koneksi.php"; 
include "../template/layout_top.php"; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-extrabold mb-0 text-dark">Data Mahasiswa</h3>
        <p class="text-muted small fw-bold mb-0">Kelola informasi data mahasiswa aktif UPI YPTK</p>
    </div>
    <div>
        <a href="tambah.php" class="btn btn-warning shadow-sm">
            <i class="bi bi-person-plus-fill me-2"></i>Tambah Mahasiswa
        </a>
    </div>
</div>

<?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'hapus_sukses'): ?>
    <div class="comic-bubble bg-success text-dark border-dark">
        <i class="bi bi-check-circle-fill me-2"></i> KABOOM! Data mahasiswa berhasil didelete!
    </div>
<?php elseif (isset($_GET['pesan']) && $_GET['pesan'] == 'hapus_gagal'): ?>
    <div class="comic-bubble bg-danger text-white border-dark">
        <i class="bi bi-exclamation-octagon-fill me-2"></i> WADUH! Gagal menghapus mahasiswa karena data masih terikat dengan KRS.
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header bg-white py-3">
        <div class="row align-items-center g-3">
            <div class="col">
                <h5 class="mb-0 fw-extrabold text-dark"><i class="bi bi-people-fill me-2 text-primary"></i>Daftar Mahasiswa</h5>
            </div>
            <div class="col-auto">
                <div class="input-group" style="width: 280px;">
                    <span class="input-group-text border-3 border-dark bg-warning" style="border-right: none;"><i class="bi bi-search text-dark"></i></span>
                    <input type="text" id="search-input" class="form-control" placeholder="Cari nama, NIM, atau Prodi..." style="border-left: none;">
                </div>
            </div>
        </div>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="mhs-table">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-center" style="width: 80px;">No</th>
                        <th class="py-3">Identitas Mahasiswa</th>
                        <th class="py-3">Program Studi</th>
                        <th class="py-3 text-center" style="width: 150px;">Semester</th>
                        <th class="py-3 text-center" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="mhs-table-body">
                    <?php
                    $no = 1;
                    $data = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY nama ASC");
                    if (mysqli_num_rows($data) > 0) {
                        while ($m = mysqli_fetch_assoc($data)) {
                        ?>
                        <tr data-nama="<?= htmlspecialchars($m['nama']) ?>" data-nim="<?= htmlspecialchars($m['nim']) ?>" data-prodi="<?= htmlspecialchars($m['prodi']) ?>">
                            <td class="px-4 text-center text-muted"><?= $no++ ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($m['nama']) ?>&background=0066FF&color=fff&bold=true" 
                                        class="rounded-circle me-3 border border-2 border-dark" width="38" height="38">
                                    <div>
                                        <div class="fw-extrabold text-dark"><?= $m['nama'] ?></div>
                                        <div class="text-muted small fw-bold">NIM: <?= $m['nim'] ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark"><?= $m['prodi'] ?></span>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-success px-3">SMST <?= $m['semester'] ?></span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="edit.php?nim=<?= $m['nim'] ?>" class="btn btn-warning btn-sm me-2" title="Edit">
                                        <i class="bi bi-pencil-square text-dark"></i>
                                    </a>
                                    <a href="hapus.php?nim=<?= $m['nim'] ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus mahasiswa <?= $m['nama'] ?>? Semua data KRS yang bersangkutan juga akan hilang.')">
                                        <i class="bi bi-trash3-fill"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php }
                    } else { ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                Ops! Data mahasiswa masih kosong.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="card-footer bg-white py-3 border-0">
        <p class="text-muted small fw-bold mb-0">Menampilkan <b id="mhs-count"><?= mysqli_num_rows($data) ?></b> total mahasiswa.</p>
    </div>
</div>

<script>
document.getElementById('search-input').addEventListener('keyup', function() {
    let q = this.value.toLowerCase();
    let rows = document.querySelectorAll('#mhs-table-body tr');
    let visibleCount = 0;
    
    rows.forEach(row => {
        let nameAttr = row.getAttribute('data-nama');
        let nimAttr = row.getAttribute('data-nim');
        let prodiAttr = row.getAttribute('data-prodi');
        
        if (!nameAttr || !nimAttr || !prodiAttr) return;
        
        let name = nameAttr.toLowerCase();
        let nim = nimAttr.toLowerCase();
        let prodi = prodiAttr.toLowerCase();
        
        if (name.includes(q) || nim.includes(q) || prodi.includes(q)) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    document.getElementById('mhs-count').innerText = visibleCount;
});
</script>

<?php include "../template/layout_bottom.php"; ?>