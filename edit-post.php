
<?php
require_once "auth.php";
require_once "config.php";
require_once "csrf.php";

$db = new Database();

// Mengambil ID postingan dari URL.
$postId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$postId) {
    header("Location: community.php");
    exit;
}

// Mengambil data postingan.
$post = $db->get("posts", ["id" => $postId]);

// Memastikan postingan tersedia dan milik pengguna yang login.
if (!$post || (int) $post['user_id'] !== (int) $_SESSION['user_id']) {
    header("Location: community.php");
    exit;
}

// Mengambil daftar gunung.
$mountains = $db->show("mountains");

// Memproses perubahan postingan.
if (isset($_POST['simpan'])) {

    verifyCSRF();

    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $tipePost = $_POST['tipe_post'] ?? '';
    $mountainId = $_POST['mountain_id'] ?? '';
    $tanggalPendakian = !empty($_POST['tanggal_pendakian'])
        ? $_POST['tanggal_pendakian']
        : null;

    $tipeValid = ['Komunitas', 'Cari Teman'];

    if (
        $judul === '' ||
        $isi === '' ||
        !in_array($tipePost, $tipeValid, true) ||
        !ctype_digit((string) $mountainId) ||
        !$db->get("mountains", ["id" => (int) $mountainId])
    ) {
        $pesan = "Data postingan tidak valid atau belum lengkap.";
    } else {

        $hasil = $db->save("posts", [
            "judul" => $judul,
            "isi" => $isi,
            "tipe_post" => $tipePost,
            "mountain_id" => (int) $mountainId,
            "tanggal_pendakian" => $tanggalPendakian
        ], [
            "id" => $postId,
            "user_id" => $_SESSION['user_id']
        ]);

        if ($hasil == 1) {
            header("Location: community.php#post-" . $postId);
            exit;
        } else {
            $pesan = "Postingan gagal diperbarui.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Postingan - HikeMate</title>
</head>
<body>

    <h2>Edit Postingan</h2>

    <?php if (isset($pesan)): ?>
        <p><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

        <label>Judul Postingan</label>
        <input type="text" name="judul"
            value="<?= htmlspecialchars($post['judul'], ENT_QUOTES, 'UTF-8') ?>"
            required>

        <br><br>

        <label>Tipe Postingan</label>
        <select name="tipe_post" required>
            <option value="Komunitas"
                <?= $post['tipe_post'] === 'Komunitas' ? 'selected' : '' ?>>
                Komunitas
            </option>

            <option value="Cari Teman"
                <?= $post['tipe_post'] === 'Cari Teman' ? 'selected' : '' ?>>
                Cari Teman
            </option>
        </select>

        <br><br>

        <label>Isi Postingan</label>
        <textarea name="isi" required><?= htmlspecialchars($post['isi'], ENT_QUOTES, 'UTF-8') ?></textarea>

        <br><br>

        <label>Pilih Gunung</label>
        <select name="mountain_id" required>
            <?php foreach ($mountains as $mountain): ?>
                <option value="<?= $mountain['id'] ?>"
                    <?= (int) $post['mountain_id'] === (int) $mountain['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($mountain['nama_gunung'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br><br>

        <label>Tanggal Pendakian</label>
        <input type="date" name="tanggal_pendakian"
            value="<?= htmlspecialchars($post['tanggal_pendakian'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

        <br><br>

        <button type="submit" name="simpan">Simpan Perubahan</button>

        <a href="community.php">Batal</a>

    </form>

</body>
</html>
