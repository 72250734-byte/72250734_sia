<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
require_once 'pdf_engine.php';
cek_role(['Mahasiswa', 'Dosen']);

$nim = ($_SESSION['user']['role'] === 'Mahasiswa') ? $_SESSION['user']['kode_ref'] : ($_GET['nim'] ?? '');
$mhs = $conn->query("SELECT * FROM mahasiswa WHERE nim = '$nim'")->fetch_assoc();
$reg = $conn->query("SELECT * FROM registrasi WHERE nim = '$nim' ORDER BY noReg DESC LIMIT 1")->fetch_assoc();

$info = "<p><strong>NIM:</strong> {$mhs['nim']} | <strong>Nama:</strong> {$mhs['nama']} | <strong>No. Registrasi:</strong> #{$reg['noReg']}</p>";

$q = $conn->query("SELECT k.nilai, v.* FROM krskhs k JOIN view_jadwal v ON k.jadwalId = v.jadwalId WHERE k.noReg = {$reg['noReg']}");
$rows = '';
$no = 1;
$totSks = 0;
$totMutu = 0;
$sksDinilai = 0;
while ($r = $q->fetch_assoc()) {
    $totSks += $r['sks'];
    $bobot = bobot_nilai($r['nilai']);
    $mutu = $bobot !== null ? ($bobot * $r['sks']) : 0;
    if ($bobot !== null) {
        $sksDinilai += $r['sks'];
        $totMutu += $mutu;
    }
    $nilaiTampil = $r['nilai'] ?? '-';
    $rows .= "<tr><td>{$no}</td><td>{$r['kodeMk']}</td><td>{$r['namaMk']}</td><td>{$r['sks']}</td><td style='text-align:center'>{$nilaiTampil}</td><td style='text-align:center'>{$mutu}</td></tr>";
    $no++;
}
$ips = $sksDinilai > 0 ? number_format($totMutu / $sksDinilai, 2) : '0.00';

$html = $info . "<table class='data'>
    <thead><tr><th>No</th><th>Kode</th><th>Nama Mata Kuliah</th><th>SKS</th><th>Nilai</th><th>Mutu</th></tr></thead>
    <tbody>{$rows}</tbody>
    <tfoot>
        <tr><th colspan='3' style='text-align:right'>Total SKS / Mutu:</th><th>{$totSks}</th><th></th><th style='text-align:center'>{$totMutu}</th></tr>
        <tr><th colspan='5' style='text-align:right'>Indeks Prestasi Semester (IPS):</th><th style='text-align:center'>{$ips}</th></tr>
    </tfoot>
</table>";
generate_pdf('KARTU HASIL STUDI (KHS)', $html, "KHS_{$nim}.pdf", 'portrait', "IPS Semester Ini: {$ips}");