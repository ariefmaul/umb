<?php
require '../../vendor/autoload.php';
include_once '../koneksi.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Ambil filter
$filterHomebase = $_GET['homebase'] ?? '';
$filterBulan    = $_GET['bulan'] ?? date('Y-m');
$search         = trim($_GET['search'] ?? '');

$where = ["a.jam_kerja = 'Di Luar Jam Kerja'"];

if ($filterHomebase !== '') {
    $where[] = "u.jabatan = '" . mysqli_real_escape_string($conn, $filterHomebase) . "'";
}
if ($filterBulan !== '') {
    $where[] = "DATE_FORMAT(a.tanggal, '%Y-%m') = '" . mysqli_real_escape_string($conn, $filterBulan) . "'";
}
if ($search !== '') {
    $where[] = "u.nama LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'";
}
$whereSql = implode(" AND ", $where);

$sql = "SELECT a.*, u.nama, u.jabatan 
        FROM absen_records a 
        JOIN users u ON a.user_id = u.id 
        WHERE $whereSql
        ORDER BY u.nama ASC, a.tanggal ASC";
$result = mysqli_query($conn, $sql);

// Buat spreadsheet baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Header tabel
$headers = ["No", "Nama", "Homebase", "Tanggal", "Jam Masuk", "Jam Keluar", "Total Jam Kerja", "Status Honor", "Total Jam Lembur"];
$col = 'A';
foreach ($headers as $header) {
    $sheet->setCellValue($col . '1', $header);
    $sheet->getStyle($col . '1')->getFont()->setBold(true);
    $sheet->getColumnDimension($col)->setAutoSize(true);
    $col++;
}

// Isi data
$rowNum = 2;
$no = 1;
while ($row = mysqli_fetch_assoc($result)) {
    $durasi = ($row['timestamp'] && $row['jam_pulang'])
        ? round((strtotime($row['jam_pulang']) - strtotime($row['timestamp'])) / 3600, 2)
        : 0;

    $honor_status = $row['honor_status'] ?? '-';
    $totalLembur  = ($honor_status === 'acc') ? $durasi . " Jam" : "-";

    $sheet->setCellValue("A$rowNum", sprintf('%02d', $no));
    $sheet->setCellValue("B$rowNum", $row['nama']);
    $sheet->setCellValue("C$rowNum", $row['jabatan']);
    $sheet->setCellValue("D$rowNum", date('d-m-Y', strtotime($row['tanggal'])));
    $sheet->setCellValue("E$rowNum", $row['timestamp'] ? date('H:i', strtotime($row['timestamp'])) : '');
    $sheet->setCellValue("F$rowNum", $row['jam_pulang'] ? date('H:i', strtotime($row['jam_pulang'])) : '');
    $sheet->setCellValue("G$rowNum", $durasi . " Jam");
    $sheet->setCellValue("H$rowNum", strtoupper($honor_status));
    $sheet->setCellValue("I$rowNum", $totalLembur);

    $rowNum++;
    $no++;
}

// Download file
$filename = "Laporan_Lembur_" . date('Y-m-d') . ".xlsx";
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment;filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
