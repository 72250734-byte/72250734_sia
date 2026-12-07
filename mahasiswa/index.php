<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role(['Mahasiswa']);

$nim = $_SESSION['user']['kode_ref'];
$mhs = $conn->query("SELECT * FROM mahasiswa WHERE nim = '$nim'")->fetch_assoc();

include '../includes/header.php';
include '../includes/navbar.php';
?>
<h4 class="fw-bold mb-3">Dashboard Mahasiswa</h4>
<div class="card shadow-sm">
    <div class="card-body">
        <h5>Selamat datang, <strong>
                <?= htmlspecialchars($mhs['nama'] ?? $_SESSION['user']['nama_lengkap']) ?>
            </strong></h5>
        <p class="text-muted mb-3">NIM:
            <?= $nim ?> | Kota Asal:
            <?= $mhs['kota'] ?? '-' ?>
        </p>
        <a href="registrasi_krs.php" class="btn btn-primary">Registrasi & Isi KRS</a>
        <a href="lihat_krs.php" class="btn btn-outline-success">Lihat KRS / KHS & Cetak PDF</a>
    </div>
</div>
<?php include '../includes/footer.php'; ?>