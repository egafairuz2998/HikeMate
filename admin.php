
<?php
require_once "admin-auth.php";
require_once "config.php";

$db = new Database();

$totalGunung = $db->countWhere("mountains", []);
$totalUser = $db->countWhere("users", []);
$totalPostingan = $db->countWhere("posts", []);
?>



<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - HikeMate</title>
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body>

    <h1>Dashboard Admin HikeMate</h1>
    <p>Selamat datang, <?= htmlspecialchars($_SESSION['nama']); ?>!</p>

    <h3>Total Gunung: <?= $totalGunung; ?></h3>
    <h3>Total Pengguna: <?= $totalUser; ?></h3>
    <h3>Total Postingan: <?= $totalPostingan; ?></h3>

        <hr>

    <h2>Manajemen Website</h2>

    <a href="admin-gunung.php">Kelola Data Gunung</a>
    <br><br>

    <a href="admin-postingan.php">Kelola Postingan</a>
    <br><br>

    <a href="admin-user.php">Kelola Pengguna</a>
    <br><br>

    <a href="admin-komentar.php">Kelola Komentar</a>
    <br><br>

    <hr>

    <a href="index.php">Kembali ke Website</a>
    <br><br>

    <form action="logout.php" method="POST">
        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

        <button type="submit">Logout</button>
    </form>

</body>
</html>