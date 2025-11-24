<?php
include("../../koneksi.php");

// Cek apakah request-nya POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $nipt = $_POST['nipt'];



    // Query update tanpa mengubah password
    $query = "UPDATE pegawai SET 
                    nama='$nama', 
                    nomor='$nipt'
                  WHERE id_pegawai='$id'";


    // Eksekusi query
    if ($conn->query($query) === TRUE) {
        echo "success";
    } else {
        echo "Gagal update: " . $conn->error;
    }
} else {
    echo "Metode tidak valid.";
}
