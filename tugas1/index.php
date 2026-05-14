<?php
session_start();
include 'koneksi.php';
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal PHP Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.0/dist/flatly/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <?php include 'header.php'; ?>

    <?php include 'menu.php'; ?>

    <div class="row">
        <?php include 'sidebar.php'; ?>

        <main class="col-md-9">
            <div class="card p-4 shadow-sm" style="min-height: 500px;">
                <?php 
                // Routing Halaman Dinamis
                switch($page) {
                    case 'home':
                        echo "<h3>Profile</h3>
                        <div class='card mb-3'><div class='row g-0'>
                            <div class='col-md-4'><img src='img/foto1.jpeg' class='img-fluid rounded-start'></div>
                            <div class='col-md-8'><div class='card-body'><h5>Afipah Nabila</h5><p>Halo! saya Afipah, mahasiswa Sistem Informasi yang berfokus pada integrasi teknologi dan strategi bisnis dengan keterampilan komunikasi serta problem solving.</p></div></div>
                        </div></div>";
                        break;

                    case 'about':
                        echo "<h3>About Me</h3>
                        <div class='accordion shadow-sm' id='acc'>
                            <div class='accordion-item'><h2 class='accordion-header'><button class='accordion-button' data-bs-toggle='collapse' data-bs-target='#c1'>Hobby</button></h2>
                            <div id='c1' class='accordion-collapse collapse show'><div class='accordion-body'>Travelling dan Cooking.</div></div></div>
                            <div class='accordion-item'><h2 class='accordion-header'><button class='accordion-button collapsed' data-bs-toggle='collapse' data-bs-target='#c2'>Favorit Menu</button></h2>
                            <div id='c2' class='accordion-collapse collapse'><div class='accordion-body'>SomTam & Nusantara's food</div></div></div>
                            <div class='accordion-item'><h2 class='accordion-header'><button class='accordion-button collapsed' data-bs-toggle='collapse' data-bs-target='#c3'>Organisasi</button></h2>
                            <div id='c3' class='accordion-collapse collapse'><div class='accordion-body'>Humas 2022.</div></div></div>
                        </div>";
                        break;

                    case 'contact':
                        echo "<h3>Contact</h3>
                        <div class='row g-3'>
                            <div class='col-md-6'>
                                <div class='card shadow-sm h-100'>
                                    <div class='card-body text-center'>
                                        <div class='display-4 text-primary'><i class='bi bi-instagram'></i></div>
                                        <h5 class='card-title mt-3'>Instagram</h5>
                                        <p class='card-text'>Follow me for updates and stories.</p>
                                        <a href='https://www.instagram.com/nbil4lbs?igsh=MTZxMGRldGxhZWlpcA==' class='btn btn-outline-primary btn-sm'>@nbil4lbs</a>
                                    </div>
                                </div>
                            </div>
                            <div class='col-md-6'>
                                <div class='card shadow-sm h-100'>
                                    <div class='card-body text-center'>
                                        <div class='display-4 text-primary'><i class='bi bi-linkedin'></i></div>
                                        <h5 class='card-title mt-3'>LinkedIn</h5>
                                        <p class='card-text'>Connect with me for professional updates.</p>
                                        <a href='https://www.linkedin.com/in/afipah-nabila-0997a7306?utm_source=share_via&utm_content=profile&utm_medium=member_android' class='btn btn-outline-primary btn-sm'>Afipah Nabila</a>
                                    </div>
                                </div>
                            </div>
                        </div>";
                        break;

                    case 'level':
                        if(!isset($_SESSION['user'])) { echo "<div class='alert alert-danger'>Silakan Login.</div>"; }
                        else { include 'modul_level.php'; }
                        break;

                    case 'studies':
                        if(!isset($_SESSION['user'])) { echo "<div class='alert alert-danger'>Silakan Login.</div>"; }
                        else { include 'modul_studies.php'; }
                        break;

                    case 'login':
                        include 'login.php';
                        break;
                    
                    default:
                        echo "<h   3>404 Not Found</h>";
                        break;
                }
                ?>
            </div>
        </main>
    </div>

    <?php include 'footer.php'; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>