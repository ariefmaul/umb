<?php
session_start();
include("../koneksi.php");
$username = $_POST['nama'];
$password = $_POST['password'];
$query = $conn->query("SELECT * FROM users WHERE username = '$username'");
$user = $query->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['login'] = true;
    $_SESSION['user_id'] = $user['id'];
    echo "berhasil";
} else {
    echo "gagal";
}
