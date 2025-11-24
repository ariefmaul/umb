<?php
include("../../koneksi.php");
$nama = $_POST['nama'];


$tambah = $conn->query("INSERT INTO `divisi`(`nama`)
 VALUES ('$nama')");
if ($tambah) {
    echo "sukses";
}