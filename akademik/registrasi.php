<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role(['Biro Akademik']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("INSERT INTO registrasi (tanggal, nim) VALUES (?, ?)");
    $stmt->bind_param("ss", $_POST['tanggal'], $_POST['nim']);
    if ($stmt->execute())
        set_flash('success', 'Registrasi semester mahasiswa berhasil dibuat.');
    header("Location: registrasi.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $noReg = (int) $_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM registrasi WHERE noReg = ?");
    $stmt->bind_param("i", $noReg);
    try {
        $stmt->execute();
        set_flash('success', 'Data registrasi dihapus.');
    } catch (mysqli_sql_exception $e) {
        set_flash('danger', 'Registrasi tidak dapat dihapus karena sudah berisi data KRS!');
    }
    header("Location: registrasi.php");
    exit;
}

$mhsList = $conn->query("SELECT * FROM mahasiswa ORDER BY nim");
$regList = $conn->query("SELECT r.*, m.nama FROM registrasi r JOIN mahasiswa m ON r.nim = m.nim ORDER BY r.noReg DESC");
$jadwalList = $conn->query("SELECT * FROM view_jadwal ORDER BY hari, waktu");

include '../includes/header.php';
include '../includes/navbar.php';
?>
<h4 class="fw-bold mb-3">Dashboard / Registrasi Semester & Cetak Presensi</h4>

<div class="row">
    <div class="col-md-4 mb-3">
        <!-- Form Buat Registrasi -->
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-primary text-white fw-bold">+ Buat Registrasi Mahasiswa</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-2">
                        <label class="form-label">Mahasiswa (FK)</label>
                        <select name="nim" class="form-select" required>
                            <option value="">-- Pilih Mahasiswa --</option>
                            <?php while ($m = $mhsList->fetch_assoc()): ?>
                                <option value="<?= $m['nim'] ?>">
                                    <?= $m['nim'] ?> -
                                    <?= $m['nama'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Registrasi</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Registrasi</button>
                </form>
            </div>
        </div>

        <!-- Cetak Presensi Kelas -->
        <div class="card shadow-sm">
            <div class="card-header bg-danger text-white fw-bold"><i class="bi bi-printer"></i> Cetak PDF Presensi Kelas
            </div>
            <div class="card-body">
                <form action="<?= $base_url ?>laporan/cetak_presensi.php" method="GET" target="_blank">
                    <div class="mb-3">
                        <label class="form-label">Pilih Jadwal Kelas</label>
                        <select name="jadwalId" class="form-select" required>
                            <?php while ($j = $jadwalList->fetch_assoc()): ?>
                                <option value="<?= $j['jadwalId'] ?>">
                                    <?= $j['kodeMk'] ?> -
                                    <?= $j['namaMk'] ?> (Grup
                                    <?= $j['grup'] ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-danger w-100">Cetak Presensi PDF</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No. Reg</th>
                            <th>Tanggal</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($r = $regList->fetch_assoc()): ?>
                            <tr>
                                <td><span class="badge bg-info text-dark">#
                                        <?= $r['noReg'] ?>
                                    </span></td>
                                <td>
                                    <?= format_tanggal($r['tanggal']) ?>
                                </td>
                                <td>
                                    <?= $r['nim'] ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($r['nama']) ?>
                                </td>
                                <td>
                                    <a href="?hapus=<?= $r['noReg'] ?>" onclick="return confirm('Hapus registrasi ini?')"
                                        class="btn btn-sm btn-danger">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>