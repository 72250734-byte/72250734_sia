<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
require_once 'pdf_engine.php';
cek_role(['Dosen']);

$res = $conn->query("SELECT * FROM matakuliah ORDER BY kodeMk");
$rows = '';
$no = 1;
while ($r = $res->fetch_assoc()) {
    $rows .= "<tr><td>{$no}</td><td>{$r['kodeMk']}</td><td>{$r['namaMk']}</td><td>{$r['sks']}</td></tr>";
    $no++;
}
$total = $no - 1;
$html = "<table class='data'><thead><tr><th width='30'>No</th><th width='80'>Kode MK</th><th>Nama Mata Kuliah</th><th width='50'>SKS</th></tr></thead><tbody>{$rows}</tbody></table>";
generate_pdf('LAPORAN DAFTAR MATA KULIAH', $html, 'Laporan_Matakuliah.pdf', 'portrait', "Total Matakuliah: {$total} MK");