<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
require_once 'pdf_engine.php';
cek_role(['Dosen']);

$res = $conn->query("SELECT * FROM dosen ORDER BY nik");
$rows = '';
$no = 1;
while ($r = $res->fetch_assoc()) {
    $rows .= "<tr><td>{$no}</td><td>{$r['nik']}</td><td>{$r['namaDosen']}</td></tr>";
    $no++;
}
$total = $no - 1;
$html = "<table class='data'><thead><tr><th width='30'>No</th><th width='100'>NIK</th><th>Nama Lengkap & Gelar</th></tr></thead><tbody>{$rows}</tbody></table>";
generate_pdf('LAPORAN DATA DOSEN PENGAJAR', $html, 'Laporan_Dosen.pdf', 'portrait', "Total Dosen: {$total} Dosen");