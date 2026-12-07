<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role(['Biro Akademik']);

$jml_mhs = $conn->query("SELECT COUNT(*) AS c FROM mahasiswa")->fetch_assoc()['c'];
$jml_reg = $conn->query("SELECT COUNT(*) AS c FROM registrasi")->fetch_assoc()['c'];

include '../includes/header.php';
include '../includes/navbar.php';
?>
<h4 class="fw-bold mb-3">Dashboard Biro Akademik</h4>
<div class="row g-3">
    <div class="col-md-6">
        <div class="card border-start border-primary border-4 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Mahasiswa Aktif</div>
                <h2 class="fw-bold">
                    <?= $jml_mhs ?>
                </h2>
                <a href="mahasiswa.php" class="btn btn-sm btn-primary mt-2">Kelola Mahasiswa</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-start border-success border-4 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Registrasi Semester</div>
                <h2 class="fw-bold">
                    <?= $jml_reg ?>
                </h2>
                <a href="registrasi.php" class="btn btn-sm btn-success mt-2">Kelola Registrasi & Presensi</a>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>