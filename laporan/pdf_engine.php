<?php
require_once __DIR__ . '/../vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;

function generate_pdf($judul_laporan, $isi_html, $nama_file = 'laporan.pdf', $orientasi = 'portrait', $footer_kiri = '')
{
    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $dompdf = new Dompdf($options);

    $tgl_cetak = format_tanggal(date('Y-m-d'));

    $html = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; font-size: 11px; color: #222; }
            .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 15px; }
            .kop h2 { margin: 0; font-size: 15px; }
            .kop h3 { margin: 2px 0; font-size: 13px; }
            .kop p { margin: 0; font-size: 10px; }
            .judul { text-align: center; font-weight: bold; font-size: 13px; margin-bottom: 12px; text-transform: uppercase; }
            table.data { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
            table.data th, table.data td { border: 1px solid #333; padding: 6px; }
            table.data th { background-color: #eaeaea; text-align: left; }
            .ttd-table { width: 100%; margin-top: 25px; }
            .ttd-table td { vertical-align: top; }
        </style>
    </head>
    <body>
        <div class='kop'>
            <h2>UNIVERSITAS KRISTEN DUTA WACANA YOGYAKARTA</h2>
            <h3>FAKULTAS TEKNOLOGI INFORMASI - PRODI SISTEM INFORMASI</h3>
            <p>Jl. dr. Wahidin Sudirohusodo No. 5-25, Yogyakarta 55224 | Telp. (0274) 563929</p>
        </div>
        <div class='judul'>{$judul_laporan}<br><span style='font-size:10px; font-weight:normal;'>Semester Gasal / Tahun Akademik 2026</span></div>
        
        {$isi_html}

        <table class='ttd-table'>
            <tr>
                <td width='60%'>
                    Dicetak pada: {$tgl_cetak}<br>
                    {$footer_kiri}
                </td>
                <td width='40%' style='text-align:center;'>
                    Yogyakarta, {$tgl_cetak}<br>
                    Ketua Program Studi Sistem Informasi<br><br><br><br>
                    <u><strong>( .......................................... )</strong></u>
                </td>
            </tr>
        </table>
    </body>
    </html>";

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', $orientasi);
    $dompdf->render();
    $dompdf->stream($nama_file, ["Attachment" => false]); // Preview di browser
    exit;
}