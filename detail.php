<?php
// Menghubungkan halaman detail dengan class Database.
require_once "config.php";

// Membuat objek Database.
$db = new Database();

// Mengambil ID gunung dari URL.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Menyiapkan variabel data gunung dan jalur.
$mountain = null;
$routes = [];

// Memeriksa apakah ID valid.
if ($id && $id > 0) {

    // Mengambil data gunung berdasarkan ID.
    $hasil = $db->getWhere("mountains", ["id" => $id]);

    // Mengambil satu baris hasil pencarian.
    $mountain = $hasil[0] ?? null;

    // Mengambil jalur berdasarkan ID gunung.
    if ($mountain) {
        $routes = $db->getWhere(
            "routes",
            ["mountain_id" => $id]
        );
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="asset/css/style.css">

    <title>Detail Gunung - HikeMate</title>
</head>

<body>

    
<!-- NAVBAR — detail.php -->
<header class="navbar">

    <a href="index.php" class="logo">
        Hike<span>Mate.</span>
    </a>

    <nav class="nav-links">
        <a href="index.php">Beranda</a>
        <a href="index.php#explore">Jelajahi Gunung</a>
        <a href="index.php#community">Komunitas</a>
    </nav>

</header>


    <main>
<?php if ($mountain): ?>

    <section class="mountain-detail">

        <div class="detail-image">
            <img
                src="<?= htmlspecialchars($mountain['gambar']) ?>"
                alt="<?= htmlspecialchars($mountain['nama_gunung']) ?>"
            >
        </div>

        <div class="detail-content">
            <span class="detail-label">DESTINASI PENDAKIAN</span>
            <h1><?= htmlspecialchars($mountain['nama_gunung']) ?></h1>
            
        <div class="mountain-info">
        <div class="info-item">
            <span>Lokasi</span>
              <strong><?= htmlspecialchars($mountain['lokasi']) ?></strong>

        </div>    

         <div class="info-item">
            <span>Ketinggian</span>
            <strong><?= htmlspecialchars($mountain['ketinggian']) ?> mdpl</strong>
        </div>

        </div>

        <h2>Tentang Gunung Ini</h2>
    <p><?= nl2br(htmlspecialchars($mountain['deskripsi'])) ?></p>
        
    </div>

    </section>

<section class="route-section">
    <h2>Jalur Pendakian</h2>

    <?php if (empty($routes)): ?>

        <p>Informasi jalur pendakian belum tersedia.</p>

    <?php else: ?>

        <?php foreach ($routes as $route): ?>

            <div class="route-card">
                <h3><?= htmlspecialchars($route['nama_via']) ?></h3>

                <p>
                    Basecamp:
                    <?= htmlspecialchars($route['lokasi_basecamp'] ?? '-') ?>
                </p>

                <p>
                    Kesulitan:
                    <?= htmlspecialchars($route['tingkat_kesulitan']) ?>
                </p>

                <p>
                    Estimasi:
                    <?= htmlspecialchars($route['estimasi_durasi'] ?? '-') ?>
                </p>

                <p>
                    Persyaratan:
                    <?= htmlspecialchars($route['persyaratan'] ?? '-') ?>
               </p>
            </div>

        <?php endforeach; ?>

    <?php endif; ?>
</section>

<?php else: ?>

    <h2>Gunung tidak ditemukan.</h2>
    <a href="index.php">Kembali ke Beranda</a>

<?php endif; ?>
    </main>

</body>
</html>