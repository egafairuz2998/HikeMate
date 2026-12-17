<?php
session_start();

// Memeriksa apakah pengguna sudah login.
if (!isset($_SESSION['user_id'])) {

    // Jika belum login, arahkan ke halaman login.
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>