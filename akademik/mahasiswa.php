<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role(['Biro Akademik']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'];
    $nim = trim($_POST['nim']);
    $nama = trim($_POST['nama']);
    $kota = trim($_POST['kota']) ?: 'Yogyakarta';

    if ($aksi === 'tambah') {
        $stmt = $conn->prepare("INSERT INTO mahasiswa (nim, nama, kota) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nim, $nama, $kota);
        if ($stmt->execute()) {
            // Buat otomatis akun login Mahasiswa (password default: password)
            $hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
            $uStmt = $conn->prepare("INSERT IGNORE INTO users (username, password, nama_lengkap, role, kode_ref) VALUES (?, ?, ?, 'Mahasiswa', ?)");
            $uStmt->bind_param("ssss", $nim, $hash, $nama, $nim);
            $uStmt->execute();
            set_flash('success', 'Mahasiswa & akun login berhasil ditambahkan.');
        } else {
            set_flash('danger', 'NIM sudah terdaftar.');
        }
    } elseif ($aksi === 'edit') {
        $stmt = $conn->prepare("UPDATE mahasiswa SET nama = ?, kota = ? WHERE nim = ?");
        $stmt->bind_param("sss", $nama, $kota, $nim);
        if ($stmt->execute())
            set_flash('success', 'Data mahasiswa diperbarui.');
    }
    header("Location: mahasiswa.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $nim = $_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM mahasiswa WHERE nim = ?");
    $stmt->bind_param("s", $nim);
    try {
        $stmt->execute();
        set_flash('success', 'Mahasiswa dihapus.');
    } catch (mysqli_sql_exception $e) {
        set_flash('danger', 'Mahasiswa tidak bisa dihapus karena memiliki riwayat Registrasi!');
    }
    header("Location: mahasiswa.php");
    exit;
}

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM mahasiswa WHERE nim = ?");
    $stmt->bind_param("s", $_GET['edit']);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
}

$cari = trim($_GET['cari'] ?? '');
$sql = $cari !== ''
    ? "SELECT * FROM mahasiswa WHERE nim LIKE '%" . $conn->real_escape_string($cari) . "%' OR nama LIKE '%" . $conn->real_escape_string($cari) . "%' ORDER BY nim"
    : "SELECT * FROM mahasiswa ORDER BY nim";
$result = $conn->query($sql);

include '../includes/header.php';
include '../includes/navbar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Dashboard / Data Mahasiswa</h4>
    <a href="<?= $base_url ?>laporan/cetak_mahasiswa.php" target="_blank" class="btn btn-outline-danger">
        <i class="bi bi-file-earmark-pdf"></i> Cetak PDF Laporan
    </a>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">
                <?= $editData ? 'Edit Mahasiswa' : '+ Tambah Mahasiswa' ?>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="aksi" value="<?= $editData ? 'edit' : 'tambah' ?>">
                    <div class="mb-2">
                        <label class="form-label">NIM (8 Karakter)</label>
                        <input type="text" name="nim" maxlength="8" class="form-control"
                            value="<?= $editData['nim'] ?? '' ?>" <?= $editData ? 'readonly' : 'required' ?>>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama Mahasiswa</label>
                        <input type="text" name="nama" maxlength="35" class="form-control"
                            value="<?= $editData['nama'] ?? '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kota Asal</label>
                        <input type="text" name="kota" maxlength="25" class="form-control"
                            value="<?= $editData['kota'] ?? 'Yogyakarta' ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Data</button>
                    <?php if ($editData): ?>
                        <a href="mahasiswa.php" class="btn btn-secondary w-100 mt-1">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <form method="GET" class="d-flex mb-3 gap-2">
                    <input type="text" name="cari" class="form-control" placeholder="Cari NIM atau Nama..."
                        value="<?= htmlspecialchars($cari) ?>">
                    <button class="btn btn-outline-primary">Cari</button>
                </form>
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Kota</th>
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
                                    <?= $row['nim'] ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['nama']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['kota']) ?>
                                </td>
                                <td>
                                    <a href="?edit=<?= $row['nim'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="?hapus=<?= $row['nim'] ?>" onclick="return confirm('Hapus mahasiswa ini?')"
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