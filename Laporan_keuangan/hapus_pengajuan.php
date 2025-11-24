<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM pengajuan_anggaran WHERE id = '$id'";
    if (mysqli_query($conn, $query)) {
        header("Location: pengajuan.php");
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
} else {
    echo "ID tidak ditemukan.";
}
