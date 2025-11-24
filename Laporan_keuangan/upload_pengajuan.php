<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_ring = $_POST['kode_ring'];
    $bidang = $_POST['bidang'];
    $nama_kegiatan = $_POST['nama_kegiatan'];
    $tanggal = $_POST['tanggal'];
    $harga_satuan = $_POST['harga_satuan'];
    $jumlah = $_POST['jumlah'];
    $frekuensi = $_POST['frekuensi'];
    // $total = $_POST['total'];
    $keterangan = $_POST['keterangan'];
    $status = $_POST['status'];
    $total = $harga_satuan * $jumlah * $frekuensi;

    $query = "INSERT INTO pengajuan_anggaran 
    (kode_ring, bidang, nama_kegiatan, tanggal, harga_satuan, jumlah, frekuensi, total, keterangan, status) 
    VALUES 
    ('$kode_ring', '$bidang', '$nama_kegiatan', '$tanggal', '$harga_satuan', '$jumlah', '$frekuensi', '$total', '$keterangan', '$status')";

    if (mysqli_query($conn, $query)) {
        header("Location: pengajuan.php");
    } else {
        echo "Gagal menambahkan data: " . mysqli_error($conn);
    }
}
