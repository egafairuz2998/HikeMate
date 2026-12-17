
<?php
session_start();

if (isset($_SESSION['user_id']) && !isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once "config.php";

$db = new Database();

// Mengambil data gunung untuk ditampilkan di Home.
$mountains = $db->show("mountains");

// Mengambil maksimal 4 gunung sebagai preview.
$popularMountains = array_slice($mountains, 0, 4);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HikeMate - Find Your Trail</title>

    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <a href="index.php" class="logo">Hike<span>Mate.</span></a>

        <nav class="nav-links">
            <a href="index.php" class="active">Home</a>
            <a href="explore.php">Explore</a>
            <a href="community.php">Community</a>
            <a href="about.php">About</a>
        </nav>

        <div class="nav-auth">
            <?php if (isset($_SESSION['user_id'])): ?>
                <span class="user-greeting">
                    Halo, <?= htmlspecialchars($_SESSION['nama'], ENT_QUOTES, 'UTF-8') ?>
                </span>

                <form action="logout.php" method="POST">
                    <input type="hidden" name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                    <button type="submit" class="btn-login">Logout</button>
                </form>
            <?php else: ?>
                <a href="login.php" class="btn-login">Login</a>
                <a href="register.php" class="btn-register">Register</a>
            <?php endif; ?>
        </div>
    </header>


    <main>

        <!-- HERO SECTION -->
        <section class="hero">
            <div class="hero-content">
                <span class="hero-label">JELAJAHI ALAM INDONESIA</span>

                <h1>
                    Find Your Trail,<br>
                    Find Your People.
                </h1>

                <p>
                    Temukan keindahan pegunungan Indonesia,
                    kenali jalur pendakian, dan temukan teman
                    untuk perjalanan berikutnya.
                </p>

                <div class="hero-buttons">
                    <a href="explore.php" class="btn-primary">
                        Jelajahi Gunung
                    </a>

                    <a href="community.php" class="btn-outline">
                        Gabung Komunitas
                    </a>
                </div>
            </div>

            <div class="hero-image">
                <img
                    src="asset/images/snow.png"
                    alt="Orang bermain snowboard di pegunungan bersalju"
                >
            </div>
        </section>


        <!-- INTRO SECTION -->
        <section class="intro-section">
            <span class="section-label">SELAMAT DATANG DI HIKEMATE</span>

            <h2>Petualangan dimulai dari sini.</h2>

            <p>
                HikeMate membantu kamu menemukan informasi gunung,
                mengenal jalur pendakian, dan terhubung dengan sesama
                pendaki dalam satu tempat.
            </p>
        </section>


        <!-- MOUNTAIN PREVIEW -->
        <section class="mountain-section" id="explore">
            <div class="section-heading">
                <div>
                    <span class="section-label">DESTINASI PILIHAN</span>
                    <h2>Jelajahi Pegunungan</h2>
                    <p>Temukan destinasi pendakian untuk petualanganmu.</p>
                </div>

                <a href="explore.php" class="view-all">
                    Lihat Semua Gunung →
                </a>
            </div>

            <div class="mountain-grid">

                <?php if (!empty($popularMountains)): ?>

                    <?php foreach ($popularMountains as $mountain): ?>

                        <a
                            href="detail.php?id=<?= $mountain['id'] ?>"
                            class="mountain-card"
                        >
                            <div class="mountain-card-image">
                                <img
                                    src="<?= htmlspecialchars($mountain['gambar'] ?? '') ?>"
                                    alt="<?= htmlspecialchars($mountain['nama_gunung']) ?>"
                                >
                            </div>

                            <div class="mountain-card-content">
                                <h3>
                                    <?= htmlspecialchars($mountain['nama_gunung']) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($mountain['lokasi']) ?>
                                </p>

                                <span class="card-link" aria-hidden="true">
                                    →
                                </span>
                            </div>
                        </a>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p>Belum ada data gunung yang tersedia.</p>

                <?php endif; ?>

            </div>
        </section>


        <!-- COMMUNITY CTA -->
        <section class="community-banner">
            <div>
                <span class="section-label">HIKEMATE COMMUNITY</span>
                <h2>Setiap perjalanan punya cerita.</h2>
                <p>
                    Bagikan pengalaman, diskusikan pendakian,
                    dan temukan teman perjalanan bersama komunitas HikeMate.
                </p>
            </div>

            <a href="community.php" class="btn-primary">
                Kunjungi Community
            </a>
        </section>

    </main>


    <!-- FOOTER -->
    <footer class="footer" id="about">
        <div class="footer-content">
            <div>
                <a href="index.php" class="logo">Hike<span>Mate.</span></a>

                <p>
                    Teman perjalanan untuk mengenal pegunungan
                    dan menemukan petualangan baru.
                </p>
            </div>

            <div class="footer-links">
                <a href="index.php">Home</a>
                <a href="explore.php">Explore</a>
                <a href="community.php">Community</a>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> HikeMate. All rights reserved.</p>
        </div>
    </footer>

    <?php include "music.php"; ?>

</body>
</html>
