
<?php
require_once "auth.php";
require_once "config.php";
require_once "csrf.php";

$db = new Database();

// Hanya menerima permintaan POST dari tombol hapus.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['hapus'])) {
    header("Location: community.php");
    exit;
}

// Memverifikasi CSRF Token.
verifyCSRF();

// Memvalidasi ID postingan.
$postId = filter_input(INPUT_POST, 'post_id', FILTER_VALIDATE_INT);

if (!$postId) {
    header("Location: community.php");
    exit;
}

// Memeriksa apakah postingan milik pengguna yang login.
$post = $db->get("posts", [
    "id" => $postId,
    "user_id" => $_SESSION['user_id']
]);

if (!$post) {
    header("Location: community.php");
    exit;
}

// Menghapus postingan.
$db->del("posts", [
    "id" => $postId,
    "user_id" => $_SESSION['user_id']
]);

header("Location: community.php");
exit;
?>
