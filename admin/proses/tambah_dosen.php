<?php
include("../../koneksi.php");
$nama = $_POST['nama'];
$nipt = $_POST['nipt'];

$tambah = $conn->query("INSERT INTO `pegawai`(`nama`, `nomor`)
 VALUES ('$nama','$nipt')");
if ($tambah) {
    echo "berhasil";
}
