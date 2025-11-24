<?php
require '../koneksi.php';
require '../vendor/autoload.php'; // Pastikan sudah install PhpSpreadsheet via Composer

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Judul kolom
$sheet->setCellValue('A1', 'No');
$sheet->setCellValue('B1', 'Nama');
$sheet->setCellValue('C1', 'NIM/NIPT');
$sheet->setCellValue('D1', 'No HP');
$sheet->setCellValue('E1', 'Prodi');
$sheet->setCellValue('F1', 'Status');
$sheet->setCellValue('G1', 'Tujuan');
$sheet->setCellValue('H1', 'Buku');
$sheet->setCellValue('I1', 'Tgl Kunjungan');
$sheet->setCellValue('J1', 'Tgl Pinjam');
$sheet->setCellValue('K1', 'Tgl Kembali');
$sheet->setCellValue('L1', 'Status Pinjam');

// Query data
$query = "
    SELECT 
        k.nama,
        k.nim,
        k.nomor,
        k.prodi,
        k.status,
        k.tujuan,
        k.tanggal AS tanggal_kunjungan,
        p.buku,
        p.tanggal_pinjam,
        p.tanggal_kembali,
        p.status_pinjam
    FROM kunjungan k
    LEFT JOIN peminjaman p 
        ON k.nim = p.nim 
        AND DATE(k.tanggal) = DATE(p.tanggal_pinjam)
    ORDER BY k.tanggal DESC
";

$result = $conn->query($query);
$rowNum = 2;
$no = 1;

while ($row = $result->fetch_assoc()) {
    $sheet->setCellValue("A$rowNum", $no++);
    $sheet->setCellValue("B$rowNum", $row['nama']);
    $sheet->setCellValue("C$rowNum", $row['nim']);
    $sheet->setCellValue("D$rowNum", $row['nomor']);
    $sheet->setCellValue("E$rowNum", $row['prodi']);
    $sheet->setCellValue("F$rowNum", $row['status']);
    $sheet->setCellValue("G$rowNum", $row['tujuan']);
    $sheet->setCellValue("H$rowNum", $row['buku'] ?? '-');
    $sheet->setCellValue("I$rowNum", $row['tanggal_kunjungan'] ?? '-');
    $sheet->setCellValue("J$rowNum", $row['tanggal_pinjam'] ?? '-');
    $sheet->setCellValue("K$rowNum", $row['tanggal_kembali'] ?? '-');
    $sheet->setCellValue("L$rowNum", $row['status_pinjam'] ?? '-');
    $rowNum++;
}

// Set headers for download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="data_pengunjung.xlsx"');
header('Cache-Control: max-age=0');

// Tulis file Excel ke output
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
