<?php
session_start();
include_once '../koneksi.php';

header('Content-Type: application/json');

if (!isset($_GET['year'])) {
    echo json_encode(['error' => 'Tahun tidak dikirim']);
    exit;
}

$year = $_GET['year'];
$id = $_SESSION['id']; // Ambil ID user login

$bar_data_mou = [];
$bar_data_moa = [];
$bar_data_ia = [];

for ($m = 1; $m <= 12; $m++) {
    $bulan = str_pad($m, 2, '0', STR_PAD_LEFT);

    $mou = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM documents WHERE YEAR(uploaded_at)='$year' AND MONTH(uploaded_at)='$bulan' AND jenis='MOU' AND id_upload='$id'"))['total'];
    $moa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM documents WHERE YEAR(uploaded_at)='$year' AND MONTH(uploaded_at)='$bulan' AND jenis='MOA' AND id_upload='$id'"))['total'];
    $ia  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM documents WHERE YEAR(uploaded_at)='$year' AND MONTH(uploaded_at)='$bulan' AND jenis='IA' AND id_upload='$id'"))['total'];

    $bar_data_mou[] = (int)$mou;
    $bar_data_moa[] = (int)$moa;
    $bar_data_ia[]  = (int)$ia;
}

echo json_encode([
    'mou' => $bar_data_mou,
    'moa' => $bar_data_moa,
    'ia'  => $bar_data_ia,
]);
