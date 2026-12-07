<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role(['Dosen']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("UPDATE jadwal SET hari=?, waktu=?, kodeMk=?, grup=?, nik=?, ruang=? WHERE jadwalId=?");
    $stmt->bind_param("ssssssi", $_POST['hari'], $_POST['waktu'], $_POST['kodeMk'], $_POST['grup'], $_POST['nik'], $_POST['ruang'], $_POST['jadwalId']);
    if ($stmt->execute()) {
        set_flash('success', 'Jadwal berhasil diperbarui.');
        header("Location: jadwal.php");
        exit;
    }
}

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM jadwal WHERE jadwalId = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
if (!$data) {
    header("Location: jadwal.php");
    exit;
}

$mkList = $conn->query("SELECT * FROM matakuliah ORDER BY namaMk");
$dosenList = $conn->query("SELECT * FROM dosen ORDER BY namaDosen");

include '../includes/header.php';
include '../includes/navbar.php';
?>
<h4 class="fw-bold mb-3">Dashboard / Form Edit Jadwal</h4>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" class="row g-3">
            <input type="hidden" name="jadwalId" value="<?= $data['jadwalId'] ?>">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Mata Kuliah</label>
                <select name="kodeMk" class="form-select" required>
                    <?php while ($m = $mkList->fetch_assoc()): ?>
                        <option value="<?= $m['kodeMk'] ?>" <?= $m['kodeMk'] == $data['kodeMk'] ? 'selected' : '' ?>>
                            <?= $m['kodeMk'] ?> -
                            <?= $m['namaMk'] ?> (
                            <?= $m['sks'] ?> SKS)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Dosen Pengampu</label>
                <select name="nik" class="form-select" required>
                    <?php while ($d = $dosenList->fetch_assoc()): ?>
                        <option value="<?= $d['nik'] ?>" <?= $d['nik'] == $data['nik'] ? 'selected' : '' ?>>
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
                        <option value="<?= $h ?>" <?= $h == $data['hari'] ? 'selected' : '' ?>>
                            <?= $h ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Waktu Kuliah</label>
                <input type="text" name="waktu" class="form-control" value="<?= $data['waktu'] ?>" maxlength="11"
                    required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Grup</label>
                <input type="text" name="grup" class="form-control" value="<?= $data['grup'] ?>" maxlength="1" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Ruang</label>
                <input type="text" name="ruang" class="form-control" value="<?= htmlspecialchars($data['ruang']) ?>"
                    maxlength="25" required>
            </div>
            <div class="col-12 text-end">
                <a href="jadwal.php" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-warning fw-bold">Update Jadwal</button>
            </div>
        </form>
    </div>
</div>
<?php include '../includes/footer.php'; ?>