<?php
// Pengaturan Kredensial Database (Sesuaikan saat upload ke InfinityFree)
$host = "localhost";       // Di InfinityFree ganti misal: sql208.infinityfree.com
$user = "root";            // Di InfinityFree ganti misal: if0_38123456
$pass = "";                // Di InfinityFree ganti dengan password vPanel
$db = "db_734";         // Di InfinityFree ganti misal: if0_38123456_sia2026

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Base URL otomatis agar path CSS/link tidak rusak saat di subfolder maupun hosting
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$hostName = $_SERVER['HTTP_HOST'];
//$base_url = $protocol . $hostName . "/db_734/"; // Ubah menjadi "/" jika di-upload langsung ke root htdocs InfinityFree
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$hostName = $_SERVER['HTTP_HOST'];
$base_url = $protocol . $hostName . "/sia2026/";