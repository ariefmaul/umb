<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
include 'koneksi.php';

// Tambah kategori
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_kategori'];
    $query = mysqli_query($conn, "INSERT INTO categories (name) VALUES ('$nama')");

    if ($query) {
        header("Location: kategori.php");
    } else {
        echo "<script>alert('Gagal menambahkan kategori');window.location='kategori.php';</script>";
    }
}

// Hapus kategori
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $query = mysqli_query($conn, "DELETE FROM categories WHERE id=$id");

    if ($query) {
        header("Location: kategori.php");
    } else {
        echo "<script>alert('Gagal menghapus kategori');window.location='kategori.php';</script>";
    }
}
?>