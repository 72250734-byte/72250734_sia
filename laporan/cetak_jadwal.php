<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
require_once 'pdf_engine.php';
cek_role(['Dosen', 'Biro Akademik', 'Mahasiswa']);

$res = $conn->query("SELECT * FROM view_jadwal ORDER BY FIELD(hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), waktu");
$rows = '';
$no = 1;
while ($r = $res->fetch_assoc()) {
    $rows .= "<tr>
        <td>{$no}</td><td>{$r['hari']}</td><td>{$r['waktu']}</td><td>{$r['kodeMk']}</td>
        <td>{$r['namaMk']}</td><td>{$r['sks']}</td><td>{$r['grup']}</td>
        <td>{$r['nik']}</td><td>{$r['namaDosen']}</td><td>{$r['ruang']}</td>
    </tr>";
    $no++;
}
$total = $no - 1;
$html = "<table class='data'>
    <thead><tr><th>No</th><th>Hari</th><th>Waktu</th><th>Kode</th><th>Nama Mata Kuliah</th><th>SKS</th><th>Grup</th><th>NIK</th><th>Nama Dosen</th><th>Ruang</th></tr></thead>
    <tbody>{$rows}</tbody>
</table>";
generate_pdf('LAPORAN JADWAL PERKULIAHAN', $html, 'Laporan_Jadwal.pdf', 'landscape', "Total Jadwal: {$total} Kelas");