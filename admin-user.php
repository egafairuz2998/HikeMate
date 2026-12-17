
<?php
require_once "admin-auth.php";
require_once "config.php";
require_once "csrf.php";

$db = new Database();
$pesan = "";

// PROSES UBAH ROLE
if (isset($_POST['ubah_role'])) {

    verifyCSRF();

    $id = (int) $_POST['user_id'];
    $role = $_POST['role'];

    $user = $db->get("users", ["id" => $id]);

    if (!$user) {
        $pesan = "Pengguna tidak ditemukan.";
    } elseif ($id === (int) $_SESSION['user_id']) {
        $pesan = "Role akun yang sedang digunakan tidak bisa diubah.";
    } elseif (!in_array($role, ['user', 'admin'])) {
        $pesan = "Role tidak valid.";
    } elseif (
        $user['role'] === 'admin' &&
        $role === 'user' &&
        $db->countWhere("users", ["role" => "admin"]) <= 1
    ) {
        $pesan = "Tidak bisa mengubah role admin terakhir.";
    } else {
        $db->save("users", ["role" => $role], ["id" => $id]);
        $pesan = "Role pengguna berhasil diperbarui.";
    }
}

// PROSES HAPUS PENGGUNA
if (isset($_POST['hapus_user'])) {

    verifyCSRF();

    $id = (int) $_POST['user_id'];
    $user = $db->get("users", ["id" => $id]);

    if (!$user) {
        $pesan = "Pengguna tidak ditemukan.";
    } elseif ($id === (int) $_SESSION['user_id']) {
        $pesan = "Akun admin yang sedang login tidak bisa dihapus.";
    } elseif (
        $user['role'] === 'admin' &&
        $db->countWhere("users", ["role" => "admin"]) <= 1
    ) {
        $pesan = "Tidak bisa menghapus admin terakhir.";
    } elseif (
        $db->countWhere("posts", ["user_id" => $id]) > 0 ||
        $db->countWhere("comments", ["user_id" => $id]) > 0
    ) {
        $pesan = "Pengguna masih memiliki postingan atau komentar. Akun tidak bisa dihapus.";
    } else {
        $db->del("users", ["id" => $id]);
        $pesan = "Pengguna berhasil dihapus.";
    }
}

// AMBIL DATA PENGGUNA
$users = $db->show("users");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna - HikeMate</title>
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body>

    <h1>Kelola Pengguna HikeMate</h1>

    <a href="admin.php">Kembali ke Dashboard</a>

    <?php if (!empty($pesan)): ?>
        <p><?= htmlspecialchars($pesan); ?></p>
    <?php endif; ?>

    <hr>

    <h2>Daftar Pengguna</h2>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Ubah Role</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>

                    <td>
                        <?= $user['id']; ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($user['nama']); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($user['email']); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($user['role']); ?>
                    </td>

                    <!-- FORM UBAH ROLE -->
                    <td>
                        <?php if ((int) $user['id'] !== (int) $_SESSION['user_id']): ?>

                            <form method="POST">

                                <input type="hidden" name="csrf_token"
                                    value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>">

                                <input type="hidden" name="user_id"
                                    value="<?= $user['id']; ?>">

                                <select name="role">
                                    <option value="user"
                                        <?= $user['role'] === 'user' ? 'selected' : ''; ?>>
                                        User
                                    </option>

                                    <option value="admin"
                                        <?= $user['role'] === 'admin' ? 'selected' : ''; ?>>
                                        Admin
                                    </option>
                                </select>

                                <button type="submit" name="ubah_role">
                                    Simpan
                                </button>

                            </form>

                        <?php else: ?>
                            Akun Anda
                        <?php endif; ?>
                    </td>

                    <!-- FORM HAPUS PENGGUNA -->
                    <td>
                        <?php if ((int) $user['id'] !== (int) $_SESSION['user_id']): ?>

                            <form method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">

                                <input type="hidden" name="csrf_token"
                                    value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>">

                                <input type="hidden" name="user_id"
                                    value="<?= $user['id']; ?>">

                                <button type="submit" name="hapus_user">
                                    Hapus
                                </button>

                            </form>

                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>

                </tr>
            <?php endforeach; ?>

            <?php if (empty($users)): ?>
                <tr>
                    <td colspan="6">Belum ada pengguna.</td>
                </tr>
            <?php endif; ?>

        </tbody>
    </table>

</body>
</html>
