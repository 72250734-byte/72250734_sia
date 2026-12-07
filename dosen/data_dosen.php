<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role(['Dosen']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'];
    $nik = strtoupper(trim($_POST['nik']));
    $namaDosen = trim($_POST['namaDosen']);

    if ($aksi === 'tambah') {
        $stmt = $conn->prepare("INSERT INTO dosen (nik, namaDosen) VALUES (?, ?)");
        $stmt->bind_param("ss", $nik, $namaDosen);
        if ($stmt->execute()) {
            // Otomatis buatkan akun login dosen (password default: password)
            $hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
            $uStmt = $conn->prepare("INSERT IGNORE INTO users (username, password, nama_lengkap, role, kode_ref) VALUES (?, ?, ?, 'Dosen', ?)");
            $uStmt->bind_param("ssss", $nik, $hash, $namaDosen, $nik);
            $uStmt->execute();
            set_flash('success', 'Data dosen & akun login berhasil ditambahkan.');
        } else {
            set_flash('danger', 'NIK sudah terdaftar.');
        }
    } elseif ($aksi === 'edit') {
        $stmt = $conn->prepare("UPDATE dosen SET namaDosen = ? WHERE nik = ?");
        $stmt->bind_param("ss", $namaDosen, $nik);
        if ($stmt->execute())
            set_flash('success', 'Data dosen diperbarui.');
    }
    header("Location: data_dosen.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $nik = $_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM dosen WHERE nik = ?");
    $stmt->bind_param("s", $nik);
    try {
        $stmt->execute();
        set_flash('success', 'Data dosen dihapus.');
    } catch (mysqli_sql_exception $e) {
        set_flash('danger', 'Dosen tidak bisa dihapus karena masih terhubung dengan Jadwal!');
    }
    header("Location: data_dosen.php");
    exit;
}

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM dosen WHERE nik = ?");
    $stmt->bind_param("s", $_GET['edit']);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
}

$cari = trim($_GET['cari'] ?? '');
$sql = $cari !== ''
    ? "SELECT * FROM dosen WHERE nik LIKE '%" . $conn->real_escape_string($cari) . "%' OR namaDosen LIKE '%" . $conn->real_escape_string($cari) . "%' ORDER BY nik"
    : "SELECT * FROM dosen ORDER BY nik";
$result = $conn->query($sql);

include '../includes/header.php';
include '../includes/navbar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Dashboard / Data Dosen</h4>
    <a href="<?= $base_url ?>laporan/cetak_dosen.php" target="_blank" class="btn btn-outline-danger">
        <i class="bi bi-file-earmark-pdf"></i> Cetak PDF Laporan
    </a>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white fw-bold">
                <?= $editData ? 'Edit Data Dosen' : '+ Tambah Dosen' ?>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="aksi" value="<?= $editData ? 'edit' : 'tambah' ?>">
                    <div class="mb-2">
                        <label class="form-label">NIK (7 Karakter)</label>
                        <input type="text" name="nik" maxlength="7" class="form-control"
                            value="<?= $editData['nik'] ?? '' ?>" <?= $editData ? 'readonly' : 'required' ?>>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap & Gelar</label>
                        <input type="text" name="namaDosen" maxlength="35" class="form-control"
                            value="<?= $editData['namaDosen'] ?? '' ?>" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Simpan Data</button>
                    <?php if ($editData): ?>
                        <a href="data_dosen.php" class="btn btn-secondary w-100 mt-1">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <form method="GET" class="d-flex mb-3 gap-2">
                    <input type="text" name="cari" class="form-control" placeholder="Cari NIK atau Nama Dosen..."
                        value="<?= htmlspecialchars($cari) ?>">
                    <button class="btn btn-outline-success">Cari</button>
                </form>
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>NIK</th>
                            <th>Nama Lengkap & Gelar</th>
                            <th width="130">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <?= $no++ ?>
                                </td>
                                <td>
                                    <?= $row['nik'] ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['namaDosen']) ?>
                                </td>
                                <td>
                                    <a href="?edit=<?= $row['nik'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="?hapus=<?= $row['nik'] ?>" onclick="return confirm('Hapus dosen ini?')"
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