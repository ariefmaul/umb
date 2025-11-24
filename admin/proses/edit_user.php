<?php
include("../../koneksi.php");

// Cek apakah request-nya POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $level = $_POST['level'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    // $password = password_hash($password1, PASSWORD_DEFAULT);
    // Validasi sederhana
    if ($id == "" || $nama == "" || $jabatan == "" || $level == "" || $username == "") {
        echo "Data tidak lengkap!";
        exit;
    }

    // Cek apakah password diisi (artinya ingin diganti)
    if (!empty($password)) {
        // Hash password baru
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Query update dengan password
        $query = "UPDATE users SET 
                    nama='$nama', 
                    jabatan='$jabatan', 
                    level='$level', 
                    username='$username', 
                    password='$hashed_password' 
                  WHERE id='$id'";
    } else {
        // Query update tanpa mengubah password
        $query = "UPDATE users SET 
                    nama='$nama', 
                    jabatan='$jabatan', 
                    level='$level', 
                    username='$username' 
                  WHERE id='$id'";
    }

    // Eksekusi query
    if ($conn->query($query) === TRUE) {
        echo "success";
    } else {
        echo "Gagal update: " . $conn->error;
    }
} else {
    echo "Metode tidak valid.";
}
