<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role(['Dosen']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("INSERT INTO jadwal (hari, waktu, kodeMk, grup, nik, ruang) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $_POST['hari'], $_POST['waktu'], $_POST['kodeMk'], $_POST['grup'], $_POST['nik'], $_POST['ruang']);
    if ($stmt->execute()) {
        set_flash('success', 'Jadwal baru berhasil ditambahkan.');
        header("Location: jadwal.php");
        exit;
    }
}

$mkList = $conn->query("SELECT * FROM matakuliah ORDER BY namaMk");
$dosenList = $conn->query("SELECT * FROM dosen ORDER BY namaDosen");

include '../includes/header.php';
include '../includes/navbar.php';
?>
<h4 class="fw-bold mb-3">Dashboard / Form Tambah Jadwal</h4>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Mata Kuliah (FK)</label>
                <select name="kodeMk" class="form-select" required>
                    <option value="">-- Pilih Mata Kuliah --</option>
                    <?php while ($m = $mkList->fetch_assoc()): ?>
                        <option value="<?= $m['kodeMk'] ?>">
                            <?= $m['kodeMk'] ?> -
                            <?= $m['namaMk'] ?> (
                            <?= $m['sks'] ?> SKS)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Dosen Pengampu (FK)</label>
                <select name="nik" class="form-select" required>
                    <option value="">-- Pilih Dosen --</option>
                    <?php while ($d = $dosenList->fetch_assoc()): ?>
                        <option value="<?= $d['nik'] ?>">
                            <?= $d['nik'] ?> -
                            <?= $d['namaDosen'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Hari</label>
                <select name="hari" class="form-select" required>
                    <?php foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $h): ?>
                        <option value="<?= $h ?>">
                            <?= $h ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Waktu Kuliah</label>
                <input type="text" name="waktu" class="form-control" value="07:30-10:00" maxlength="11" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Grup</label>
                <input type="text" name="grup" class="form-control" value="A" maxlength="1" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Ruang</label>
                <input type="text" name="ruang" class="form-control" placeholder="Contoh: Gedung Agape Lab A"
                    maxlength="25" required>
            </div>
            <div class="col-12 text-end">
                <a href="jadwal.php" class="btn btn-secondary">Kembali</a>
                <button type="reset" class="btn btn-outline-secondary">Reset</button>
                <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>
<?php include '../includes/footer.php'; ?>