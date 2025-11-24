<?php
include("../../koneksi.php");

// Cek apakah request-nya POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $fakultas = $_POST['fakultas'];
    $akreditasi = $_POST['akreditasi'];
    $nomor = $_POST['nomor'];
    $jenis = $_POST['jenis'];
    $gelar = $_POST['gelar'];
    $keterangan = $_POST['keterangan'];



    // Query update tanpa mengubah password
    $query = "UPDATE prodi SET 
                    nama='$nama', 
                    fakultas='$fakultas',
                    jenis='$jenis',
                    gelar='$gelar',
                    keterangan='$keterangan',
                    akreditasi='$akreditasi',
                    nomor='$nomor'
                  WHERE id_prodi='$id'";


    // Eksekusi query
    if ($conn->query($query) === TRUE) {
        echo "success";
    } else {
        echo "Gagal update: " . $conn->error;
    }
} else {
    echo "Metode tidak valid.";
}
