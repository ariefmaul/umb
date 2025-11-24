<?php
include("../../koneksi.php");

// Cek apakah request-nya POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $kepala = $_POST['kepala'];




    // Query update tanpa mengubah password
    $query = "UPDATE fakultas SET 
                    nama='$nama', 
                    id_dekan='$kepala'
                  WHERE id_fakultas='$id'";


    // Eksekusi query
    if ($conn->query($query) === TRUE) {
        echo "success";
    } else {
        echo "Gagal update: " . $conn->error;
    }
} else {
    echo "Metode tidak valid.";
}
