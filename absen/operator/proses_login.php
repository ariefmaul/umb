<?php
session_start();
include_once '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Cek user dengan jabatan SDM
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username=? AND jabatan='SDM' LIMIT 1");
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['operator_id'] = $user['id'];
        $_SESSION['operator_nama'] = $user['nama'];
        $_SESSION['operator_jabatan'] = $user['jabatan'];
        header('Location: operator_absen.php'); // ganti ke halaman dashboard operator
        exit;
    } else {
        $_SESSION['login_error'] = 'Username atau password salah, atau Anda tidak berhak mengakses.';
        header('Location: index.php');
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
