<?php
session_start();
include 'koneksi.php';

// Pastikan hanya admin yang bisa akses halaman ini
if (!isset($_SESSION['tipe']) || $_SESSION['tipe'] !== 'Admin') {
    echo "Akses ditolak. Halaman ini hanya untuk Admin.";
    exit;
}

echo "<h3>Proses Hashing Password Pengguna</h3>";

$query = mysqli_query($conn, "SELECT id, username, password FROM users");
$jumlah = 0;

while ($row = mysqli_fetch_assoc($query)) {
    $id = $row['id'];
    $username = $row['username'];
    $plain = $row['password'];

    // Jika belum di-hash (biasanya tidak diawali dengan $2y$)
    if (strpos($plain, '$2y$') !== 0) {
        $hash = password_hash($plain, PASSWORD_DEFAULT);
        $update = mysqli_query($conn, "UPDATE users SET password='$hash' WHERE id=$id");

        if ($update) {
            echo "✅ Password user <b>$username</b> berhasil di-hash.<br>";
            $jumlah++;
        } else {
            echo "❌ Gagal update untuk user <b>$username</b>.<br>";
        }
    } else {
        echo "🔒 Password user <b>$username</b> sudah di-hash, dilewati.<br>";
    }
}

echo "<br><b>Hashing selesai.</b> Total password yang diubah: $jumlah.";
