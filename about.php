
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang HikeMate</title>
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <a href="index.php" class="logo">Hike<span>Mate.</span></a>

        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="explore.php">Explore</a>
            <a href="community.php">Community</a>
            <a href="about.php" class="active">About</a>
        </nav>

        <div class="nav-auth">
            <?php if (isset($_SESSION['user_id'])): ?>
                <span class="user-greeting">
                    Halo, <?= htmlspecialchars($_SESSION['nama'], ENT_QUOTES, 'UTF-8') ?>
                </span>
                <a href="logout.php" class="btn-login">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn-login">Login</a>
                <a href="register.php" class="btn-register">Register</a>
            <?php endif; ?>
        </div>
    </header>

    <main>
        <!-- ABOUT HERO -->
        <section class="about-hero">
            <div class="about-hero-content">
                <span class="about-label">TENTANG HIKEMATE</span>
                <h1>Lebih Dekat dengan <span>HikeMate.</span></h1>
                <p>
                    Teman perjalananmu untuk mengenal pegunungan,
                    berbagi pengalaman, dan menemukan teman seperjalanan.
                </p>
            </div>
        </section>

        <!-- CERITA HIKEMATE -->
        <section class="about-section">
            <div class="about-intro">
                <div class="about-story">
                    <span class="section-label">CERITA KAMI</span>
                    <h2>Apa itu HikeMate?</h2>
                    <p>
                        HikeMate merupakan platform informasi dan komunitas
                        pendakian yang dirancang untuk membantu para pendaki
                        mengenal pegunungan Indonesia.
                    </p>
                    <p>
                        Melalui HikeMate, pengguna dapat menemukan informasi
                        gunung, mengenal jalur pendakian, berbagi pengalaman,
                        dan terhubung dengan sesama pendaki.
                    </p>
                    <p>
                        Kami percaya bahwa setiap perjalanan memiliki cerita
                        yang berharga untuk dibagikan.
                    </p>
                </div>

                <div class="about-image">
                   <img src="asset/images/you.png" alt="Pemandangan pegunungan">
                </div>
            </div>
        </section>

        <!-- FITUR UTAMA -->
        <section class="about-features">
            <div class="about-heading">
                <span class="section-label">APA YANG BISA KAMU TEMUKAN?</span>
                <h2>Fitur Utama HikeMate</h2>
            </div>

            <div class="about-feature-grid">
                <div class="about-feature-card">
                    <span class="feature-icon">▲</span>
                    <h3>Informasi Gunung</h3>
                    <p>Kenali berbagai gunung, lokasi, ketinggian, dan deskripsinya.</p>
                </div>

                <div class="about-feature-card">
                    <span class="feature-icon">⌁</span>
                    <h3>Jalur Pendakian</h3>
                    <p>Pelajari informasi jalur, basecamp, dan tingkat kesulitan.</p>
                </div>

                <div class="about-feature-card">
                    <span class="feature-icon">♧</span>
                    <h3>Komunitas</h3>
                    <p>Bagikan cerita, bertanya, dan berdiskusi dengan pendaki lain.</p>
                </div>

                <div class="about-feature-card">
                    <span class="feature-icon">♡</span>
                    <h3>Teman Perjalanan</h3>
                    <p>Temukan kesempatan untuk terhubung dengan sesama pendaki.</p>
                </div>
            </div>
        </section>

        <!-- VISI DAN MISI -->
        <section class="about-vision">
            <div class="vision-card">
                <span class="section-label">VISI KAMI</span>
                <h2>Menjadi Ruang bagi Para Pendaki</h2>
                <p>
                    Membangun platform informasi dan komunitas pendakian
                    yang membantu orang mengenal alam Indonesia.
                </p>
            </div>

            <div class="vision-card">
                <span class="section-label">MISI KAMI</span>
                <h2>Menghubungkan Sesama Pendaki</h2>
                <p>
                    Menyediakan informasi gunung dan jalur pendakian,
                    serta membangun komunitas yang positif dan saling mendukung.
                </p>
            </div>
        </section>

        <!-- CALL TO ACTION -->
        <section class="about-cta">
            <h2>Petualangan Baru Menantimu.</h2>
            <p>Jelajahi pegunungan dan temukan cerita baru bersama HikeMate.</p>
            <a href="explore.php" class="btn-primary">Mulai Jelajahi</a>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-content">
            <div>
                <a href="index.php" class="logo">Hike<span>Mate.</span></a>
                <p>Teman perjalanan untuk mengenal pegunungan dan menemukan petualangan baru.</p>
            </div>

            <div class="footer-links">
                <a href="index.php">Home</a>
                <a href="explore.php">Explore</a>
                <a href="community.php">Community</a>
                <a href="about.php">About</a>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> HikeMate. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
