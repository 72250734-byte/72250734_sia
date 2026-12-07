<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
require_once 'pdf_engine.php';
cek_role(['Biro Akademik']);

$res = $conn->query("SELECT * FROM mahasiswa ORDER BY nim");
$rows = '';
$no = 1;
while ($r = $res->fetch_assoc()) {
    $rows .= "<tr><td>{$no}</td><td>{$r['nim']}</td><td>{$r['nama']}</td><td>{$r['kota']}</td></tr>";
    $no++;
}
$total = $no - 1;
$html = "<table class='data'><thead><tr><th width='30'>No</th><th width='90'>NIM</th><th>Nama Mahasiswa</th><th width='120'>Kota Asal</th></tr></thead><tbody>{$rows}</tbody></table>";
generate_pdf('LAPORAN DATA MAHASISWA AKTIF', $html, 'Laporan_Mahasiswa.pdf', 'portrait', "Total Mahasiswa: {$total} Orang");