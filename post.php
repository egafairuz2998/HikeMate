
<?php
require_once "auth.php";
require_once "config.php";
require_once "csrf.php";

$db = new Database();
$mountains = $db->show("mountains");

if (isset($_POST['kirim'])) {

    verifyCSRF();

    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $tipePost = $_POST['tipe_post'] ?? '';
    $mountainId = $_POST['mountain_id'] ?? '';

    $tanggalPendakian = !empty($_POST['tanggal_pendakian'])
        ? $_POST['tanggal_pendakian']
        : null;

    $userId = $_SESSION['user_id'];

    if (empty($judul) || empty($isi)) {
        echo "Judul dan isi postingan wajib diisi!";
    } elseif (
        !in_array($tipePost, ['Komunitas', 'Cari Teman'], true) ||
        !ctype_digit((string) $mountainId) ||
        !$db->get("mountains", ["id" => (int) $mountainId])
    ) {
        echo "Data postingan tidak valid!";
    } else {

        $hasil = $db->insert("posts", [
            "user_id" => $userId,
            "mountain_id" => (int) $mountainId,
            "tipe_post" => $tipePost,
            "judul" => $judul,
            "isi" => $isi,
            "tanggal_pendakian" => $tanggalPendakian
        ]);

        if ($hasil == 1) {
            echo "Postingan berhasil disimpan!";
        } else {
            echo "Postingan gagal disimpan!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Postingan - HikeMate</title>
</head>
<body>

    <h2>Buat Postingan Komunitas</h2>

    <form method="POST" action="">

        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

        <label>Judul Postingan</label>
        <input type="text" name="judul" required>

        <br><br>

        <label>Tipe Postingan</label>
        <select name="tipe_post" required>
            <option value="">Pilih Tipe Postingan</option>
            <option value="Komunitas">Komunitas</option>
            <option value="Cari Teman">Cari Teman</option>
        </select>

        <br><br>

        <label>Isi Postingan</label>
        <textarea name="isi" required></textarea>

        <br><br>

        <label>Pilih Gunung</label>
        <select name="mountain_id" required>
            <option value="">Pilih Gunung</option>

            <?php foreach ($mountains as $mountain): ?>
                <option value="<?= $mountain['id'] ?>">
                    <?= htmlspecialchars($mountain['nama_gunung']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <br><br>

        <label>Tanggal Pendakian</label>
        <input type="date" name="tanggal_pendakian">

        <br><br>

        <button type="submit" name="kirim">
            Kirim Postingan
        </button>

        <a href="community.php">Kembali ke Community</a>

    </form>

</body>
</html>
