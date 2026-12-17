<?php
require_once "config.php";

$db = new Database();

if (isset($_POST['daftar'])) {

    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $valid = true;

    // Validasi nama
    if (empty($nama)) {
        echo "Nama tidak boleh kosong";
        $valid = false;
    }

    // Validasi email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Format email tidak valid";
        $valid = false;
    }

    // Validasi password
    if (strlen($password) < 8) {
        echo "Password minimal 8 karakter";
        $valid = false;
    }

    // Cek email duplikat
    if ($valid) {
        $emailTerdaftar = $db->getWhere("users", [
            "email" => $email
        ]);

        if (!empty($emailTerdaftar)) {
            echo "Email sudah terdaftar";
            $valid = false;
        }
    }

    // Simpan akun
    if ($valid) {

        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $hasil = $db->insert("users", [
            "nama" => $nama,
            "email" => $email,
            "password" => $passwordHash
        ]);

        if ($hasil == 1) {
            echo "Registrasi berhasil!";
        } else {
            echo "Registrasi gagal!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - HikeMate</title>
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body>

    <section class="register-section">

        <h2>Buat Akun HikeMate</h2>
        <p>Gabung bersama komunitas pendaki!</p>

        <form method="POST" action="">

            <label>Nama Lengkap</label>
            <input type="text" name="nama" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" name="daftar">
                Daftar
            </button>

        </form>

        <p>Sudah punya akun? <a href="login.php">Login</a></p>

    </section>

</body>
</html>
