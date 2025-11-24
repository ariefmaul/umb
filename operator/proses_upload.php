<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

include '../koneksi.php';

// Ambil semua field dari form
$title = $_POST['title'];
$category_id = $_POST['category_id'];
$region = isset($_POST['region']) ? $_POST['region'] : '';
$bidang = isset($_POST['bidang']) ? $_POST['bidang'] : '';
$bidang_lain = isset($_POST['bidang_lain']) ? $_POST['bidang_lain'] : '';
$no_kerjasama = isset($_POST['no_kerjasama']) ? $_POST['no_kerjasama'] : '';
$jenis = isset($_POST['jenis']) ? $_POST['jenis'] : '';
$mitra = isset($_POST['mitra']) ? $_POST['mitra'] : '';
$fakultas = isset($_POST['fakultas']) ? $_POST['fakultas'] : '';
$subtansi = isset($_POST['subtansi']) ? $_POST['subtansi'] : '';
$tanggal_ttd = isset($_POST['tanggal_ttd']) ? $_POST['tanggal_ttd'] : null;
$tanggal_berakhir = isset($_POST['tanggal_berakhir']) ? $_POST['tanggal_berakhir'] : null;

// Jika bidang lain diisi, gunakan itu
if ($bidang === 'lainnya' && !empty($bidang_lain)) {
    $bidang = $bidang_lain;
}

$allowed_ext = ['pdf', 'docx', 'xlsx'];
$max_size = 5 * 1024 * 1024; // 5MB

$file = $_FILES['file'];
$filename = $file['name'];
$filesize = $file['size'];
$tmp = $file['tmp_name'];

$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

if (!in_array($ext, $allowed_ext)) {
    echo "<script>alert('Format file tidak diizinkan. Hanya PDF, DOCX, XLSX.');window.location='arsip_kerjasama.php';</script>";
    exit;
}

if ($filesize > $max_size) {
    echo "<script>alert('Ukuran file maksimal 5MB.');window.location='arsip_kerjasama.php';</script>";
    exit;
}

// Rename dan simpan file
$new_filename = uniqid() . '.' . $ext;
$destination = '../uploads/' . $new_filename;

if (move_uploaded_file($tmp, $destination)) {
    $insert = mysqli_query($conn, "INSERT INTO documents (title, filename, category_id, region, bidang, no_kerjasama, jenis, mitra, fakultas, subtansi, tanggal_ttd, tanggal_berakhir) VALUES ('" . mysqli_real_escape_string($conn, $title) . "', '" . mysqli_real_escape_string($conn, $new_filename) . "', '" . intval($category_id) . "', '" . mysqli_real_escape_string($conn, $region) . "', '" . mysqli_real_escape_string($conn, $bidang) . "', '" . mysqli_real_escape_string($conn, $no_kerjasama) . "', '" . mysqli_real_escape_string($conn, $jenis) . "', '" . mysqli_real_escape_string($conn, $mitra) . "', '" . mysqli_real_escape_string($conn, $fakultas) . "', '" . mysqli_real_escape_string($conn, $subtansi) . "', " . ($tanggal_ttd ? "'" . mysqli_real_escape_string($conn, $tanggal_ttd) . "'" : 'NULL') . ", " . ($tanggal_berakhir ? "'" . mysqli_real_escape_string($conn, $tanggal_berakhir) . "'" : 'NULL') . ")");

    if ($insert) {
        echo "<script>alert('Dokumen berhasil diupload');window.location='arsip_kerjasama.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan ke database');window.location='arsip_kerjasama.php';</script>";
    }
} else {
    echo "<script>alert('Gagal mengupload file');window.location='arsip_kerjasama.php';</script>";
}
