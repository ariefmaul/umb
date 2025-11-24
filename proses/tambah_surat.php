<?php
include("../koneksi.php");
session_start(); // penting agar $_SESSION['id'] bisa dipakai

// Ambil ID user dari session
$id_upload = $_SESSION['id'];

// Ambil data dari form
$filename = isset($_FILES['file']['name']) ? $_FILES['file']['name'] : '';
$nomor = $_POST['nomor'] ?? '';
$perihal = $_POST['perihal'] ?? '';
$kategori = $_POST['kategori'] ?? '';
$jenis = $_POST['jenis'] ?? '';
$tanggal = $_POST['tanggal'] ?? '';
$tanggal_tindak = $_POST['tanggal_tindak'] ?? '';
$disposisi = $_POST['disposisi'] ?? '';
$unit = $_POST['unit'] ?? '';
$status = $_POST['status'] ?? '';
$alasan = $_POST['alasan'] ?? ''; // ← Tambahan: ambil alasan jika ada

$target_dir = "../uploads/";
$target_file = $target_dir . basename($filename);

// Validasi & proses upload file
if (!empty($filename) && isset($_FILES['file']['tmp_name'])) {
    if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        echo 'Upload error: ' . $_FILES['file']['error'];
        exit;
    }
    $masuk = move_uploaded_file($_FILES['file']['tmp_name'], $target_file);
} else {
    $masuk = false;
}

// Simpan ke database
if ($masuk) {
    $query = "INSERT INTO `surat` (
        `filename`, `nomor`, `tanggal`, `jenis`, `ketegori`, `prihal`,
        `disposisi`, `unit`, `tanggal_tindak`, `status`, `alasan`, `id_upload`
    ) VALUES (
        '$filename', '$nomor', '$tanggal', '$jenis', '$kategori', '$perihal',
        '$disposisi', '$unit', '$tanggal_tindak', '$status', '$alasan', '$id_upload'
    )";

    if (mysqli_query($conn, $query)) {
        echo 'berhasil';
    } else {
        echo 'Query gagal: ' . mysqli_error($conn);
    }
} else {
    if (!empty($filename) && isset($_FILES['file']['error']) && $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        echo 'Upload error: ' . $_FILES['file']['error'];
    } else {
        echo 'gagal upload file atau file tidak dipilih';
    }
}
