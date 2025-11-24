<?php
require '../vendor/autoload.php';
include_once '../koneksi.php';
session_start();

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$headers = [
    'No',
    'File',
    'Region',
    'Bidang',
    'No. Kerja Sama',
    'Jenis',
    'Unit Kerja Sama',
    'Substansi',
    'Dasar Kerja Sama',
    'Pihak Ke-2',
    'Alamat',
    'Penanda Tangan 1',
    'Jabatan 1',
    'Penanda Tangan 2',
    'Jabatan 2',
    'Tanggal TTD',
    'Tanggal Berakhir'
];

if ($_SESSION['id'] === 'Sekretaris') {
    $headers[] = 'Divisi';
}

$sheet->fromArray($headers, null, 'A1');

// Ambil filter dari URL
$cari     = $_GET['cari'] ?? '';
$region   = $_GET['region'] ?? '';
$jenis    = $_GET['jenis'] ?? ($_GET['ket'] ?? '');
$fakultas = $_GET['fakultas'] ?? '';
$tanggal  = $_GET['tanggal'] ?? '';
$ket      = $_GET['ket'] ?? '';
$tahun    = $_GET['tahun'] ?? '';

$sql = "SELECT * FROM documents";
$where = [];

if (!empty($cari)) {
    $cari = mysqli_real_escape_string($conn, $cari);
    $where[] = "(filename LIKE '%$cari%' OR no_kerjasama LIKE '%$cari%' OR unit LIKE '%$cari%' OR pihak_2 LIKE '%$cari%')";
}
if (!empty($region)) $where[] = "region = '" . mysqli_real_escape_string($conn, $region) . "'";
if (!empty($jenis)) $where[] = "jenis = '" . mysqli_real_escape_string($conn, $jenis) . "'";
if (!empty($fakultas)) $where[] = "bidang = '" . mysqli_real_escape_string($conn, $fakultas) . "'";
if (!empty($tanggal)) $where[] = "DATE(tanggal_ttd) = '" . mysqli_real_escape_string($conn, $tanggal) . "'";
if (!empty($ket)) $where[] = "subtansi LIKE '%" . mysqli_real_escape_string($conn, $ket) . "%'";
if (!empty($tahun)) $where[] = "YEAR(tanggal_ttd) = '" . intval($tahun) . "'";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY tanggal_ttd DESC";
$query = mysqli_query($conn, $sql);

$rowNum = 2;
$no = 1;
$id = $_SESSION['id'] ?? '';

while ($row = mysqli_fetch_assoc($query)) {
    $data = [
        $no++,
        $row['filename'],
        $row['region'],
        $row['bidang'],
        $row['no_kerjasama'],
        $row['jenis'],
        $row['unit'],
        $row['subtansi'],
        $row['dasar'],
        $row['pihak_2'],
        $row['alamat'],
        $row['penanda_1'],
        $row['jabatan_1'],
        $row['penanda_2'],
        $row['jabatan_2'],
        $row['tanggal_ttd'],
        $row['tanggal_berakhir']
    ];

    if ($id === 'Sekretaris') {
        $data[] = $row['id_upload'];
    }

    $sheet->fromArray($data, null, 'A' . $rowNum++);
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="data_kerjasama.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
