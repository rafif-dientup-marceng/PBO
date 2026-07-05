<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mindly - Konsultasi Psikolog Online</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>

<!-- Navbar -->
<header>
    <div class="logo">MINDLY</div>
    <nav>
        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="artikel.php">Artikel</a></li>
            <li><a href="psikolog.php">Psikolog</a></li>
            <li><a href="login.php">Masuk</a></li>
            <li><a href="register.php">Daftar</a></li>
            <li>
                <a href="logout.php" class="logout-btn">
                    Logout
                </a>
            </li>
        </ul>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-text">
        <div class="welcome">
             Halo, <?php echo $_SESSION['nama']; ?> 👋
        </div>
        <br>
        <br>
        <span class="badge">Save space untuk anak muda Indonesia</span>

        <h1>
            Cerita, pulih, <br>
            <span>tumbuh</span> bareng
        </h1>

        <div class="brand-box">
            MINDLY
        </div>

        <p>
            Membantu mengelola kesehatan mental lebih mudah dan nyaman
            bersama psikolog profesional.
        </p>

        <a href="#" class="btn">Konsultasi</a>
    </div>

    <div class="hero-card">
        <h3>Hello, Mindies 👋</h3>
        <p>Mood hari ini</p>

        <div class="moods">
            <div>😊</div>
            <div>😁</div>
            <div>😍</div>
            <div>😎</div>
            <div>😇</div>
            <div>🥰</div>
        </div>
    </div>
</section>

<!-- Tentang -->
<section class="about">
    <h2>Pahami Gangguan Mental</h2>
    <p>
        Menjaga kesehatan mental sangat penting untuk menjalani hidup yang lebih baik.
    </p>

    <div class="gallery">
        <img src="image/foto1.jpg" alt="">
        <img src="image/foto2.jpg" alt="">
        <img src="image/foto3.jpg" alt="">
        <img src="image/foto4.jpg" alt="">
    </div>
</section>

<!-- Artikel -->
<section class="articles">
    <h2>Cari Lebih Dalam Mengenai Kesehatan Mental</h2>

    <div class="category">
        <button>Stres</button>
        <button>Depresi</button>
        <button>Kecemasan</button>
        <button>Insomnia</button>
        <button>Kesejahteraan Mental</button>
    </div>

    <div class="cards">

        <div class="card">
            <img src="images/artikel1.jpg">
            <h4>Menjaga Fokus</h4>
            <p>Tips menjaga fokus saat bekerja.</p>
        </div>

        <div class="card">
            <img src="images/artikel2.jpg">
            <h4>Mental Health</h4>
            <p>Kenali tanda kesehatan mental.</p>
        </div>

        <div class="card">
            <img src="images/artikel3.jpg">
            <h4>Self Healing</h4>
            <p>Strategi pemulihan diri.</p>
        </div>

        <div class="card">
            <img src="images/artikel4.jpg">
            <h4>Healthy Mindset</h4>
            <p>Bangun pola pikir positif.</p>
        </div>

    </div>

    <center>
        <a href="#" class="btn">Lihat Selengkapnya</a>
    </center>
</section>

<!-- Paket Konseling -->
<section class="packages">

    <h2>Paket Konseling Psikologi</h2>

    <div class="package-container">

        <div class="package">
            <h3>Membership Basic</h3>
            <h4>Rp50.000 / Bulan</h4>

            <ul>
                <li>1x Konsultasi</li>
                <li>Artikel Premium</li>
                <li>Support Chat</li>
            </ul>

            <a href="#" class="btn">Pilih Paket</a>
        </div>

        <div class="package">
            <h3>Membership Standard</h3>
            <h4>Rp100.000 / Bulan</h4>

            <ul>
                <li>3x Konsultasi</li>
                <li>Artikel Premium</li>
                <li>Support Prioritas</li>
            </ul>

            <a href="#" class="btn">Pilih Paket</a>
        </div>

        <div class="package">
            <h3>Membership Premium</h3>
            <h4>Rp250.000 / Bulan</h4>

            <ul>
                <li>Konsultasi Unlimited</li>
                <li>Semua Fitur Premium</li>
                <li>Psikolog Prioritas</li>
            </ul>

            <a href="#" class="btn">Pilih Paket</a>
        </div>

    </div>
</section>

<!-- Footer -->
<footer>
    <h2>MINDLY</h2>
    <p>© <?php echo date('Y'); ?> Mindly. All Rights Reserved.</p>
</footer>

</body>
</html>