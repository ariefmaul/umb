<?php
include 'koneksi.php';


$id = $_POST['edit_id'];
$kode_ring = $_POST['edit_kode_ring'];
$bidang = $_POST['edit_bidang'];
$nama_kegiatan = $_POST['edit_nama_kegiatan'];
$tanggal = $_POST['edit_tanggal'];
$harga_satuan = $_POST['edit_harga_satuan'];
$jumlah = $_POST['edit_jumlah'];
$frekuensi = $_POST['edit_frekuensi'];
// $total = $_POST['edit_total'];s
$keterangan = $_POST['edit_keterangan'];
$status = $_POST['edit_status'];
$total = $harga_satuan * $jumlah * $frekuensi;

$update = $conn->query("
UPDATE pengajuan_anggaran SET 
        kode_ring = '$kode_ring',
        bidang = '$bidang',
        nama_kegiatan = '$nama_kegiatan',
        tanggal = '$tanggal',
        harga_satuan = '$harga_satuan',
        jumlah = '$jumlah',
        frekuensi = '$frekuensi',
        total = '$total',
        keterangan = '$keterangan',
        status = '$status'
        WHERE id = $id ");


if ($update) {
    header("Location: pengajuan.php");
    // echo $update;
} else {
    echo "Gagal memperbarui data: " . mysqli_error($conn);
}
