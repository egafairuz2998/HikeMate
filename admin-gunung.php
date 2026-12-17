
<?php
require_once "admin-auth.php";
require_once "config.php";
require_once "csrf.php";

$db = new Database();

$pesan = "";

// PROSES TAMBAH DAN EDIT GUNUNG
if (isset($_POST['simpan'])) {

    // Verifikasi keamanan formulir
    verifyCSRF();

    $id = $_POST['id'] ?? '';
    $nama = trim($_POST['nama_gunung'] ?? '');
    $lokasi = trim($_POST['lokasi'] ?? '');
    $ketinggian = $_POST['ketinggian'] ?? '';
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if (
        $nama === '' ||
        $lokasi === '' ||
        !ctype_digit((string) $ketinggian) ||
        (int) $ketinggian <= 0
    ) {
        $pesan = "Data gunung belum valid.";
    } else {

        $data = [
            "nama_gunung" => $nama,
            "lokasi" => $lokasi,
            "ketinggian" => (int) $ketinggian,
            "deskripsi" => $deskripsi
        ];

        // MEMPROSES UPLOAD GAMBAR
        $gambarBaru = null;

        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
                $pesan = "Upload gambar gagal.";

            } elseif ($_FILES['gambar']['size'] > 5 * 1024 * 1024) {
                $pesan = "Ukuran gambar maksimal 5 MB.";

            } else {

                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $_FILES['gambar']['tmp_name']);
                finfo_close($finfo);

                $tipeGambar = [
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                    "image/webp" => "webp"
                ];

                if (!isset($tipeGambar[$mime])) {
                    $pesan = "Format gambar harus JPG, PNG, atau WEBP.";

                } else {

                    $folder = __DIR__ . "/asset/images/";

                    if (!is_dir($folder)) {
                        mkdir($folder, 0755, true);
                    }

                    $namaFile = "gunung_" . bin2hex(random_bytes(8))
                        . "." . $tipeGambar[$mime];

                    $tujuan = $folder . $namaFile;

                    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $tujuan)) {
                        $gambarBaru = "asset/images/" . $namaFile;
                    } else {
                        $pesan = "Gambar gagal disimpan ke folder.";
                    }
                }
            }
        }

        if ($pesan === "") {

            if ($id !== '') {
                $id = filter_var($id, FILTER_VALIDATE_INT);

                if (!$id || $id <= 0) {
                    $pesan = "ID gunung tidak valid.";
                } else {

                    // Jika tidak upload gambar baru, gambar lama tetap digunakan.
                    if ($gambarBaru !== null) {
                        $data["gambar"] = $gambarBaru;
                    }

                    $hasil = $db->save("mountains", $data, ["id" => $id]);

                    $pesan = $hasil
                        ? "Data gunung berhasil diperbarui."
                        : "Gagal memperbarui data.";
                }

            } else {

                $data["gambar"] = $gambarBaru;

                $hasil = $db->insert("mountains", $data);

                $pesan = $hasil
                    ? "Gunung berhasil ditambahkan."
                    : "Gagal menambahkan gunung.";
            }
        }
    }
}

// PROSES HAPUS GUNUNG
if (isset($_POST['hapus'])) {

    verifyCSRF();

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($id && $id > 0) {
        try {
            $db->del("mountains", ["id" => $id]);
            $pesan = "Data gunung berhasil dihapus.";
        } catch (PDOException $e) {
            $pesan = "Gunung tidak dapat dihapus karena masih digunakan oleh data lain.";
        }
    } else {
        $pesan = "ID gunung tidak valid.";
    }
}

// MENGAMBIL DATA GUNUNG UNTUK DIEDIT
$edit = null;

if (isset($_GET['edit'])) {
    $editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);

    if ($editId) {
        $edit = $db->get("mountains", ["id" => $editId]);
    }
}

// MENGAMBIL SELURUH DATA GUNUNG
$mountains = $db->show("mountains");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Gunung - Admin HikeMate</title>
</head>
<body>

    <h1>Kelola Data Gunung</h1>

    <a href="admin.php">Kembali ke Dashboard</a>

    <?php if ($pesan !== ''): ?>
        <p><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <hr>

    <h2><?= $edit ? 'Edit Gunung' : 'Tambah Gunung' ?></h2>

    <form method="POST" enctype="multipart/form-data">

        <!-- CSRF TOKEN -->
        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

        <input type="hidden" name="id"
            value="<?= htmlspecialchars($edit['id'] ?? '') ?>">

        <label>Nama Gunung</label><br>
        <input type="text" name="nama_gunung"
            value="<?= htmlspecialchars($edit['nama_gunung'] ?? '') ?>" required>

        <br><br>

        <label>Lokasi</label><br>
        <input type="text" name="lokasi"
            value="<?= htmlspecialchars($edit['lokasi'] ?? '') ?>" required>

        <br><br>

        <label>Ketinggian (mdpl)</label><br>
        <input type="number" name="ketinggian"
            value="<?= htmlspecialchars($edit['ketinggian'] ?? '') ?>" required>

        <br><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi"><?= htmlspecialchars($edit['deskripsi'] ?? '') ?></textarea>

        <br><br>

        <label>Upload Gambar Gunung</label><br>
        <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">

        <p>Format JPG, PNG, WEBP. Maksimal 5 MB.</p>

        <?php if (!empty($edit['gambar'])): ?>
            <p>Gambar saat ini:</p>
            <img src="<?= htmlspecialchars($edit['gambar'], ENT_QUOTES, 'UTF-8') ?>"
                alt="Gambar gunung saat ini" width="150">
        <?php endif; ?>

        <br><br>

        <button type="submit" name="simpan">
            <?= $edit ? 'Simpan Perubahan' : 'Tambah Gunung' ?>
        </button>

        <?php if ($edit): ?>
            <a href="admin-gunung.php">Batal Edit</a>
        <?php endif; ?>

    </form>

    <hr>

    <h2>Daftar Gunung</h2>

    <table border="1" cellpadding="8">
        <tr>
            <th>Nama Gunung</th>
            <th>Lokasi</th>
            <th>Ketinggian</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($mountains as $mountain): ?>
            <tr>
                <td><?= htmlspecialchars($mountain['nama_gunung']) ?></td>
                <td><?= htmlspecialchars($mountain['lokasi']) ?></td>
                <td><?= htmlspecialchars($mountain['ketinggian']) ?> mdpl</td>
                <td>
                    <a href="admin-gunung.php?edit=<?= (int) $mountain['id'] ?>">
                        Edit
                    </a>

                    <form method="POST" style="display:inline"
                        onsubmit="return confirm('Yakin ingin menghapus gunung ini?')">

                        <input type="hidden" name="csrf_token"
                            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                        <input type="hidden" name="id"
                            value="<?= (int) $mountain['id'] ?>">

                        <button type="submit" name="hapus">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>
