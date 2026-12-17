
<?php
session_start();
require_once "config.php";

$db = new Database();
$mountains = $db->show("mountains");
$keyword = trim($_GET['q'] ?? '');
$filteredMountains = $mountains;

// Memfilter gunung berdasarkan nama atau lokasi.
if ($keyword !== '') {
    $filteredMountains = array_filter($mountains, function ($mountain) use ($keyword) {
        $nama = $mountain['nama_gunung'] ?? '';
        $lokasi = $mountain['lokasi'] ?? '';

        return stripos($nama, $keyword) !== false
            || stripos($lokasi, $keyword) !== false;
    });
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jelajahi Gunung - HikeMate</title>
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <a href="index.php" class="logo">Hike<span>Mate.</span></a>

        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="explore.php" class="active">Explore</a>
            <a href="community.php">Community</a>
            <a href="about.php">About</a>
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

        
<!-- EXPLORE HERO -->
<section class="explore-hero">
    <div class="explore-hero-content">
        <span class="explore-hero-label">EXPLORE HIKEMATE</span>

        <h1>Discover Your Next <span>Adventure.</span></h1>

        <p>Temukan gunung, jelajahi jalur, dan mulai petualangan berikutnya.</p>

        <form action="explore.php" method="GET" class="explore-search explore-hero-search">
            <input
                type="text"
                name="q"
                placeholder="Cari nama gunung atau lokasi..."
                value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>"
            >
            <button type="submit">Cari</button>
        </form>
    </div>
</section>


        <!-- EXPLORE HEADER -->
        <section class="mountain-section explore-page">
            <div class="section-heading">
                <div>
                    <span class="section-label">TEMUKAN PETUALANGANMU</span>
                    <h2>Jelajahi Pegunungan</h2>
                    <p>Temukan informasi berbagai gunung dan persiapkan petualangan pendakianmu.</p>
                </div>
            </div>

           

                <?php if ($keyword !== ''): ?>
                    <a href="explore.php" class="explore-clear">Hapus pencarian</a>
                <?php endif; ?>
            </div>

            <!-- JUMLAH HASIL -->
            <p class="explore-result-count">
                <?php if ($keyword !== ''): ?>
                    Hasil pencarian untuk
                    "<strong><?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?></strong>"
                <?php else: ?>
                    Menampilkan seluruh koleksi gunung HikeMate.
                <?php endif; ?>
                (<?= count($filteredMountains) ?> gunung)
            </p>

            <!-- DAFTAR GUNUNG -->
            <div class="mountain-grid">
                <?php if (!empty($filteredMountains)): ?>
                    <?php foreach ($filteredMountains as $mountain): ?>
                        <a href="detail.php?id=<?= (int) $mountain['id'] ?>" class="mountain-card">
                            <div class="mountain-card-image">
                                <img
                                    src="<?= htmlspecialchars($mountain['gambar'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($mountain['nama_gunung'], ENT_QUOTES, 'UTF-8') ?>"
                                >
                            </div>

                            <div class="mountain-card-content">
                                <h3><?= htmlspecialchars($mountain['nama_gunung'], ENT_QUOTES, 'UTF-8') ?></h3>
                                <p class="mountain-meta">
                                    <span class="mountain-location">
                                        <?= htmlspecialchars($mountain['lokasi'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>

                                    <?php if (!empty($mountain['ketinggian'])): ?>
                                        <span class="mountain-elevation">
                                            ▲ <?= number_format((int) $mountain['ketinggian'], 0, ',', '.') ?> mdpl
                                        </span>
                                    <?php endif; ?>
                                </p>
                                <span class="card-link" aria-hidden="true">→</span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="explore-empty">
                        <h3>Gunung tidak ditemukan.</h3>
                        <p>Coba gunakan nama gunung atau lokasi lainnya.</p>
                        <a href="explore.php" class="btn-primary">Lihat Semua Gunung</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="footer" id="about">
        <div class="footer-content">
            <div>
                <a href="index.php" class="logo">Hike<span>Mate.</span></a>
                <p>Teman perjalanan untuk mengenal pegunungan dan menemukan petualangan baru.</p>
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
