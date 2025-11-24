<?php
include("../../koneksi.php");
$nama = $_POST['nama'];
$kepala = $_POST['kepala'];


$tambah = $conn->query("INSERT INTO `fakultas`(`nama`, `id_dekan`)
 VALUES ('$nama','$kepala')");
if ($tambah) {
    echo "berhasil";
}
