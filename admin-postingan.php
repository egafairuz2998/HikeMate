
<?php
require_once "admin-auth.php";
require_once "config.php";
require_once "csrf.php";

$db = new Database();

$pesan = "";

// PROSES HAPUS POSTINGAN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {

    // Memeriksa token keamanan
    verifyCSRF();

    $id = filter_input(INPUT_POST, 'post_id', FILTER_VALIDATE_INT);

    if ($id) {
        $post = $db->get("posts", ["id" => $id]);

        if ($post) {
            try {
                // Hapus komentar yang terkait terlebih dahulu.
                $db->del("comments", ["post_id" => $id]);

                // Kemudian hapus postingan.
                $db->del("posts", ["id" => $id]);

                $pesan = "Postingan berhasil dihapus.";
            } catch (PDOException $e) {
                $pesan = "Postingan gagal dihapus.";
            }
        } else {
            $pesan = "Postingan tidak ditemukan.";
        }
    } else {
        $pesan = "ID postingan tidak valid.";
    }
}

// MENGAMBIL SELURUH POSTINGAN
$posts = $db->sql("
    SELECT posts.*, users.nama AS nama_pengguna,
           mountains.nama_gunung
    FROM posts
    INNER JOIN users ON posts.user_id = users.id
    LEFT JOIN mountains ON posts.mountain_id = mountains.id
    ORDER BY posts.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Postingan - HikeMate</title>
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body>

    <h1>Kelola Postingan</h1>

    <a href="admin.php">Kembali ke Dashboard</a>

    <?php if ($pesan !== ''): ?>
        <p><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <hr>

    <h2>Daftar Postingan</h2>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Pengguna</th>
                <th>Gunung</th>
                <th>Tipe</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($posts as $post): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($post['judul']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($post['nama_pengguna']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($post['nama_gunung'] ?? '-') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($post['tipe_post']) ?>
                    </td>

                    <td>
                        <form method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus postingan ini?')">

                            <!-- Token keamanan CSRF -->
                            <input type="hidden" name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>">

                            <input type="hidden" name="post_id"
                                value="<?= (int) $post['id'] ?>">

                            <button type="submit" name="hapus">
                                Hapus
                            </button>

                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($posts)): ?>
                <tr>
                    <td colspan="5">Belum ada postingan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
