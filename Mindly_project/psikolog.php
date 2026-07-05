<?php
require_once 'psikolog1.php';

// Membuat object psikolog
$psikolog1 = new Psikolog(
    "Rafif Dwi Firmansyah, M.Psi",
    "Klinis",
    "5.0",
    "images/psikolog1.jpg",
    "Membantu mengatasi stres, kecemasan, dan menemukan keseimbangan mental."
);

$psikolog2 = new Psikolog(
    "Thalia Kirana Salsabila, M.Psi",
    "Sosial",
    "4.8",
    "images/psikolog2.jpg",
    "Membantu memahami hubungan sosial dan membangun interaksi yang lebih sehat."
);

$psikolog3 = new Psikolog(
    "Ikwan Syafa, M.Psi",
    "Perkembangan",
    "4.9",
    "images/psikolog3.jpg",
    "Membantu memahami diri dan berkembang secara emosional di setiap tahap kehidupan."
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Psikolog - Mindly</title>

    <link rel="stylesheet" href="psikolog.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<header>

    <div class="logo">MINDLY</div>

    <nav>
        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="artikel.php">Artikel</a></li>
            <li><a class="active" href="psikolog.php">Psikolog</a></li>
            <li><a class="login-link" href="login.php">Masuk</a></li>
            <li><a class="register-link" href="register.php">Daftar</a></li>
        </ul>
    </nav>

</header>

<section class="psikolog-section">

    <div class="hero-panel">
        <div class="heading">
            <span class="eyebrow">Konsultasi Profesional</span>
            <h1>Temukan Psikolog yang Cocok untuk Ceritamu</h1>

            <p>
                Pilih teman Psikolog Profesional yang siap membantu kamu
                untuk tumbuh dan melangkah maju, dalam lingkungan yang aman
                dan mendukung.
            </p>

            <div class="hero-actions">
                <a href="#daftar-psikolog" class="primary-action">Lihat Psikolog</a>
                <a href="artikel.php" class="secondary-action">Baca Artikel</a>
            </div>
        </div>

        <div class="hero-highlight">
            <span class="highlight-icon"><i class="fa-solid fa-heart-pulse"></i></span>
            <h2>Ruang aman untuk mulai pulih</h2>
            <p>Konsultasi privat, psikolog berpengalaman, dan pilihan spesialis sesuai kebutuhanmu.</p>

            <div class="highlight-list">
                <div>
                    <strong>3+</strong>
                    <span>Spesialis</span>
                </div>
                <div>
                    <strong>4.9</strong>
                    <span>Rating</span>
                </div>
                <div>
                    <strong>Aman</strong>
                    <span>Privat</span>
                </div>
            </div>
        </div>
    </div>

    <div class="section-title" id="daftar-psikolog">
        <span>Pilihan Terbaik</span>
        <h2>Daftar Psikolog</h2>
    </div>

    <div class="card-container">

        <?php
            echo $psikolog1->tampilkanCard();
            echo $psikolog2->tampilkanCard();
            echo $psikolog3->tampilkanCard();
        ?>

    </div>

</section>

</body>
</html>

