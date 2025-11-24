<?php
header('Content-Type: application/json');
include("../koneksi.php");

$response = ['success' => false];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil dan sanitasi data
    $id                = mysqli_real_escape_string($conn, $_POST['id']);
    $region            = mysqli_real_escape_string($conn, $_POST['region']);
    $bidang            = mysqli_real_escape_string($conn, $_POST['bidang']);
    $no_kerjasama      = mysqli_real_escape_string($conn, $_POST['no_kerjasama']);
    $jenis             = mysqli_real_escape_string($conn, $_POST['jenis']);
    $subtansi          = mysqli_real_escape_string($conn, $_POST['subtansi']);
    $tanggal_ttd       = mysqli_real_escape_string($conn, $_POST['tanggal_ttd']);
    $tanggal_berakhir  = mysqli_real_escape_string($conn, $_POST['tanggal_berakhir']);
    $unit              = mysqli_real_escape_string($conn, $_POST['unit']);
    $dasar             = mysqli_real_escape_string($conn, $_POST['dasar']);
    $pihak_2           = mysqli_real_escape_string($conn, $_POST['pihak_2']);
    $alamat            = mysqli_real_escape_string($conn, $_POST['alamat'] ?? '');
    $penanda_1         = mysqli_real_escape_string($conn, $_POST['penanda_1'] ?? '');
    $jabatan_1         = mysqli_real_escape_string($conn, $_POST['jabatan_1'] ?? '');
    $penanda_2         = mysqli_real_escape_string($conn, $_POST['penanda_2'] ?? '');
    $jabatan_2         = mysqli_real_escape_string($conn, $_POST['jabatan_2'] ?? '');

    // Query update (tanpa mengubah file)
    $query = "UPDATE documents SET 
        region = '$region',
        bidang = '$bidang',
        no_kerjasama = '$no_kerjasama',
        jenis = '$jenis',
        unit = '$unit',
        subtansi = '$subtansi',
        tanggal_ttd = '$tanggal_ttd',
        tanggal_berakhir = '$tanggal_berakhir',
        dasar = '$dasar',
        pihak_2 = '$pihak_2',
        alamat = '$alamat',
        penanda_1 = '$penanda_1',
        jabatan_1 = '$jabatan_1',
        penanda_2 = '$penanda_2',
        jabatan_2 = '$jabatan_2'
        WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        $response['success'] = true;
    } else {
        $response['error'] = 'Gagal mengupdate data: ' . mysqli_error($conn);
    }
} else {
    $response['error'] = 'Metode request tidak valid.';
}

echo json_encode($response);
