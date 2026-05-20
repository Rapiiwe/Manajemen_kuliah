<?php
include_once "koneksi.php";

$today = date('Y-m-d');

// Fetch statistics
$q_hadir = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM absensi WHERE tanggal = '$today' AND status = 'Hadir'");
$data_hadir = mysqli_fetch_assoc($q_hadir); 

$q_total = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM absensi WHERE tanggal = '$today'");
$data_total = mysqli_fetch_assoc($q_total); 

$jmlMahasiswa = mysqli_num_rows(mysqli_query($koneksi, "SELECT nim FROM mahasiswa"));
$jmlMatkul    = mysqli_num_rows(mysqli_query($koneksi, "SELECT kode_mk FROM matakuliah"));
$totalKrs     = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM krs"));
$totalAbsensi = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_absensi FROM absensi"));

$krsPerMahasiswa = mysqli_query($koneksi, "
    SELECT mahasiswa.nim, mahasiswa.nama, COUNT(krs.kode_mk) AS total_krs
    FROM mahasiswa
    LEFT JOIN krs ON mahasiswa.nim = krs.nim
    GROUP BY mahasiswa.nim, mahasiswa.nama
    ORDER BY total_krs DESC
    LIMIT 5
");
?>

<div class="content-header mb-4">
    <div class="starburst mb-3">
        <span class="fs-6 fw-extrabold text-dark"><i class="bi bi-lightning-fill"></i> UPDATE AKADEMIK HARI INI!</span>
    </div>
    <h2 class="fw-extrabold text-dark tracking-tight">Dashboard Overview</h2>
    <p class="text-muted fw-bold">Selamat datang kembali di Pusat Komando Akademik UPI YPTK.</p>
</div>

<!-- Stats row -->
<div class="row g-4 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card h-100 bg-white hover-grow">
            <div class="card-body d-flex align-items-center p-4">
                <div class="icon-box bg-primary text-white border border-3 border-dark d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px; border-radius: 12px; box-shadow: 3px 3px 0px #1A1A1A;">
                    <i class="bi bi-people-fill fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small text-uppercase fw-extrabold">MAHASISWA</h6>
                    <h3 class="fw-extrabold mb-0 text-dark"><?= $jmlMahasiswa ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card h-100 bg-white hover-grow">
            <div class="card-body d-flex align-items-center p-4">
                <div class="icon-box bg-success text-dark border border-3 border-dark d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px; border-radius: 12px; box-shadow: 3px 3px 0px #1A1A1A;">
                    <i class="bi bi-book-half fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small text-uppercase fw-extrabold">MATA KULIAH</h6>
                    <h3 class="fw-extrabold mb-0 text-dark"><?= $jmlMatkul ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card h-100 bg-white hover-grow">
            <div class="card-body d-flex align-items-center p-4">
                <div class="icon-box bg-warning text-dark border border-3 border-dark d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px; border-radius: 12px; box-shadow: 3px 3px 0px #1A1A1A;">
                    <i class="bi bi-file-earmark-ruled-fill fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small text-uppercase fw-extrabold">TOTAL KRS</h6>
                    <h3 class="fw-extrabold mb-0 text-dark"><?= $totalKrs ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card h-100 bg-white hover-grow">
            <div class="card-body d-flex align-items-center p-4">
                <div class="icon-box bg-danger text-white border border-3 border-dark d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px; border-radius: 12px; box-shadow: 3px 3px 0px #1A1A1A;">
                    <i class="bi bi-calendar2-check-fill fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small text-uppercase fw-extrabold">ABSENSI HARI INI</h6>
                    <h3 class="fw-extrabold mb-0 text-dark"><?= $data_hadir['total'] ?> / <?= $jmlMahasiswa ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Left panel: Rekap KRS table -->
    <div class="col-lg-8 mb-4">
        <div class="card h-100">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-extrabold text-dark"><i class="bi bi-trophy-fill me-2 text-warning"></i>5 Pengambil KRS Terbanyak</h5>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="px-4 py-3">NIM</th>
                                <th class="py-3">Nama Mahasiswa</th>
                                <th class="py-3 text-center">Jumlah KRS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($krsPerMahasiswa) > 0) { ?>
                                <?php while ($krs = mysqli_fetch_assoc($krsPerMahasiswa)) { ?>
                                <tr>
                                    <td class="px-4"><span class="badge bg-light text-dark fw-bold"><?= $krs['nim'] ?></span></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($krs['nama']) ?>&background=0066FF&color=fff&bold=true" 
                                                 class="rounded-circle me-3 border border-2 border-dark" width="36" height="36">
                                            <span class="fw-bold"><?= $krs['nama'] ?></span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-sakit"><?= $krs['total_krs'] ?> MATA KULIAH</span>
                                    </td>
                                </tr>
                                <?php } ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Belum ada mahasiswa yang mengambil KRS.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right panel: Sebaran Data & Notifications -->
    <div class="col-lg-4 mb-4">
        <div class="card mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-extrabold text-dark"><i class="bi bi-pie-chart-fill me-2 text-success"></i>Sebaran Data</h5>
            </div>
            <div class="card-body p-4" style="height: 250px; position: relative;">
                <canvas id="myChart"></canvas>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-extrabold text-dark"><i class="bi bi-bell-fill me-2 text-danger"></i>Mading Kampus</h5>
            </div>
            <div class="card-body p-4">
                <div class="d-flex align-items-start mb-3 border-bottom border-2 border-dark pb-3">
                    <div class="badge bg-primary text-white p-2 rounded-circle me-3 border border-2 border-dark">
                        <i class="bi bi-info-circle-fill"></i>
                    </div>
                    <div>
                        <p class="mb-0 small fw-extrabold text-dark">PEMBERITAHUAN UTAMA</p>
                        <small class="text-muted fw-bold">Pengisian KRS Semester Genap telah resmi dibuka untuk seluruh mahasiswa.</small>
                    </div>
                </div>
                <div class="d-flex align-items-start">
                    <div class="badge bg-warning text-dark p-2 rounded-circle me-3 border border-2 border-dark">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                    <div>
                        <p class="mb-0 small fw-extrabold text-dark">DEADLINE ABSENSI</p>
                        <small class="text-muted fw-bold">Dosen diharapkan menginput data absensi harian sebelum pukul 17:00 WIB.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('myChart');

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Mahasiswa', 'Mata Kuliah', 'KRS', 'Absensi'], 
            datasets: [{
                label: 'Jumlah Data',
                data: [<?= $jmlMahasiswa ?>, <?= $jmlMatkul ?>, <?= $totalKrs ?>, <?= $totalAbsensi ?>],
                backgroundColor: [
                    '#0066FF', // Blue (Mahasiswa)
                    '#00CC66', // Green (Matkul)
                    '#FFE600', // Yellow (KRS)
                    '#FF3333'  // Red (Absensi)
                ],
                borderWidth: 3,
                borderColor: '#1A1A1A',
                hoverOffset: 12
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 8,
                        padding: 15,
                        font: { 
                            size: 11,
                            family: 'Space Grotesk',
                            weight: 'bold'
                        },
                        color: '#1A1A1A'
                    }
                }
            },
            cutout: '70%'
        }
    });
</script>