
<?php
require_once "admin-auth.php";
require_once "config.php";
require_once "csrf.php";

$db = new Database();
$pesan = "";

// PROSES HAPUS KOMENTAR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_komentar'])) {

    verifyCSRF();

    $id = filter_input(INPUT_POST, 'komentar_id', FILTER_VALIDATE_INT);

    if ($id) {
        $komentar = $db->get("comments", ["id" => $id]);

        if ($komentar) {
            $db->del("comments", ["id" => $id]);
            $pesan = "Komentar berhasil dihapus.";
        } else {
            $pesan = "Komentar tidak ditemukan.";
        }
    } else {
        $pesan = "ID komentar tidak valid.";
    }
}

// AMBIL DATA KOMENTAR
$komentarList = $db->sql("
    SELECT
        comments.*,
        users.nama AS nama_pengguna,
        posts.judul AS judul_postingan
    FROM comments
    JOIN users ON comments.user_id = users.id
    JOIN posts ON comments.post_id = posts.id
    ORDER BY comments.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Komentar - HikeMate</title>
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body>

    <h1>Kelola Komentar HikeMate</h1>

    <a href="admin.php">Kembali ke Dashboard</a>

    <?php if (!empty($pesan)): ?>
        <p><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <hr>

    <h2>Daftar Komentar</h2>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Pengguna</th>
                <th>Postingan</th>
                <th>Isi Komentar</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($komentarList as $komentar): ?>
                <tr>
                    <td><?= (int) $komentar['id']; ?></td>

                    <td>
                        <?= htmlspecialchars($komentar['nama_pengguna'], ENT_QUOTES, 'UTF-8'); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($komentar['judul_postingan'], ENT_QUOTES, 'UTF-8'); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($komentar['isi_komentar'], ENT_QUOTES, 'UTF-8'); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($komentar['created_at'], ENT_QUOTES, 'UTF-8'); ?>
                    </td>

                    <td>
                        <form method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus komentar ini?')">

                            <input type="hidden" name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

                            <input type="hidden" name="komentar_id"
                                value="<?= (int) $komentar['id']; ?>">

                            <button type="submit" name="hapus_komentar">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($komentarList)): ?>
                <tr>
                    <td colspan="6">Belum ada komentar.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
