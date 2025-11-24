<?php
include("../../koneksi.php");

$nama     = $_POST['nama'];
$jabatan  = $_POST['jabatan'];
$level    = $_POST['level'];
$username = $_POST['username'];
$password = $_POST['password'];

$hash = password_hash($password, PASSWORD_DEFAULT);

// Cek apakah semua variabel terisi
if (empty($nama) || empty($jabatan) || empty($level) || empty($username) || empty($password)) {
    echo "gagal: Data tidak lengkap";
    exit;
}

$query = "INSERT INTO users (nama, jabatan, level, username, password) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($query);

if (!$stmt) {
    echo "gagal: Prepare failed - " . $conn->error;
    exit;
}

$bind = $stmt->bind_param("sssss", $nama, $jabatan, $level, $username, $hash);
if (!$bind) {
    echo "gagal: Bind failed - " . $stmt->error;
    exit;
}

$exec = $stmt->execute();
if ($exec) {
    echo "berhasil";
} else {
    echo "gagal: Execute failed - " . $stmt->error;
}
