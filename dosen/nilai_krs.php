<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role(['Dosen']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idKrs = (int) $_POST['idKrs'];
    $nilai = $_POST['nilai'] !== '' ? $_POST['nilai'] : null;
    $stmt = $conn->prepare("UPDATE krskhs SET nilai = ? WHERE idKrs = ?");
    $stmt->bind_param("si", $nilai, $idKrs);
    $stmt->execute();
    set_flash('success', 'Nilai mahasiswa berhasil disimpan.');
    header("Location: nilai_krs.php?jadwalId=" . $_POST['jadwalId']);
    exit;
}

$jadwalList = $conn->query("SELECT * FROM view_jadwal ORDER BY hari, waktu");
$selectedJadwal = (int) ($_GET['jadwalId'] ?? 0);

include '../includes/header.php';
include '../includes/navbar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Akses & Input Nilai KRS / KHS</h4>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-9">
                <label class="form-label fw-semibold">Pilih Kelas / Jadwal Perkuliahan</label>
                <select name="jadwalId" class="form-select" required>
                    <option value="">-- Pilih Kelas --</option>
                    <?php while ($j = $jadwalList->fetch_assoc()): ?>
                        <option value="<?= $j['jadwalId'] ?>" <?= $j['jadwalId'] == $selectedJadwal ? 'selected' : '' ?>>
                            [
                            <?= $j['hari'] ?>
                            <?= $j['waktu'] ?>]
                            <?= $j['kodeMk'] ?> -
                            <?= $j['namaMk'] ?> (Grup
                            <?= $j['grup'] ?>) -
                            <?= $j['namaDosen'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Tampilkan Peserta</button>
            </div>
        </form>
    </div>
</div>

<?php if ($selectedJadwal > 0):
    $peserta = $conn->query("
        SELECT k.idKrs, k.nilai, r.noReg, m.nim, m.nama 
        FROM krskhs k
        JOIN registrasi r ON k.noReg = r.noReg
        JOIN mahasiswa m ON r.nim = m.nim
        WHERE k.jadwalId = $selectedJadwal
        ORDER BY m.nim ASC
    ");
    ?>
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>No. Reg</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Input Nilai</th>
                        <th>Cetak KHS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    while ($p = $peserta->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <?= $no++ ?>
                            </td>
                            <td>
                                <?= $p['noReg'] ?>
                            </td>
                            <td>
                                <?= $p['nim'] ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($p['nama']) ?>
                            </td>
                            <td>
                                <form method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="idKrs" value="<?= $p['idKrs'] ?>">
                                    <input type="hidden" name="jadwalId" value="<?= $selectedJadwal ?>">
                                    <select name="nilai" class="form-select form-select-sm" style="width:110px">
                                        <option value="">- Belum -</option>
                                        <?php foreach (['A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'D', 'E'] as $n): ?>
                                            <option value="<?= $n ?>" <?= $p['nilai'] === $n ? 'selected' : '' ?>>
                                                <?= $n ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button class="btn btn-sm btn-success">Simpan</button>
                                </form>
                            </td>
                            <td>
                                <a href="<?= $base_url ?>laporan/cetak_khs.php?nim=<?= $p['nim'] ?>" target="_blank"
                                    class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-file-pdf"></i> PDF KHS
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
<?php include '../includes/footer.php'; ?>