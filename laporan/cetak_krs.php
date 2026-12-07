<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
require_once 'pdf_engine.php';
cek_role(['Mahasiswa', 'Biro Akademik']);

$nim = ($_SESSION['user']['role'] === 'Mahasiswa') ? $_SESSION['user']['kode_ref'] : ($_GET['nim'] ?? '');
$mhs = $conn->query("SELECT * FROM mahasiswa WHERE nim = '$nim'")->fetch_assoc();
$reg = $conn->query("SELECT * FROM registrasi WHERE nim = '$nim' ORDER BY noReg DESC LIMIT 1")->fetch_assoc();

$info = "<p><strong>NIM:</strong> {$mhs['nim']} | <strong>Nama:</strong> {$mhs['nama']}<br>
         <strong>No. Registrasi:</strong> #{$reg['noReg']} | <strong>Tanggal Registrasi:</strong> " . format_tanggal($reg['tanggal']) . "</p>";

$q = $conn->query("SELECT v.* FROM krskhs k JOIN view_jadwal v ON k.jadwalId = v.jadwalId WHERE k.noReg = {$reg['noReg']}");
$rows = '';
$no = 1;
$totSks = 0;
while ($r = $q->fetch_assoc()) {
    $totSks += $r['sks'];
    $rows .= "<tr><td>{$no}</td><td>{$r['kodeMk']}</td><td>{$r['namaMk']}</td><td>{$r['sks']}</td><td>{$r['grup']}</td><td>{$r['hari']} {$r['waktu']}</td><td>{$r['namaDosen']}</td></tr>";
    $no++;
}
$html = $info . "<table class='data'>
    <thead><tr><th>No</th><th>Kode</th><th>Nama Mata Kuliah</th><th>SKS</th><th>Grup</th><th>Jadwal</th><th>Dosen Pengampu</th></tr></thead>
    <tbody>{$rows}</tbody>
    <tfoot><tr><th colspan='3' style='text-align:right'>Total SKS:</th><th colspan='4'>{$totSks} SKS</th></tr></tfoot>
</table>";
generate_pdf('KARTU RENCANA STUDI (KRS)', $html, "KRS_{$nim}.pdf", 'portrait', "Total Pengambilan: {$totSks} SKS");