<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
include '../koneksi.php';

// Ambil filter
$region = isset($_GET['region']) ? $_GET['region'] : '';
$fakultas = isset($_GET['fakultas']) ? $_GET['fakultas'] : '';
$jenis = isset($_GET['jenis']) ? $_GET['jenis'] : '';
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : '';

// Build query sesuai struktur tabel (documents, categories)
$query = "SELECT d.*, c.name as kategori FROM documents d LEFT JOIN categories c ON d.category_id = c.id WHERE 1=1";
if ($jenis) {
    $query .= " AND c.name = '" . mysqli_real_escape_string($conn, $jenis) . "'";
}
if ($tahun) {
    $query .= " AND YEAR(d.uploaded_at) = '" . intval($tahun) . "'";
}
// region dan fakultas tidak ada di tabel, jadi filter diabaikan
$query .= " ORDER BY d.uploaded_at DESC";
$data = mysqli_query($conn, $query);

// Output CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=laporan_kerjasama_' . date('Ymd_His') . '.csv');

$output = fopen('php://output', 'w');
fputcsv($output, [
    'No',
    'Judul',
    'Kategori',
    'Nama File',
    'Region',
    'Bidang',
    'No. Kerja Sama',
    'Jenis',
    'Mitra',
    'Fakultas',
    'Subtansi',
    'Tanggal TTD',
    'Tanggal Berakhir',
    'Tanggal Upload'
]);
$no = 1;
$total = 0;
while ($row = mysqli_fetch_assoc($data)) {
    fputcsv($output, [
        $no++,
        $row['title'],
        $row['kategori'],
        $row['filename'],
        isset($row['region']) ? $row['region'] : '',
        isset($row['bidang']) ? $row['bidang'] : '',
        isset($row['no_kerjasama']) ? $row['no_kerjasama'] : '',
        isset($row['jenis']) ? $row['jenis'] : '',
        isset($row['mitra']) ? $row['mitra'] : '',
        isset($row['fakultas']) ? $row['fakultas'] : '',
        isset($row['subtansi']) ? $row['subtansi'] : '',
        isset($row['tanggal_ttd']) ? $row['tanggal_ttd'] : '',
        isset($row['tanggal_berakhir']) ? $row['tanggal_berakhir'] : '',
        date('d-m-Y H:i', strtotime($row['uploaded_at']))
    ]);
    $total++;
}
fputcsv($output, []); // baris kosong
fputcsv($output, ['TOTAL KERJASAMA', $total]);
fclose($output);
exit;
