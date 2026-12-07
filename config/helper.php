<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function cek_login()
{
    global $base_url;
    if (!isset($_SESSION['user'])) {
        set_flash('danger', 'Anda harus login terlebih dahulu untuk mengakses sistem.');
        header("Location: " . $base_url . "auth/login.php");
        exit;
    }
}

function cek_role($allowed_roles = [])
{
    global $base_url;
    cek_login();
    if (!in_array($_SESSION['user']['role'], $allowed_roles)) {
        set_flash('danger', 'Akses ditolak! Anda tidak memiliki otorisasi ke halaman tersebut.');
        header("Location: " . $base_url . "index.php");
        exit;
    }
}

function set_flash($type, $message)
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function flash_message()
{
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        echo "<div class='alert alert-{$f['type']} alert-dismissible fade show' role='alert'>
                {$f['message']}
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
        unset($_SESSION['flash']);
    }
}

function format_tanggal($tanggal)
{
    if (!$tanggal)
        return '-';
    $bulan = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];
    $pecah = explode('-', $tanggal);
    return $pecah[2] . ' ' . $bulan[(int) $pecah[1]] . ' ' . $pecah[0];
}

function bobot_nilai($huruf)
{
    $map = [
        'A' => 4.0,
        'A-' => 3.7,
        'B+' => 3.3,
        'B' => 3.0,
        'B-' => 2.7,
        'C+' => 2.3,
        'C' => 2.0,
        'D' => 1.0,
        'E' => 0.0
    ];
    return $map[$huruf] ?? null;
}