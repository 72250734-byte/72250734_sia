<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
require_once 'pdf_engine.php';
cek_role(['Biro Akademik', 'Dosen']);

$jadwalId = (int) ($_GET['jadwalId'] ?? 0);
$info = $conn->query("SELECT * FROM view_jadwal WHERE jadwalId = $jadwalId")->fetch_assoc();
$peserta = $conn->query("SELECT m.nim, m.nama FROM krskhs k JOIN registrasi r ON k.noReg = r.noReg JOIN mahasiswa m ON r.nim = m.nim WHERE k.jadwalId = $jadwalId ORDER BY m.nim");

$headerInfo = "<p><strong>Mata Kuliah:</strong> {$info['kodeMk']} - {$info['namaMk']} ({$info['sks']} SKS) | <strong>Grup:</strong> {$info['grup']}<br>
               <strong>Dosen:</strong> {$info['namaDosen']} | <strong>Jadwal:</strong> {$info['hari']}, {$info['waktu']} ({$info['ruang']})</p>";

$rows = '';
$no = 1;
while ($p = $peserta->fetch_assoc()) {
    $rows .= "<tr><td>{$no}</td><td>{$p['nim']}</td><td>{$p['nama']}</td><td></td><td></td><td></td><td></td></tr>";
    $no++;
}
$html = $headerInfo . "<table class='data'>
    <thead><tr><th width='25'>No</th><th width='80'>NIM</th><th>Nama Mahasiswa</th><th width='35'>P1</th><th width='35'>P2</th><th width='35'>P3</th><th width='35'>P4</th></tr></thead>
    <tbody>{$rows}</tbody>
</table>";
generate_pdf('DAFTAR PRESENSI PERKULIAHAN', $html, 'Presensi_Kelas.pdf', 'portrait', "Jumlah Peserta: " . ($no - 1) . " Mahasiswa");