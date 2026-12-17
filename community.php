
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id']) && !isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once "config.php";
require_once "csrf.php";

$db = new Database();

// MENGIRIM KOMENTAR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_komentar'])) {

    verifyCSRF();

    $postId = filter_input(INPUT_POST, 'post_id', FILTER_VALIDATE_INT);
    $isiKomentar = trim($_POST['isi_komentar'] ?? '');

    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }

    if ($postId && $isiKomentar !== '') {

        $post = $db->get("posts", ["id" => $postId]);

        if ($post) {
            $db->insert("comments", [
                "post_id" => $postId,
                "user_id" => $_SESSION['user_id'],
                "isi_komentar" => $isiKomentar
            ]);
        }
    }

    header("Location: community.php#post-" . (int) $postId);
    exit;
}

// MENGAMBIL POSTINGAN BESERTA NAMA PENGGUNA DAN GUNUNG
$posts = $db->sql("
    SELECT posts.*, users.nama AS nama_pengguna,
           mountains.nama_gunung
    FROM posts
    INNER JOIN users ON posts.user_id = users.id
    LEFT JOIN mountains ON posts.mountain_id = mountains.id
    ORDER BY posts.created_at DESC
");

// MENGAMBIL KOMENTAR BESERTA NAMA PENGGUNA
$comments = $db->sql("
    SELECT comments.*, users.nama AS nama_pengguna
    FROM comments
    INNER JOIN users ON comments.user_id = users.id
    ORDER BY comments.created_at ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komunitas - HikeMate</title>
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <a href="index.php" class="logo">Hike<span>Mate.</span></a>

        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="explore.php">Explore</a>
            <a href="community.php" class="active">Community</a>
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

        <!-- COMMUNITY HERO -->
        <section class="community-hero">
            <div class="community-hero-content">
                <span class="community-hero-label">HIKEMATE COMMUNITY</span>

                <h1>Share Your Journey,<br>Meet More <span>Hikers.</span></h1>

                <p>
                    Bergabunglah dengan komunitas pendaki, berbagi pengalaman,
                    bertanya, dan temukan teman seperjalanan baru!
                </p>
            </div>
        </section>

        <!-- COMMUNITY CONTENT -->
        <section class="community-section">
            <div class="community-layout">

                <!-- DAFTAR POSTINGAN -->
                <div class="community-feed">

                    <div class="community-heading">
                        <div>
                            <span class="section-label">RUANG BERBAGI</span>
                            <h2>Komunitas HikeMate</h2>
                            <p>Bagikan cerita dan pengalaman pendakianmu.</p>
                        </div>

                        <span class="post-total">
                            <?= count($posts) ?> Postingan
                        </span>
                    </div>

                    <!-- TOMBOL BUAT POSTINGAN -->
                    <div class="community-create">
                        <div>
                            <h3>Apa yang ingin kamu bagikan hari ini?</h3>
                            <p>Ceritakan pengalaman atau rencanakan pendakianmu.</p>
                        </div>

                        <a href="<?= isset($_SESSION['user_id']) ? 'post.php' : 'login.php' ?>"
                           class="btn-primary">
                            + Buat Postingan
                        </a>
                    </div>

                    <!-- FEED POSTINGAN -->
                    <?php if (!empty($posts)): ?>

                        <?php foreach ($posts as $post): ?>

                            <article class="community-post" id="post-<?= (int) $post['id'] ?>">

                                <div class="post-author">
                                    <div class="post-avatar">
                                        <?= htmlspecialchars(strtoupper(substr($post['nama_pengguna'], 0, 1)), ENT_QUOTES, 'UTF-8') ?>
                                    </div>

                                    <div>
                                        <h3>
                                            <?= htmlspecialchars($post['nama_pengguna'], ENT_QUOTES, 'UTF-8') ?>
                                        </h3>

                                        <span>
                                            <?= htmlspecialchars($post['tipe_post'], ENT_QUOTES, 'UTF-8') ?>
                                            · <?= date('d M Y, H:i', strtotime($post['created_at'])) ?>
                                        </span>
                                    </div>
                                </div>

                                <!-- AKSI PEMILIK POSTINGAN -->
                                <?php if (
                                    isset($_SESSION['user_id']) &&
                                    (int) $_SESSION['user_id'] === (int) $post['user_id']
                                ): ?>

                                    <div class="post-actions">

                                        <a href="edit-post.php?id=<?= (int) $post['id'] ?>">
                                            Edit
                                        </a>

                                        <form action="delete-post.php" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus postingan ini?')">

                                            <input type="hidden" name="csrf_token"
                                                value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                                            <input type="hidden" name="post_id"
                                                value="<?= (int) $post['id'] ?>">

                                            <button type="submit" name="hapus">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                <?php endif; ?>

                                <!-- ISI POSTINGAN -->
                                <div class="post-content">
                                    <h2>
                                        <?= htmlspecialchars($post['judul'], ENT_QUOTES, 'UTF-8') ?>
                                    </h2>

                                    <?php if (!empty($post['nama_gunung'])): ?>
                                        <span class="post-mountain">
                                            ▲ <?= htmlspecialchars($post['nama_gunung'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    <?php endif; ?>

                                    <p>
                                        <?= nl2br(htmlspecialchars($post['isi'], ENT_QUOTES, 'UTF-8')) ?>
                                    </p>
                                </div>

                                <!-- KOMENTAR -->
                                <div class="post-comments">
                                    <h4>Komentar</h4>

                                    <?php
                                    $postComments = array_filter($comments, function ($comment) use ($post) {
                                        return (int) $comment['post_id'] === (int) $post['id'];
                                    });
                                    ?>

                                    <?php if (!empty($postComments)): ?>

                                        <?php foreach ($postComments as $comment): ?>

                                            <div class="comment-item">
                                                <strong>
                                                    <?= htmlspecialchars($comment['nama_pengguna'], ENT_QUOTES, 'UTF-8') ?>
                                                </strong>

                                                <p>
                                                    <?= nl2br(htmlspecialchars($comment['isi_komentar'], ENT_QUOTES, 'UTF-8')) ?>
                                                </p>
                                            </div>

                                        <?php endforeach; ?>

                                    <?php else: ?>

                                        <p class="no-comment">
                                            Belum ada komentar. Jadilah yang pertama!
                                        </p>

                                    <?php endif; ?>

                                    <!-- FORM KIRIM KOMENTAR -->
                                    <?php if (isset($_SESSION['user_id'])): ?>

                                        <form action="community.php#post-<?= (int) $post['id'] ?>"
                                              method="POST" class="comment-form">

                                            <input type="hidden" name="csrf_token"
                                                value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                                            <input type="hidden" name="post_id"
                                                value="<?= (int) $post['id'] ?>">

                                            <input type="text" name="isi_komentar"
                                                placeholder="Tulis komentar..." required>

                                            <button type="submit" name="kirim_komentar">
                                                Kirim
                                            </button>

                                        </form>

                                    <?php else: ?>

                                        <p class="comment-login">
                                            <a href="login.php">Login</a> untuk ikut berkomentar.
                                        </p>

                                    <?php endif; ?>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="community-empty">
                            <h3>Belum ada postingan.</h3>
                            <p>Jadilah orang pertama yang berbagi cerita di HikeMate!</p>
                        </div>

                    <?php endif; ?>

                </div>

                <!-- SIDEBAR KOMUNITAS -->
                <aside class="community-sidebar">

                    <div class="community-info-card">
                        <span class="section-label">TENTANG KAMI</span>

                        <h2>Komunitas HikeMate</h2>

                        <p>
                            Tempat bagi para pendaki untuk berbagi cerita,
                            bertanya, dan saling membantu dalam setiap perjalanan.
                        </p>

                        <a href="<?= isset($_SESSION['user_id']) ? 'post.php' : 'register.php' ?>"
                           class="btn-primary">
                            Gabung Komunitas
                        </a>
                    </div>

                    <div class="community-info-card community-guideline">
                        <h3>Berbagi dengan Bijak</h3>

                        <p>
                            Gunakan komunitas untuk berbagi informasi yang bermanfaat,
                            menghargai sesama pendaki, dan menjaga sopan santun.
                        </p>
                    </div>

                </aside>

            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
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
