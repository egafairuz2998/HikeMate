<?php
session_start();

require_once "csrf.php";

// Logout hanya boleh melalui POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Memverifikasi CSRF Token.
verifyCSRF();

// Menghapus seluruh data session.
$_SESSION = [];

// Menghapus cookie session.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Menghancurkan session.
session_destroy();

header("Location: index.php");
exit;
?>