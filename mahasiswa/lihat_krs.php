<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_role(['Mahasiswa']);

$nim = $_SESSION['user']['kode_ref'];
$mhs = $conn->query("SELECT * FROM mahasiswa WHERE nim = '$nim'")->fetch_assoc();
$reg = $conn->query("SELECT * FROM registrasi WHERE nim = '$nim' ORDER BY noReg DESC LIMIT 1")->fetch_assoc();

include '../includes/header.php';
include '../includes/navbar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Kartu Rencana Studi (KRS) & Hasil Studi (KHS)</h4>
    <div class="d-flex gap-2">
        <a href="<?= $base_url ?>laporan/cetak_krs.php" target="_blank" class="btn btn-outline-primary btn-sm">Cetak PDF
            KRS</a>
        <a href="<?= $base_url ?>laporan/cetak_khs.php" target="_blank" class="btn btn-outline-danger btn-sm">Cetak PDF
            KHS</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <p class="mb-3">
            <strong>NIM:</strong>
            <?= $nim ?> &nbsp;|&nbsp;
            <strong>Nama:</strong>
            <?= htmlspecialchars($mhs['nama']) ?> &nbsp;|&nbsp;
            <strong>No. Registrasi:</strong> #
            <?= $reg['noReg'] ?? '-' ?>
        </p>
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Kode MK</th>
                    <th>Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Grup</th>
                    <th>Dosen Pengampu</th>
                    <th>Nilai</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $totalSks = 0;
                $totalMutu = 0;
                $sksDinilai = 0;
                if ($reg):
                    $q = $conn->query("SELECT k.nilai, v.* FROM krskhs k JOIN view_jadwal v ON k.jadwalId = v.jadwalId WHERE k.noReg = {$reg['noReg']}");
                    while ($row = $q->fetch_assoc()):
                        $totalSks += $row['sks'];
                        $bobot = bobot_nilai($row['nilai']);
                        if ($bobot !== null) {
                            $sksDinilai += $row['sks'];
                            $totalMutu += ($bobot * $row['sks']);
                        }
                        ?>
                        <tr>
                            <td>
                                <?= $no++ ?>
                            </td>
                            <td>
                                <?= $row['kodeMk'] ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['namaMk']) ?>
                            </td>
                            <td>
                                <?= $row['sks'] ?>
                            </td>
                            <td>
                                <?= $row['grup'] ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['namaDosen']) ?>
                            </td>
                            <td class="fw-bold text-center">
                                <?= $row['nilai'] ?? '<span class="text-muted small">Belum Dinilai</span>' ?>
                            </td>
                        </tr>
                    <?php endwhile; endif;
                $ips = $sksDinilai > 0 ? number_format($totalMutu / $sksDinilai, 2) : '0.00';
                ?>
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr>
                    <td colspan="3" class="text-end">Total SKS:</td>
                    <td>
                        <?= $totalSks ?>
                    </td>
                    <td colspan="2" class="text-end">Indeks Prestasi Semester (IPS):</td>
                    <td class="text-center text-primary">
                        <?= $ips ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
<?php include '../includes/footer.php'; ?>