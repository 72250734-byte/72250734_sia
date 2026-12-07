<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
if (isset($_SESSION['user'])) {
    header("Location: " . $base_url . "index.php");
    exit;
}
include '../includes/header.php';
?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h5 class="mb-0 fw-bold">LOGIN SISTEM INFORMASI AKADEMIK</h5>
                </div>
                <div class="card-body p-4">
                    <?php flash_message(); ?>
                    <div class="alert alert-info py-2 small">
                        <strong>Catatan:</strong> Semua pengguna (Dosen, Biro Akademik, Mahasiswa) wajib login sebelum
                        mengakses fitur sistem.
                    </div>
                    <form action="proses_login.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username / NIM / NIK</label>
                            <input type="text" name="username" class="form-control"
                                placeholder="Contoh: admin / 20E0001 / 72220001" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password"
                                required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold">MASUK KE SISTEM</button>
                    </form>
                    <hr>
                    <div class="small text-muted">
                        <strong>Akun Uji Coba (Password: <code>password</code>):</strong><br>
                        • Biro Akademik: <code>admin</code><br>
                        • Dosen: <code>20E0001</code><br>
                        • Mahasiswa: <code>72220001</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>