<?php
session_start();

require_once "config.php";

$db = new Database();

if (isset($_POST['masuk'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $dataUser = $db->get("users", [
    "email" => $email
]);
    
    if (empty($dataUser)) {
    echo "Email atau password salah";

} else if (!password_verify($password, $dataUser['password'])) {
    echo "Email atau password salah";

} else {

   $_SESSION['user_id'] = $dataUser['id'];
$_SESSION['nama'] = $dataUser['nama'];
$_SESSION['role'] = $dataUser['role'];

if ($dataUser['role'] === 'admin') {
    header("Location: admin.php");
} else {
    header("Location: index.php");
}

exit;

}
}


?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HikeMate</title>
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body>

    <section class="login-section">

        <h2>Masuk ke HikeMate</h2>
        <p>Selamat datang kembali!</p>

        <form method="POST" action="">

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" name="masuk">
                Login
            </button>

        </form>

        <p>Belum punya akun? <a href="register.php">Daftar</a></p>

    </section>

</body>
</html>