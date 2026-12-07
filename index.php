<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}
$role = $_SESSION['user']['role'];
if ($role === 'Dosen') {
    header("Location: dosen/index.php");
} elseif ($role === 'Biro Akademik') {
    header("Location: akademik/index.php");
} elseif ($role === 'Mahasiswa') {
    header("Location: mahasiswa/index.php");
}
exit;