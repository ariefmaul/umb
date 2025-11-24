<?php
include("../../koneksi.php");
$nama = $_POST['nama'];
$fakultas = $_POST['fakultas'];
$akreditasi = $_POST['akreditasi'];
$nomor = $_POST['nomor'];
$jenis = $_POST['jenis'];
$gelar = $_POST['gelar'];
$keterangan = $_POST['keterangan'];

$tambah = $conn->query("INSERT INTO `prodi`(`nama`, `fakultas`, `akreditasi`,`nomor`,`jenis`,`gelar`,`keterangan`)
 VALUES ('$nama','$fakultas','$akreditasi','$nomor','$jenis','$gelar','$keterangan')");
if ($tambah) {
    echo "berhasil";
}
