<?php
$nim = $_POST['nim'];
include '../../koneksi.php'; // sesuaikan path koneksi
$hapus = $conn->query("DELETE FROM transkip WHERE nim = '$nim'");
if ($hapus && $conn->affected_rows > 0) {
    echo "sukses";
} else {
    echo "gagal";
}
