<?php
// Mencegah akses langsung ke file ini tanpa melalui index.php
if (!isset($conn)) {
    include 'koneksi.php';
}

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

switch ($page) {
    case 'home':
        ?>
        <h3>Profil Saya</h3>
        <div class="card mb-3 shadow-sm border-0">
            <div class="row g-0">
                <div class="col-md-4 bg-light d-flex align-items-center justify-content-center">
                    <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Felix" class="img-fluid rounded-start p-3" alt="Foto Profil">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Felix - Mahasiswa Sistem Informasi</h5>
                        <p class="card-text text-justify">
                            Halo! Saya adalah seorang mahasiswa Sistem Informasi yang berperan sebagai jembatan antara kebutuhan bisnis dan solusi teknologi. 
                            Saya memiliki minat besar dalam analisis data, manajemen proyek TI, serta pengembangan aplikasi web yang efisien dan user-friendly.
                        </p>
                        <p class="card-text"><small class="text-muted">Sedang belajar: PHP, Bootstrap, & Database Management</small></p>
                    </div>
                </div>
            </div>
        </div>
        <?php
        break;

    case 'about':
        include 'about.php'; // File yang berisi Accordion (sudah dibuat sebelumnya)
        break;

    case 'contact':
        ?>
        <h3>Contact Me</h3>
        <div class="card-group shadow-sm">
            <div class="card text-center border-0 p-3">
                <i class="bi bi-instagram text-danger" style="font-size: 3rem;"></i>
                <div class="card-body">
                    <h5 class="card-title">Instagram</h5>
                    <p class="card-text">@felix_si_dev</p>
                    <a href="#" class="btn btn-outline-danger btn-sm">Follow Me</a>
                </div>
            </div>
            <div class="card text-center border-0 p-3">
                <i class="bi bi-linkedin text-primary" style="font-size: 3rem;"></i>
                <div class="card-body">
                    <h5 class="card-title">LinkedIn</h5>
                    <p class="card-text">Felix Information System</p>
                    <a href="#" class="btn btn-outline-primary btn-sm">Connect</a>
                </div>
            </div>
        </div>
        <?php
        break;

    case 'level':
        if (!isset($_SESSION['user'])) {
            echo "<div class='alert alert-warning'>Maaf, halaman ini hanya untuk user yang sudah Login.</div>";
        } else {
            include 'modul_level.php';
        }
        break;

    case 'studies':
        if (!isset($_SESSION['user'])) {
            echo "<div class='alert alert-warning'>Maaf, halaman ini hanya untuk user yang sudah Login.</div>";
        } else {
            include 'modul_studies.php';
        }
        break;

    case 'login':
        include 'login.php';
        break;

    default:
        echo "<h3>Halaman Tidak Ditemukan</h3>";
        break;
}
?>