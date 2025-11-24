<?php
// error_reporting();
session_start();
include "../koneksi.php";

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$data = mysqli_fetch_assoc($query);

if ($data && password_verify($password, $data['password'])) {
    $_SESSION['user_id'] = $data['id'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['level'] = $data['level'];
    if ($data['level'] !== 'Keuangan') {
        echo "<script>
        alert('Login gagal! Andan Bukan Sebagai Keuangan Humas.');
        window.location.href = 'index.php';
    </script>";
        exit;
    }
    header("Location: dashboard.php");
    exit;
} else {
    echo "<script>
        alert('Login gagal! Username atau password salah.');
        window.location.href = 'index.php';
    </script>";
}
