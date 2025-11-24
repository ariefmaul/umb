<?php
session_start(); // penting agar $_SESSION bisa digunakan
include_once '../koneksi.php';

$year = $_GET['year'] ?? date('Y');
$id = $_SESSION['id']; // ambil id user yang sedang login

// Total berdasarkan user login
$total_kerjasama = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM documents WHERE YEAR(uploaded_at) = '$year' AND id_upload = '$id'"))['total'];
$total_mou = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM documents WHERE YEAR(uploaded_at) = '$year' AND jenis='MOU' AND id_upload = '$id'"))['total'];
$total_moa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM documents WHERE YEAR(uploaded_at) = '$year' AND jenis='MOA' AND id_upload = '$id'"))['total'];
$total_ia  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM documents WHERE YEAR(uploaded_at) = '$year' AND jenis='IA' AND id_upload = '$id'"))['total'];

// Chart bulanan
$bar_data_mou = $bar_data_moa = $bar_data_ia = [];

for ($m = 1; $m <= 12; $m++) {
    $bulan = str_pad($m, 2, '0', STR_PAD_LEFT);
    $bar_data_mou[] = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM documents WHERE YEAR(uploaded_at)='$year' AND MONTH(uploaded_at)='$bulan' AND jenis='MOU' AND id_upload = '$id'"))['total'];
    $bar_data_moa[] = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM documents WHERE YEAR(uploaded_at)='$year' AND MONTH(uploaded_at)='$bulan' AND jenis='MOA' AND id_upload = '$id'"))['total'];
    $bar_data_ia[]  = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM documents WHERE YEAR(uploaded_at)='$year' AND MONTH(uploaded_at)='$bulan' AND jenis='IA' AND id_upload = '$id'"))['total'];
}

// Kirim data dalam JSON
echo json_encode([
    'total' => $total_kerjasama,
    'mou' => $total_mou,
    'moa' => $total_moa,
    'ia' => $total_ia,
    'chart' => [
        'mou' => $bar_data_mou,
        'moa' => $bar_data_moa,
        'ia'  => $bar_data_ia
    ]
]);
