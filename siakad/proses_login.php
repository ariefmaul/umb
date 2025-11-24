<?php
session_start();
include '../koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($query);

if ($user && password_verify($password, $user['password'])) {
    // Cek apakah user punya hak akses yang diizinkan
    $bolehMasuk = false;
    $statusLogin = '';

    if ($user['jabatan'] === 'Akademik') {
        $bolehMasuk = true;
        $statusLogin = 'Akademik';
    } elseif ($user['level'] === 'Dekan') {
        $bolehMasuk = true;
        $statusLogin = 'Dekan';
    }

    if ($bolehMasuk) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $user['username'];
        $_SESSION['tipe'] = $user['level'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['id'] = $user['jabatan'];
        $_SESSION['user_id'] = $user['id'];

        header("Location: index.php");
        // echo "Login berhasil sebagai $statusLogin";
    } else {
        header('Location: login.php?ket=gagal');
    }
} else {
    header('Location: login.php?ket=gagal');
}
