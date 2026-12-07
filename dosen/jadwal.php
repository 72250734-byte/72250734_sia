<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role(['Dosen']);

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM jadwal WHERE jadwalId = ?");
    $stmt->bind_param("i", $id);
    try {
        $stmt->execute();
        set_flash('success', 'Jadwal kuliah berhasil dihapus.');
    } catch (mysqli_sql_exception $e) {
        set_flash('danger', 'Jadwal tidak dapat dihapus karena sudah diambil mahasiswa di KRS!');
    }
    header("Location: jadwal.php");
    exit;
}

$cari = trim($_GET['cari'] ?? '');
if ($cari !== '') {
    $like = "%$cari%";
    $stmt = $conn->prepare("SELECT * FROM view_jadwal WHERE namaMk LIKE ? OR namaDosen LIKE ? OR hari LIKE ? ORDER BY jadwalId DESC");
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM view_jadwal ORDER BY jadwalId DESC");
}

include '../includes/header.php';
include '../includes/navbar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Dashboard / Data Jadwal Kuliah</h4>
    <div class="d-flex gap-2">
        <a href="form_jadwal.php" class="btn btn-primary">+ Tambah Jadwal</a>
        <a href="<?= $base_url ?>laporan/cetak_jadwal.php" target="_blank" class="btn btn-outline-danger">
            <i class="bi bi-file-earmark-pdf"></i> Cetak PDF Laporan
        </a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="GET" class="d-flex mb-3 gap-2">
            <input type="text" name="cari" class="form-control" placeholder="Cari Matakuliah, Dosen, atau Hari..."
                value="<?= htmlspecialchars($cari) ?>">
            <button class="btn btn-outline-primary">Cari Jadwal</button>
        </form>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Hari</th>
                        <th>Waktu</th>
                        <th>Kode</th>
                        <th>Nama Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Grup</th>
                        <th>NIK</th>
                        <th>Nama Dosen</th>
                        <th>Ruang</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    while ($r = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <?= $no++ ?>
                            </td>
                            <td>
                                <?= $r['hari'] ?>
                            </td>
                            <td>
                                <?= $r['waktu'] ?>
                            </td>
                            <td>
                                <?= $r['kodeMk'] ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($r['namaMk']) ?>
                            </td>
                            <td>
                                <?= $r['sks'] ?>
                            </td>
                            <td>
                                <?= $r['grup'] ?>
                            </td>
                            <td>
                                <?= $r['nik'] ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($r['namaDosen']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($r['ruang']) ?>
                            </td>
                            <td class="text-nowrap">
                                <a href="edit_jadwal.php?id=<?= $r['jadwalId'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="?hapus=<?= $r['jadwalId'] ?>" onclick="return confirm('Hapus jadwal ini?')"
                                    class="btn btn-sm btn-danger">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>