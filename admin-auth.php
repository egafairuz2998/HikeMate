
<?php
require_once "auth.php";

// Memeriksa apakah pengguna memiliki role admin.
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}
?>
