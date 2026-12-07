<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role(['Dosen']);

// Proses Tambah / Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'];
    $kodeMk = strtoupper(trim($_POST['kodeMk']));
    $namaMk = trim($_POST['namaMk']);
    $sks = (int) $_POST['sks'];

    if ($aksi === 'tambah') {
        $stmt = $conn->prepare("INSERT INTO matakuliah (kodeMk, namaMk, sks) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $kodeMk, $namaMk, $sks);
        if ($stmt->execute())
            set_flash('success', 'Matakuliah berhasil ditambahkan.');
        else
            set_flash('danger', 'Gagal menambah matakuliah (Kode MK mungkin sudah ada).');
    } elseif ($aksi === 'edit') {
        $stmt = $conn->prepare("UPDATE matakuliah SET namaMk = ?, sks = ? WHERE kodeMk = ?");
        $stmt->bind_param("sis", $namaMk, $sks, $kodeMk);
        if ($stmt->execute())
            set_flash('success', 'Matakuliah berhasil diperbarui.');
        else
            set_flash('danger', 'Gagal memperbarui matakuliah.');
    }
    header("Location: matakuliah.php");
    exit;
}

// Proses Hapus
if (isset($_GET['hapus'])) {
    $kode = $_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM matakuliah WHERE kodeMk = ?");
    $stmt->bind_param("s", $kode);
    try {
        $stmt->execute();
        set_flash('success', 'Matakuliah berhasil dihapus.');
    } catch (mysqli_sql_exception $e) {
        set_flash('danger', 'Matakuliah tidak bisa dihapus karena sudah digunakan pada Jadwal!');
    }
    header("Location: matakuliah.php");
    exit;
}

// Ambil Data Edit jika ada
$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM matakuliah WHERE kodeMk = ?");
    $stmt->bind_param("s", $_GET['edit']);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
}

// Pencarian & Read
$cari = trim($_GET['cari'] ?? '');
if ($cari !== '') {
    $like = "%$cari%";
    $stmt = $conn->prepare("SELECT * FROM matakuliah WHERE kodeMk LIKE ? OR namaMk LIKE ? ORDER BY kodeMk ASC");
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM matakuliah ORDER BY kodeMk ASC");
}

include '../includes/header.php';
include '../includes/navbar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Dashboard / Data Matakuliah</h4>
    <a href="<?= $base_url ?>laporan/cetak_matakuliah.php" target="_blank" class="btn btn-outline-danger">
        <i class="bi bi-file-earmark-pdf"></i> Cetak PDF Laporan
    </a>
</div>

<div class="row">
    <!-- Form Tambah/Edit -->
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">
                <?= $editData ? 'Edit Matakuliah' : '+ Tambah Matakuliah' ?>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="aksi" value="<?= $editData ? 'edit' : 'tambah' ?>">
                    <div class="mb-2">
                        <label class="form-label">Kode MK (6 Karakter)</label>
                        <input type="text" name="kodeMk" maxlength="6" class="form-control"
                            value="<?= $editData['kodeMk'] ?? '' ?>" <?= $editData ? 'readonly' : 'required' ?>>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama Matakuliah</label>
                        <input type="text" name="namaMk" maxlength="40" class="form-control"
                            value="<?= $editData['namaMk'] ?? '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">SKS</label>
                        <input type="number" name="sks" min="1" max="6" class="form-control"
                            value="<?= $editData['sks'] ?? 3 ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Data</button>
                    <?php if ($editData): ?>
                        <a href="matakuliah.php" class="btn btn-secondary w-100 mt-1">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <form method="GET" class="d-flex mb-3 gap-2">
                    <input type="text" name="cari" class="form-control" placeholder="Cari Kode atau Nama MK..."
                        value="<?= htmlspecialchars($cari) ?>">
                    <button class="btn btn-outline-primary">Cari</button>
                </form>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Kode MK</th>
                                <th>Nama Mata Kuliah</th>
                                <th>SKS</th>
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
                                    <td><span class="badge bg-secondary">
                                            <?= $row['kodeMk'] ?>
                                        </span></td>
                                    <td>
                                        <?= htmlspecialchars($row['namaMk']) ?>
                                    </td>
                                    <td>
                                        <?= $row['sks'] ?>
                                    </td>
                                    <td>
                                        <a href="?edit=<?= $row['kodeMk'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="?hapus=<?= $row['kodeMk'] ?>"
                                            onclick="return confirm('Hapus matakuliah ini?')"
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
</div>
<?php include '../includes/footer.php'; ?>