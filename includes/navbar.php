<?php $role = $_SESSION['user']['role'] ?? ''; ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="<?= $base_url ?>index.php">
            <img src="<?= $base_url ?>includes/<?= rawurlencode('logo-ukdw-232x300 (1).png') ?>" alt="Logo UKDW"
                height="32" style="width: auto;" class="me-2">
            <span>SIA2026</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>index.php">Dashboard</a></li>

                <?php if ($role === 'Dosen'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>dosen/matakuliah.php">Data Matakuliah</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>dosen/data_dosen.php">Data Dosen</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>dosen/jadwal.php">Data Jadwal</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>dosen/nilai_krs.php">Input Nilai
                            KRS/KHS</a></li>
                <?php elseif ($role === 'Biro Akademik'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>akademik/mahasiswa.php">Data
                            Mahasiswa</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>akademik/registrasi.php">Registrasi
                            Semester</a></li>
                <?php elseif ($role === 'Mahasiswa'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>mahasiswa/registrasi_krs.php">Registrasi
                            & Isi KRS</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>mahasiswa/lihat_krs.php">Lihat KRS &
                            KHS</a></li>
                <?php endif; ?>
            </ul>
            <span class="navbar-text text-light me-3">
                <i class="bi bi-person-circle"></i>
                <?= htmlspecialchars($_SESSION['user']['nama_lengkap']) ?> (
                <?= $role ?>)
            </span>
            <a href="<?= $base_url ?>auth/logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>
<div class="container pb-5">
    <?php flash_message(); ?>