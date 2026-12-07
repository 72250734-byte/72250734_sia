<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role(['Mahasiswa']);

$nim = $_SESSION['user']['kode_ref'];

// 1. Buat Registrasi mandiri jika mahasiswa belum memiliki noReg
if (isset($_POST['buat_registrasi'])) {
    $tgl = date('Y-m-d');
    $stmt = $conn->prepare("INSERT INTO registrasi (tanggal, nim) VALUES (?, ?)");
    $stmt->bind_param("ss", $tgl, $nim);
    $stmt->execute();
    set_flash('success', 'Registrasi semester berhasil dibuat! Silakan pilih mata kuliah.');
    header("Location: registrasi_krs.php");
    exit;
}

// Ambil registrasi aktif terbaru milik NIM sendiri
$reg = $conn->query("SELECT * FROM registrasi WHERE nim = '$nim' ORDER BY noReg DESC LIMIT 1")->fetch_assoc();

// 2. Tambah Matakuliah ke KRS
if (isset($_POST['tambah_krs']) && $reg) {
    $noReg    = $reg['noReg'];
    $jadwalId = (int)$_POST['jadwalId'];

    // Cek duplikasi kelas
    $cek = $conn->query("SELECT idKrs FROM krskhs WHERE noReg = $noReg AND jadwalId = $jadwalId");
    if ($cek->num_rows > 0) {
        set_flash('warning', 'Kelas tersebut sudah Anda ambil di KRS.');
    } else {
        $stmt = $conn->prepare("INSERT INTO krskhs (noReg, jadwalId, nilai) VALUES (?, ?, NULL)");
        $stmt->bind_param("ii", $noReg, $jadwalId);
        $stmt->execute();
        set_flash('success', 'Mata kuliah berhasil ditambahkan ke KRS.');
    }
    header("Location: registrasi_krs.php");
    exit;
}

// 3. Hapus Matakuliah dari KRS (hanya milik sendiri)
if (isset($_GET['hapus_krs']) && $reg) {
    $idKrs = (int)$_GET['hapus_krs'];
    $noReg = $reg['noReg'];
    $stmt = $conn->prepare("DELETE FROM krskhs WHERE idKrs = ? AND noReg = ?");
    $stmt->bind_param("ii", $idKrs, $noReg);
    $stmt->execute();
    set_flash('success', 'Mata kuliah dihapus dari KRS.');
    header("Location: registrasi_krs.php");
    exit;
}

include '../includes/header.php';
include '../includes/navbar.php';
?>
<h4 class="fw-bold mb-3">Registrasi Semester & Pengisian KRS (Mandiri)</h4>

<?php if (!$reg): ?>
    <div class="alert alert-warning">
        Anda belum melakukan registrasi semester ini. Klik tombol di bawah untuk memulai registrasi:
        <form method="POST" class="mt-2">
            <button type="submit" name="buat_registrasi" class="btn btn-primary">Buat Registrasi Sekarang</button>
        </form>
    </div>
<?php else: 
    $noReg = $reg['noReg'];
    $jadwalTersedia = $conn->query("SELECT * FROM view_jadwal ORDER BY hari, waktu");
    $krsDiambil = $conn->query("
        SELECT k.idKrs, v.* 
        FROM krskhs k 
        JOIN view_jadwal v ON k.jadwalId = v.jadwalId 
        WHERE k.noReg = $noReg
    ");
?>
    <div class="card shadow-sm mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <strong>No. Registrasi:</strong> #<?= $noReg ?> | <strong>Tanggal:</strong> <?= format_tanggal($reg['tanggal']) ?>
            </div>
            <a href="<?= $base_url ?>laporan/cetak_krs.php" target="_blank" class="btn btn-danger btn-sm">
                <i class="bi bi-file-earmark-pdf"></i> Cetak PDF KRS
            </a>
        </div>
    </div>

    <!-- Form Pilih Kelas -->
    <div class="card shadow-sm mb-3">
        <div class="card-header bg-primary text-white fw-bold">+ Tambah Kelas ke KRS</div>
        <div class="card-body">
            <form method="POST" class="row g-2">
                <div class="col-md-9">
                    <select name="jadwalId" class="form-select" required>
                        <option value="">-- Pilih Jadwal Perkuliahan --</option>
                        <?php while ($j = $jadwalTersedia->fetch_assoc()): ?>
                            <option value="<?= $j['jadwalId'] ?>">
                                [<?= $j['hari'] ?> <?= $j['waktu'] ?>] <?= $j['kodeMk'] ?> - <?= $j['namaMk'] ?> (<?= $j['sks'] ?> SKS, Grup <?= $j['grup'] ?>) - <?= $j['namaDosen'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" name="tambah_krs" class="btn btn-primary w-100">Ambil Kelas</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar KRS Terambil -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr><th>#</th><th>Kode</th><th>Matakuliah</th><th>SKS</th><th>Grup</th><th>Hari & Waktu</th><th>Dosen</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php $no = 1; $totSks = 0; while ($k = $krsDiambil->fetch_assoc()): $totSks += $k['sks']; ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $k['kodeMk'] ?></td>
                        <td><?= htmlspecialchars($k['namaMk']) ?></td>
                        <td><?= $k['sks'] ?></td>
                        <td><?= $k['grup'] ?></td>
                        <td><?= $k['hari'] ?>, <?= $k['waktu'] ?></td>
                        <td><?= htmlspecialchars($k['namaDosen']) ?></td>
                        <td>
                            <a href="?hapus_krs=<?= $k['idKrs'] ?>" onclick="return confirm('Batalkan mata kuliah ini?')" class="btn btn-sm btn-danger">Batal</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr class="table-secondary fw-bold">
                        <td colspan="3" class="text-end">Total SKS Diambil:</td>
                        <td colspan="5"><?= $totSks ?> SKS</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
<?php endif; ?>
<?php include '../includes/footer.php'; ?>