<?php
include_once '../koneksi.php';
require_once '../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

// Ambil filter
$filterHomebase = $_GET['homebase'] ?? '';
$filterBulan    = $_GET['bulan'] ?? date('Y-m');
$search         = trim($_GET['search'] ?? '');

$whereUser = [];
if ($filterHomebase) $whereUser[] = "jabatan='" . mysqli_real_escape_string($conn, $filterHomebase) . "'";
if ($search) $whereUser[] = "nama LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'";
$whereUserStr = $whereUser ? ('WHERE ' . implode(' AND ', $whereUser)) : '';

$users = mysqli_query($conn, "SELECT * FROM users $whereUserStr ORDER BY nama ASC");

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("Laporan Absensi");

// =================== HEADER ===================
$sheet->mergeCells('A1:A2')->setCellValue('A1', 'No');
$sheet->mergeCells('B1:B2')->setCellValue('B1', 'Nama');
$sheet->mergeCells('C1:C2')->setCellValue('C1', 'Homebase');

$minggu = ['Pertama', 'Kedua', 'Ketiga', 'Keempat'];
$col = 'D';
foreach ($minggu as $m) {
    $startCol = $col;
    $sheet->mergeCells($col . '1:' . chr(ord($col) + 3) . '1')->setCellValue($col . '1', "Minggu $m");
    $sheet->setCellValue($col . '2', 'Tanggal');
    $sheet->setCellValue(chr(ord($col) + 1) . '2', 'Masuk');
    $sheet->setCellValue(chr(ord($col) + 2) . '2', 'Keluar');
    $sheet->setCellValue(chr(ord($col) + 3) . '2', 'Total');
    $col = chr(ord($col) + 4);
}

$sheet->mergeCells($col . '1:' . chr(ord($col) + 2) . '1')->setCellValue($col . '1', 'Akumulasi');
$sheet->setCellValue($col . '2', 'Hadir');
$sheet->setCellValue(chr(ord($col) + 1) . '2', 'Izin');
$sheet->setCellValue(chr(ord($col) + 2) . '2', 'Sakit');

$sheet->mergeCells(chr(ord($col) + 3) . '1:' . chr(ord($col) + 3) . '2')
    ->setCellValue(chr(ord($col) + 3) . '1', 'Total Jam Kerja');

// Styling header
$sheet->getStyle('A1:' . chr(ord($col) + 3) . '2')->applyFromArray([
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical'   => Alignment::VERTICAL_CENTER,
        'wrapText'   => true
    ],
    'borders' => [
        'allBorders' => ['borderStyle' => Border::BORDER_THIN]
    ],
    'font' => ['bold' => true]
]);

// =================== ISI DATA ===================
$rowNum = 3;
$no = 1;
while ($user = mysqli_fetch_assoc($users)) {
    $user_id = $user['id'];
    $nama    = $user['nama'];
    $jabatan = $user['jabatan'];

    // Ambil absensi bulan ini
    $absensi = [];
    $qAbsen = mysqli_query($conn, "SELECT * FROM absen_records 
        WHERE user_id=$user_id AND DATE_FORMAT(tanggal, '%Y-%m')='$filterBulan' 
        ORDER BY tanggal ASC");
    while ($row = mysqli_fetch_assoc($qAbsen)) {
        $absensi[$row['tanggal']] = $row;
    }

    // Bagi minggu
    $weeks = [[], [], [], []];
    foreach ($absensi as $tgl => $row) {
        $weekNum = (int)ceil((int)date('j', strtotime($tgl)) / 7) - 1;
        if ($weekNum < 0) $weekNum = 0;
        if ($weekNum > 3) $weekNum = 3;
        $weeks[$weekNum][] = $row;
    }

    // Hitung akumulasi
    $hadir = $izin = $sakit = $totalJam = 0;
    foreach ($absensi as $row) {
        $type = strtoupper($row['attendance_type']);
        if ($type == 'HADIR' || $type == 'MASUK') $hadir++;
        if ($type == 'IZIN') $izin++;
        if ($type == 'SAKIT') $sakit++;
        if ($row['timestamp'] && $row['jam_pulang']) {
            $t1 = strtotime($row['timestamp']);
            $t2 = strtotime($row['jam_pulang']);
            if ($t2 > $t1) $totalJam += ($t2 - $t1) / 3600;
        }
    }

    $rowspan = max(array_map('count', $weeks));
    if ($rowspan < 1) $rowspan = 1;

    for ($i = 0; $i < $rowspan; $i++) {
        $c = 'A';
        if ($i == 0) {
            $sheet->setCellValue("A$rowNum", $no);
            $sheet->setCellValue("B$rowNum", $nama);
            $sheet->setCellValue("C$rowNum", $jabatan);
        }

        // Minggu 1-4
        $colW = 'D';
        for ($w = 0; $w < 4; $w++) {
            if (isset($weeks[$w][$i])) {
                $abs = $weeks[$w][$i];
                $tgl = date('j-M', strtotime($abs['tanggal']));
                $masuk = $abs['timestamp'] ? date('H:i', strtotime($abs['timestamp'])) : '';
                $keluar = $abs['jam_pulang'] ? date('H:i', strtotime($abs['jam_pulang'])) : '';
                $jam = ($abs['timestamp'] && $abs['jam_pulang']) ? round((strtotime($abs['jam_pulang']) - strtotime($abs['timestamp'])) / 3600, 2) : '';
                $sheet->setCellValue($colW . $rowNum, $tgl);
                $sheet->setCellValue(chr(ord($colW) + 1) . $rowNum, $masuk);
                $sheet->setCellValue(chr(ord($colW) + 2) . $rowNum, $keluar);
                $sheet->setCellValue(chr(ord($colW) + 3) . $rowNum, $jam);
            }
            $colW = chr(ord($colW) + 4);
        }

        if ($i == 0) {
            $sheet->setCellValue($colW . $rowNum, $hadir);
            $sheet->setCellValue(chr(ord($colW) + 1) . $rowNum, $izin);
            $sheet->setCellValue(chr(ord($colW) + 2) . $rowNum, $sakit);
            $sheet->setCellValue(chr(ord($colW) + 3) . $rowNum, round($totalJam, 2) . ' jam');
        }

        $rowNum++;
    }
    $no++;
}

// Auto size column
foreach (range('A', $sheet->getHighestColumn()) as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Border isi tabel
$sheet->getStyle("A3:" . $sheet->getHighestColumn() . ($rowNum - 1))->applyFromArray([
    'borders' => [
        'allBorders' => ['borderStyle' => Border::BORDER_THIN]
    ],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER]
]);

// Bersihkan buffer
if (ob_get_length()) ob_end_clean();

// Output Excel
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="laporan_absensi_' . date('Y-m') . '.xlsx"');
header('Cache-Control: max-age=0');
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
