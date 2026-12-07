<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role(['Dosen']);

$jml_mk = $conn->query("SELECT COUNT(*) AS c FROM matakuliah")->fetch_assoc()['c'];
$jml_dosen = $conn->query("SELECT COUNT(*) AS c FROM dosen")->fetch_assoc()['c'];
$jml_jadwal = $conn->query("SELECT COUNT(*) AS c FROM jadwal")->fetch_assoc()['c'];

include '../includes/header.php';
include '../includes/navbar.php';
?>
<h4 class="fw-bold mb-3">Dashboard Dosen</h4>
<div class="row g-3">
    <div class="col-md-4">
        <div class="card border-start border-primary border-4 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Matakuliah</div>
                <h2 class="fw-bold">
                    <?= $jml_mk ?>
                </h2>
                <a href="matakuliah.php" class="btn btn-sm btn-primary mt-2">Kelola Matakuliah</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-start border-success border-4 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Dosen</div>
                <h2 class="fw-bold">
                    <?= $jml_dosen ?>
                </h2>
                <a href="data_dosen.php" class="btn btn-sm btn-success mt-2">Kelola Dosen</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-start border-warning border-4 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Jadwal Perkuliahan</div>
                <h2 class="fw-bold">
                    <?= $jml_jadwal ?>
                </h2>
                <a href="jadwal.php" class="btn btn-sm btn-warning mt-2">Kelola Jadwal</a>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>