<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id_user, username, password, nama_lengkap, role, kode_ref FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = [
                'id_user' => $row['id_user'],
                'username' => $row['username'],
                'nama_lengkap' => $row['nama_lengkap'],
                'role' => $row['role'],
                'kode_ref' => $row['kode_ref']
            ];
            header("Location: " . $base_url . "index.php");
            exit;
        }
    }
    set_flash('danger', 'Username atau Password salah!');
    header("Location: " . $base_url . "auth/login.php");
    exit;
}