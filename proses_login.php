<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($query);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['login'] = true;
    $_SESSION['username'] = $user['username'];
    $_SESSION['tipe'] = $user['level'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['id'] = $user['jabatan'];
    $_SESSION['user_id'] = $user['id'];


    switch ($user['level']) {
        case 'Admin':
            header("Location: admin/index.php?page=dashboard");
            # code...
            break;
        case 'Arsip' || 'Dekan':
            header("Location: index.php?page=dashboard");
            // header("Location: index.php?page=dashboard");
            // echo "anda berhasil login";
            # code...
            break;
        case 'Keuangan':
            header("Location: laporan_keuangan/dashboard.php");
            break;
    }
} else {
    header('location:login.php?ket=gagal');
}
