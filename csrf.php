
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function verifyCSRF() {

    if (
        !isset($_POST['csrf_token']) ||
        !isset($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die("Permintaan tidak valid. Silakan kembali dan coba lagi.");
    }

}
