<?php
session_start();
if (isset($_SESSION['login']) && $_SESSION['login'] == false) {
    header("Location: login.php");
}
// if (!isset($_SESSION['tipe']) || $_SESSION['tipe'] !== 'Akademik') {
//     header("Location: admin_transkip.php");
// }
include("../koneksi.php");
require('../admin/fpdf/fpdf.php');
// require('../admin/fpdf/font/');
$nim = intval($_GET['nim']);
if (!$nim) {
    header("Location: admin_transkip.php");
}

function eng_prodi($prodi)
{
    $map = [
        'Teknik Informatika' => 'Informatics Engineering',
        'Manajemen' => 'Management',
        'Teknik Mesin' => 'Mechanical Engineering',
        'Teknik Mekatronika' => 'Mechatronics Engineering',
        'Bisnis Digital' => 'Digital Business',
        'Hukum' => 'Law',
        'Akuntansi Keuangan Lembaga Syariah' => 'Sharia Institutional Financial Accounting',
        'Usaha Perjalanan Wisata' => 'Travel Business',
        'Kewirausahaan' => 'Entrepreneurship',

        // Tambahkan prodi lain sesuai kebutuhan
    ];
    return $map[$prodi] ?? '';
}
function tgl_eng($tanggal)
{
    $bulan = [
        1 => 'January',
        'February',
        'March',
        'April',
        'May',
        'June',
        'July',
        'August',
        'September',
        'October',
        'November',
        'December'
    ];
    $tgl = date('j', strtotime($tanggal));
    $bln = date('n', strtotime($tanggal));
    $thn = date('Y', strtotime($tanggal));
    return  $bulan[$bln] . ' ' . $tgl . ', '  . $thn;
}
function kode_prodi($prodi)
{
    $map = [
        'Teknik Informatika' => 'TI',
        'Manajemen' => 'MJM',
        'Teknik Mesin' => 'TM',
        'Teknik Mekatronika' => 'TMK',
        'Bisnis Digital' => 'BD',
        'Hukum' => 'HKM',
        'Akuntansi Keuangan Lembaga Syariah' => 'AKLS',
        'Usaha Perjalanan Wisata' => 'UPW',
        'Kewirausahaan' => 'KWR',

        // Tambahkan prodi lain sesuai kebutuhan
    ];
    return $map[$prodi] ?? '';
}
$query = $conn->query("
    SELECT 
        m.id, m.nomor_sk, m.nomor_ijazah_nasional, m.nama_lengkap, m.nik, m.nim,
        m.tempat_lahir, m.tanggal_lahir, m.fakultas, m.program_studi, m.no_transkip,
        m.tanggal_ijazah, m.tanggal_lulus, m.judul,
        p.akreditasi, p.nomor, p.gelar, p.keterangan,
        f.nama AS nama_fakultas, f.id_dekan,
        d.nama AS nama_dekan, d.nomor AS nipt
    FROM mahasiswa m
    INNER JOIN prodi p ON m.program_studi = p.nama
    INNER JOIN fakultas f ON p.fakultas = f.nama
    INNER JOIN pegawai d ON f.id_dekan = d.id_pegawai
    WHERE m.nim = '$nim'
");

$data = $query->fetch_assoc();

$nama = $data['nama_lengkap'];
$nik = $data['nik'];
$ttl = $data['tempat_lahir'] . ", " . tgl_indo($data['tanggal_lahir']);
$nim = $data['nim'];
$fakultas = $data['fakultas'];
$prodi = $data['program_studi'];
$akreditasi = $data['akreditasi'];
$nomor_akreditasi = $data['nomor'];
$tgl_lulus = tgl_indo($data['tanggal_lulus']);

$bawa = $conn->query("SELECT * FROM transkip WHERE nim = '$nim'");
$data_mk = array();
$no = 1;
while ($row = $bawa->fetch_assoc()) {
    $data_mk[] = [
        'no' => $no,
        'kode' => $row['kode'],
        'nama' => $row['mata_kuliah'],
        'mat_eng' => $row['mat_eng'],
        'sks' => $row['sks'],
        'huruf' => $row['huruf'],
        'angka' => $row['nilai']
    ];
    $no++;
}

$total = count($data_mk);

$per_col = ceil($total / 2);
$kiri = array_slice($data_mk, 0, $per_col);
$kanan = array_slice($data_mk, $per_col);
// }
$nomor_SK = "1234567890"; // Nomor SK Transkrip
// ====== CETAK FPDF ======
// require 'vendor/autoload.php';
require __DIR__ . '/vendor/autoload.php';

use Stichoza\GoogleTranslate\GoogleTranslate;

$tr = new GoogleTranslate('en'); // target English


$pdf = new FPDF('P', 'mm', array(210, 330)); // Portrait, milimeter, A4 (default)
$pdf->SetMargins(10, 20, 15);      // kiri, atas, kanan
$pdf->SetAutoPageBreak(true, 0);  // bawah
$pdf->AddPage();
$pdf->SetFont('Times', 'B', 17);
$pdf->SetY(35);
$pdf->Cell(0, 1, 'TRANSKRIP AKADEMIK', 0, 1, 'C');
$pdf->SetFont('Times', '', 12);
$pdf->Cell(0, 10, 'Nomor : ' . $data['no_transkip'], 0, 1, 'C');

// ====== Info Mahasiswa ======
$pdf->SetFont('Times', '', 11);
$info = [
    ['Nama', $nama],
    ['Nomor Induk Mahasiswa', $nim],
    ['Tempat, Tanggal Lahir', $ttl],
    ['Nomor Induk Kependudukan', $nik],
    ['Fakultas', $fakultas],
    ['Program Studi', $prodi],
    ['Akreditasi', $akreditasi],
    ['', $nomor_akreditasi],
    ['Tanggal Lulus', $tgl_lulus]
];

// Data
$info = [
    ['Nama', $nama],
    ['Nomor Induk Kependudukan', $nik],
    ['Tempat, Tanggal Lahir', $ttl],
    ['Nomor Induk Mahasiswa', $nim],
    ['Fakultas', $fakultas],
    ['Program Studi', $prodi],
    ['Akreditasi', $akreditasi],
    ['', $nomor_akreditasi],
    ['Tanggal Lulus', $tgl_lulus]
];

// Simpan posisi Y awal
$yAwal = $pdf->GetY();

// Cetak kolom kiri (0–3)
for ($i = 0; $i < 4; $i++) {
    $row = $info[$i];
    $pdf->SetX(4);
    $pdf->Cell(47, 5, $row[0], 0, 0);
    $pdf->Cell(3, 5, ':', 0, 0);
    $pdf->MultiCell(50, 5, $row[1], 0, 1);
}

// Set posisi Y untuk kolom kanan biar sejajar dengan "Nama"
$pdf->SetY($yAwal);

// Cetak kolom kanan (mulai dari index 4)
for ($i = 4; $i < count($info); $i++) {
    $row = $info[$i];
    if ($row[0] === '') {
        // Nomor Akreditasi tanpa label
        $pdf->SetX(137);
        $pdf->MultiCell(73, 5, $row[1], 0, 1);
    } else {
        $pdf->SetX(109);
        $pdf->Cell(25, 5, $row[0], 0, 0);
        $pdf->Cell(3, 5, ':', 0, 0);
        $pdf->Cell(0, 5, $row[1], 0, 1);
    }
}



$pdf->Ln(2);

// ====== Table Setting (Edit Ukuran Kolom Di Sini) ======
$widths = [5, 12, 55, 7, 10, 10]; // [No, Kode, Mata Kuliah, SKS, Huruf, Angka, Mutu]

function tableHeader($pdf, $x, $y, $widths)
{
    $pdf->SetFont('Times', 'B', 7);
    $cellHeight = 8;
    $pdf->SetXY($x, $y);

    // No
    $pdf->Cell($widths[0], $cellHeight, 'No', 1, 0, 'C');

    // Kode MK
    $x_kode = $pdf->GetX();
    $y_kode = $pdf->GetY();
    $pdf->Cell($widths[1], $cellHeight, '', 1); // Buat kotaknya dulu
    $pdf->SetXY($x_kode, $y_kode + 1.5);
    $pdf->MultiCell($widths[1], 3, "Kode\nMK", 0, 'C');
    $pdf->SetXY($x_kode + $widths[1], $y); // lanjut ke kanan

    // Mata Kuliah
    $pdf->Cell($widths[2], $cellHeight, 'Mata Kuliah', 1, 0, 'C');

    // SKS
    $pdf->Cell($widths[3], $cellHeight, 'SKS', 1, 0, 'C');

    // Huruf Mutu
    $x_huruf = $pdf->GetX();
    $y_huruf = $pdf->GetY();
    $pdf->Cell($widths[4], $cellHeight, '', 1);
    $pdf->SetXY($x_huruf, $y_huruf + 1.5);
    $pdf->MultiCell($widths[4], 3, "Huruf\nMutu", 0, 'C');
    $pdf->SetXY($x_huruf + $widths[4], $y);

    // Angka Mutu
    $x_angka = $pdf->GetX();
    $y_angka = $pdf->GetY();
    $pdf->Cell($widths[5], $cellHeight, '', 1);
    $pdf->SetXY($x_angka, $y_angka + 1.5);
    $pdf->MultiCell($widths[5], 3, "Angka\nMutu", 0, 'C');
    $pdf->SetXY($x_angka + $widths[5], $y);

    // Pindah ke bawah
    $pdf->SetXY($x, $y + $cellHeight);
}
function tgl_indo($tanggal)
{
    $bulan = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];
    $tgl = date('j', strtotime($tanggal));
    $bln = date('n', strtotime($tanggal));
    $thn = date('Y', strtotime($tanggal));
    return $tgl . ' ' . $bulan[$bln] . ' ' . $thn;
}
function tableData($pdf, $data, $x, $y, $widths)
{
    $pdf->SetXY($x, $y + 8);
    $pdf->SetFont('Times', '', 8);
    $lineHeight = 4;

    foreach ($data as $row) {
        $pdf->SetX($x);

        // --- Bungkus nama ke beberapa baris sesuai batas karakter ---
        // Misal setiap 35 karakter disisipkan "\n"
        $wrappedNama = wordwrap($row['nama'], 39, "\n", true);
        $namaLines   = explode("\n", $wrappedNama);
        $jumlahBaris = count($namaLines);
        $tinggiBlok  = $lineHeight * $jumlahBaris;

        // No & Kode disamakan tingginya dengan total baris nama
        $pdf->Cell($widths[0], $tinggiBlok, $row['no'],   1, 0, 'C');
        $pdf->Cell($widths[1], $tinggiBlok, $row['kode'], 1, 0, 'C');

        // Cetak setiap baris nama dengan border kiri-kanan
        $xNama = $pdf->GetX();
        $yNama = $pdf->GetY();
        foreach ($namaLines as $i => $txt) {
            $border = ($i == $jumlahBaris - 1) ? 'LRB' : 'LR';
            $pdf->SetXY($xNama, $yNama + $i * $lineHeight);
            $pdf->Cell($widths[2], $lineHeight, $txt, $border, 0, 'L');
        }

        // Kolom SKS, Huruf, Angka setinggi blok nama
        $pdf->SetXY($xNama + $widths[2], $yNama);
        $pdf->Cell($widths[3], $tinggiBlok, $row['sks'],   1, 0, 'C');
        $pdf->Cell($widths[4], $tinggiBlok, $row['huruf'], 1, 0, 'C');
        $pdf->Cell($widths[5], $tinggiBlok, $row['angka'], 1, 0, 'C');

        // Pindah ke baris baru
        $pdf->Ln($tinggiBlok);
    }
}


// ====== Cetak Tabel Kiri dan Kanan ======
$y_start = $pdf->GetY();
$x_kiri = 4;
$x_kanan = 107;

tableHeader($pdf, $x_kiri, $y_start, $widths);
tableData($pdf, $kiri, $x_kiri, $y_start, $widths);

if (!empty($kanan)) {
    tableHeader($pdf, $x_kanan, $y_start, $widths);
    tableData($pdf, $kanan, $x_kanan, $y_start, $widths);
}
$pdf->SetFont('Times', 'I', 10);
$pdf->Ln(4);
$pdf->Cell(0, 5, '*) Bila ada coretan bagaimana pun bentuk/alasannya, maka transkip ini dinyatakan tidak sah.', 0, 1); // Tambah jarak di bawah tabel
$pdf->SetFont('Times', '', 12);
// ====== Tambah Informasi Tambahan ======
$pdf->Ln(1);
// $pdf->SetY(240);
$tampil = $conn->query("SELECT SUM(sks) AS total_sks, SUM(nilai) AS total_mutu, COUNT(sks) AS jumlah_sks FROM transkip WHERE nim = '$nim'");
$tampil1 = $tampil->fetch_assoc();
$jumlah_mutu = $tampil1['total_mutu'];
$jumlah_sks = $tampil1['jumlah_sks'];
$total_kredit = $tampil1['total_sks'];

$ipk = $jumlah_mutu / $jumlah_sks;
$ipk_tampil = number_format($ipk, 2);

switch ($ipk) {
    case ($ipk >= 3.51 && $ipk <= 4.00):
        $predikat = "PUJIAN";
        break;
    case ($ipk >= 3.01 && $ipk <= 3.50):
        $predikat = "SANGAT MEMUASKAN";
        break;
    case ($ipk >= 2.76 && $ipk <= 3.00):
        $predikat = "MEMUASKAN";
        break;
    case ($ipk >= 2.00 && $ipk <= 2.75):
        $predikat = "-";
        break;
}

$nilai = [
    ['Total Kredit', $total_kredit],
    ['Indek Prestasi Kumulatif (IPK)', $ipk_tampil],
    ['Predikat Kelulusan ', $predikat],
    // ['total_sks', $jumlah_sks],
    // ['total_mutu', $jumlah_mutu],

];
foreach ($nilai as $rows) {


    $pdf->SetX(9);
    $pdf->Cell(70, 5, $rows[0], 0, 0);
    $pdf->Cell(3, 5, '=', 0, 0);
    $pdf->SetFont('Times', 'B', 10);
    $pdf->Cell(0, 5, $rows[1], 0, 1);
    $pdf->SetFont('Times', '', 12);
}

// JUDUL SKRIPSI
$pdf->Ln(2);
$judul_skripsi = $data['judul'];

// Judul Skripsi rata label dan isi seperti baris nilai sebelumnya
$pdf->SetX(9);
$pdf->Cell(24, 5, 'Judul Skripsi', 0, 0);
$pdf->Cell(3, 5, ':', 0, 0);
$x_judul = $pdf->GetX();
$y_judul = $pdf->GetY();
$pdf->SetFont('Times', 'B', 12);
$pdf->MultiCell(0, 5, $judul_skripsi, 0, 1);



// $pdf->Ln(1);
// $pdf->SetY(273);
$pdf->Ln(4);

$pdf->SetX(53);
$pdf->Cell(220, 5, 'Tasikmalaya, ' . tgl_indo($data['tanggal_ijazah']) . '', 0, 1, 'C');
$setting = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengaturan WHERE id=1"));


// ---------- Tanda Tangan Rapi (Dekan di kiri, Rektor di kanan) ----------
$pdf->SetFont('Times', 'B', 12);
$marginLeft = 8; // margin kiri sesuai SetMargins
$marginRight = 15; // margin kanan sesuai SetMargins
$pageWidth = 210; // F4 width
$colWidth = 80; // lebar blok tanda tangan
$colGap = $pageWidth - $marginLeft - $marginRight - 2 * $colWidth; // jarak antar kolom

// Baris 1: Jabatan & Fakultas (kolom kiri ke bawah)
$pdf->SetY($pdf->GetY() + 2);
$pdf->SetX($marginLeft);
$pdf->SetX($marginLeft);
$pdf->SetFont('Times', 'B', 12);
// $pdf->SetY($pdf->GetY() - 3); // naik 2 baris (7x2) agar sejajar dengan baris atas
// $pdf->SetY(1);
$pdf->Cell($colWidth, 2, "Dekan", 0, 2, 'C');
$pdf->Cell($colWidth, 5, "Fakultas $fakultas,", 0, 0, 'C');

$yAfterKiri = $pdf->GetY();
$pdf->SetY($pdf->GetY() - 5); // naik 2 baris (7x2) agar sejajar dengan baris atas
$pdf->SetX(15 + $colWidth + $colGap);
$pdf->Cell($colWidth, 7, "Rektor,", 0, 1, 'C');
$pdf->SetY($yAfterKiri);
// Baris 3: Spasi tanda tangan
$pdf->Ln(30);
// Baris 4: Nama
$pdf->SetX($marginLeft);
$pdf->Cell($colWidth, 1, $data['nama_dekan'], 0, 0, 'C');
$pdf->SetX(18 + $colWidth + $colGap);
$pdf->Cell($colWidth, 1, $setting['nama_rektor'], 0, 1, 'C');
// Baris 5: NIPT
// $pdf->SetX(1);
// $pdf->SetY(307);
// $pdf->Ln(0.5);

$pdf->SetX(7);
$pdf->Cell($colWidth, 6, 'NIPT: ' . $data['nipt'], 0, 0, 'C');
$pdf->SetX(18 + $colWidth + $colGap);
$pdf->Cell($colWidth, 6,  $setting['nipt_rektor'], 0, 1, 'C');


$pdf->SetDrawColor(180, 180, 180); // abu-abu terang
$pdf->SetFillColor(180, 180, 180); // abu-abu terang
$pdf->SetLineWidth(0.1);

// Ukuran kotak
$fotoX = 99;
$fotoY = $pdf->GetY() - 40;
$fotoW = 30;
$fotoH = 40;
$siku = 4; // panjang garis siku (dalam mm)

// Atur ketebalan garis (optional)
$pdf->SetLineWidth(0.4);

// Kiri Atas
$pdf->Line($fotoX, $fotoY, $fotoX + $siku, $fotoY); // horizontal
$pdf->Line($fotoX, $fotoY, $fotoX, $fotoY + $siku); // vertikal

// Kanan Atas
$pdf->Line($fotoX + $fotoW, $fotoY, $fotoX + $fotoW - $siku, $fotoY); // horizontal
$pdf->Line($fotoX + $fotoW, $fotoY, $fotoX + $fotoW, $fotoY + $siku); // vertikal

// Kiri Bawah
$pdf->Line($fotoX, $fotoY + $fotoH, $fotoX + $siku, $fotoY + $fotoH); // horizontal
$pdf->Line($fotoX, $fotoY + $fotoH, $fotoX, $fotoY + $fotoH - $siku); // vertikal

// Kanan Bawah
$pdf->Line($fotoX + $fotoW, $fotoY + $fotoH, $fotoX + $fotoW - $siku, $fotoY + $fotoH); // horizontal
$pdf->Line($fotoX + $fotoW, $fotoY + $fotoH, $fotoX + $fotoW, $fotoY + $fotoH - $siku); // vertikal

// Teks “Foto” di tengah
$pdf->SetFont('Times', '', 10);
$pdf->SetXY($fotoX, $fotoY + 12);
$pdf->Cell($fotoW, 6, 'Foto', 0, 0, 'C');
// ====== CETAK FPDF ======




function eng_fakultas($fakultas)
{
    $map = [
        'Teknik' => 'Engineering',
        'Ekonomi dan Bisnis' => 'Faculty of Economics and Business',
        'Hukum' => 'Faculty of Law',
        'Vokasi' => 'Vocational',
        // Tambahkan fakultas lain sesuai kebutuhan
    ];
    return $map[$fakultas] ?? '';
}

//lanjut halaman INGGRIS
ob_start();
$pdf->AddPage();

$pdf->SetFont('Times', 'B', 17);
$pdf->SetY(35);
$pdf->Cell(0, 1, 'ACADEMIC TRANSCRIPT', 0, 1, 'C');
$pdf->SetFont('Times', '', 12);
$pdf->Cell(0, 10, 'Number : ' . $data['no_transkip'], 0, 1, 'C');

// ====== Info Mahasiswa ======
$pdf->SetFont('Times', '', 11);
$info = [
    ['Name', $nama],
    ['Student Identification Number', $nim],
    ['Place, Date of Birth', $data['tempat_lahir'] . ', ' . tgl_eng($data['tanggal_lahir'])],
    ['National Identity Number', $nik],
    ['Faculty', eng_fakultas($fakultas)],
    ['Study Program', eng_prodi($prodi)],
    ['Acredited', $akreditasi],
    ['', $nomor_akreditasi],
    ['Date Of Graduation', tgl_eng($data['tanggal_lulus'])]
];



// Simpan posisi Y awal
$yAwal = $pdf->GetY();

// Cetak kolom kiri (0–3)
for ($i = 0; $i < 4; $i++) {
    $row = $info[$i];
    $pdf->SetX(4);
    $pdf->Cell(50, 5, $row[0], 0, 0);
    $pdf->Cell(3, 5, ':', 0, 0);
    $pdf->MultiCell(50, 5, $row[1], 0, 1);
}

// Set posisi Y untuk kolom kanan biar sejajar dengan "Nama"
$pdf->SetY($yAwal);

// Cetak kolom kanan (mulai dari index 4)
for ($i = 4; $i < count($info); $i++) {
    $row = $info[$i];
    if ($row[0] === '') {
        // Nomor Akreditasi tanpa label
        $pdf->SetX(143);
        $pdf->MultiCell(73, 5, $row[1], 0, 1);
    } else {
        $pdf->SetX(107);
        $pdf->Cell(33, 5, $row[0], 0, 0);
        $pdf->Cell(3, 5, ':', 0, 0);
        $pdf->Cell(0, 5, $row[1], 0, 1);
    }
}



$pdf->Ln(2);

// ====== Table Setting (Edit Ukuran Kolom Di Sini) ======
$widths = [5, 12, 55, 9, 10, 10]; // [No, Kode, Mata Kuliah, SKS, Huruf, Angka, Mutu]

function tableHeader1($pdf, $x, $y, $widths)
{
    $pdf->SetLineWidth(0.3);
    $pdf->SetDrawColor(0, 0, 0);
    $pdf->SetFont('Times', 'B', 7);
    $cellHeight = 8;
    $pdf->SetXY($x, $y);

    // No
    $pdf->Cell($widths[0], $cellHeight, 'No', 1, 0, 'C');

    // Kode MK
    $x_kode = $pdf->GetX();
    $y_kode = $pdf->GetY();
    $pdf->Cell($widths[1], $cellHeight, '', 1); // Buat kotaknya dulu
    $pdf->SetXY($x_kode, $y_kode + 1.5);
    $pdf->MultiCell($widths[1], 3, "Code \n", 0, 'C');
    $pdf->SetXY($x_kode + $widths[1], $y); // lanjut ke kanan

    // Mata Kuliah
    $pdf->Cell($widths[2], $cellHeight, 'Subjects', 1, 0, 'C');

    // SKS
    $pdf->Cell($widths[3], $cellHeight, 'Credit', 1, 0, 'C');
    $pdf->Cell($widths[4], $cellHeight, 'Score', 1, 0, 'C');

    // Huruf Mutu
    // $x_huruf = $pdf->GetX();
    // $y_huruf = $pdf->GetY();
    // $pdf->Cell($widths[4], $cellHeight, '', 1);
    // $pdf->SetXY($x_huruf, $y_huruf + 1.5);
    // $pdf->MultiCell($widths[4], 3, "Score", 0, 'C');
    // $pdf->SetXY($x_huruf + $widths[4], $y);

    // Angka Mutu
    $x_angka = $pdf->GetX();
    $y_angka = $pdf->GetY();
    $pdf->Cell($widths[5], $cellHeight, '', 1);
    $pdf->SetXY($x_angka, $y_angka + 1.5);
    $pdf->MultiCell($widths[5], 3, "Grade\nPoint", 0, 'C');
    $pdf->SetXY($x_angka + $widths[5], $y);

    // Pindah ke bawah
    $pdf->SetXY($x, $y + $cellHeight);
}

function tableData1($pdf, $data, $x, $y, $widths)
{
    $pdf->SetXY($x, $y + 8);
    $pdf->SetFont('Times', '', 8);
    $lineHeight = 4;

    foreach ($data as $row) {
        $pdf->SetX($x);
        $tr = new GoogleTranslate('en');
        // --- Bungkus nama ke beberapa baris sesuai batas karakter ---
        // Misal setiap 35 karakter disisipkan "\n"
        $wrappedNama = wordwrap(ucwords(strtolower($row['mat_eng'])), 39, "\n", true);
        $namaLines   = explode("\n", $wrappedNama);
        $jumlahBaris = count($namaLines);
        $tinggiBlok  = $lineHeight * $jumlahBaris;

        // No & Kode disamakan tingginya dengan total baris nama
        $pdf->Cell($widths[0], $tinggiBlok, $row['no'],   1, 0, 'C');
        $pdf->Cell($widths[1], $tinggiBlok, $row['kode'], 1, 0, 'C');

        // Cetak setiap baris nama dengan border kiri-kanan
        $xNama = $pdf->GetX();
        $yNama = $pdf->GetY();
        foreach ($namaLines as $i => $txt) {
            $border = ($i == $jumlahBaris - 1) ? 'LRB' : 'LR';
            $pdf->SetXY($xNama, $yNama + $i * $lineHeight);
            $pdf->Cell($widths[2], $lineHeight, $txt, $border, 0, 'L');
        }

        // Kolom SKS, Huruf, Angka setinggi blok nama
        $pdf->SetXY($xNama + $widths[2], $yNama);
        $pdf->Cell($widths[3], $tinggiBlok, $row['sks'],   1, 0, 'C');
        $pdf->Cell($widths[4], $tinggiBlok, $row['huruf'], 1, 0, 'C');
        $pdf->Cell($widths[5], $tinggiBlok, $row['angka'], 1, 0, 'C');

        // Pindah ke baris baru
        $pdf->Ln($tinggiBlok);
    }
}


// // ====== Cetak Tabel Kiri dan Kanan ======
// $y_start = $pdf->GetY();
// $x_kiri = 4;
// $x_kanan = 107;

tableHeader1($pdf, $x_kiri, $y_start, $widths);
tableData1($pdf, $kiri, $x_kiri, $y_start, $widths);

if (!empty($kanan)) {
    tableHeader1($pdf, $x_kanan, $y_start, $widths);
    tableData1($pdf, $kanan, $x_kanan, $y_start, $widths);
}
$pdf->SetFont('Times', 'I', 10);
$pdf->Ln(4);
$pdf->Cell(0, 5, '*) If there are any scribbles, regardless of the form/reason, this transcript will be declared invalid.', 0, 1); // Tambah jarak di bawah tabel
$pdf->SetFont('Times', '', 12);
// ====== Tambah Informasi Tambahan ======
$pdf->Ln(1);
// $pdf->SetY(240);
$tampil = $conn->query("SELECT SUM(sks) AS total_sks, SUM(nilai) AS total_mutu, COUNT(sks) AS jumlah_sks FROM transkip WHERE nim = '$nim'");
$tampil1 = $tampil->fetch_assoc();
$jumlah_mutu = $tampil1['total_mutu'];
$jumlah_sks = $tampil1['jumlah_sks'];
$total_kredit = $tampil1['total_sks'];

$ipk = $jumlah_mutu / $jumlah_sks;
$ipk_tampil = number_format($ipk, 2);

switch ($ipk) {
    case ($ipk >= 3.51 && $ipk <= 4.00):
        $predikat = "CUM LAUDE";
        break;
    case ($ipk >= 3.01 && $ipk <= 3.50):
        $predikat = "HIGHLY SATISFACTORY";
        break;
    case ($ipk >= 2.76 && $ipk <= 3.00):
        $predikat = "SATISFACTORY";
        break;
    case ($ipk >= 2.00 && $ipk <= 2.75):
        $predikat = "-";
        break;
}

$nilai = [
    ['Total Credit', $total_kredit],
    ['Commulative Achievement Index', $ipk_tampil],
    ['Graduation Status ', $predikat],
    // ['total_sks', $jumlah_sks],
    // ['total_mutu', $jumlah_mutu],

];
foreach ($nilai as $rows) {


    $pdf->SetX(9);
    $pdf->Cell(70, 5, $rows[0], 0, 0);
    $pdf->Cell(3, 5, '=', 0, 0);
    $pdf->SetFont('Times', 'B', 10);
    $pdf->Cell(0, 5, $rows[1], 0, 1);
    $pdf->SetFont('Times', '', 12);
}

// JUDUL SKRIPSI
$pdf->Ln(2);
$judul_skripsi = $data['judul'];
$judul_skripsi_en = $tr->translate($judul_skripsi);

// Judul Skripsi rata label dan isi seperti baris nilai sebelumnya
$pdf->SetX(9);
$pdf->Cell(24, 5, 'Thesis Title', 0, 0);
$pdf->Cell(3, 5, ':', 0, 0);
$x_judul = $pdf->GetX();
$y_judul = $pdf->GetY();
$pdf->SetFont('Times', '', 12);
$pdf->MultiCell(0, 5, $judul_skripsi_en, 0, 1);



// $pdf->Ln(1);
// $pdf->SetY(273);
$pdf->Ln(4);

$pdf->SetX(53);
$pdf->Cell(220, 5, 'Tasikmalaya, ' . tgl_eng($data['tanggal_ijazah']) . '', 0, 1, 'C');
$setting = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengaturan WHERE id=1"));


// ---------- Tanda Tangan Rapi (Dekan di kiri, Rektor di kanan) ----------
$pdf->SetFont('Times', 'B', 12);
$marginLeft = 8; // margin kiri sesuai SetMargins
$marginRight = 15; // margin kanan sesuai SetMargins
$pageWidth = 210; // F4 width
$colWidth = 80; // lebar blok tanda tangan
$colGap = $pageWidth - $marginLeft - $marginRight - 2 * $colWidth; // jarak antar kolom

// Baris 1: Jabatan & Fakultas (kolom kiri ke bawah)
$pdf->SetY($pdf->GetY() + 2);
$pdf->SetX($marginLeft);
$pdf->SetX($marginLeft);
$pdf->SetFont('Times', 'B', 12);
// $pdf->SetY($pdf->GetY() - 3); // naik 2 baris (7x2) agar sejajar dengan baris atas
// $pdf->SetY(1);
$pdf->Cell($colWidth, 2, "Dean", 0, 2, 'C');
$pdf->Cell($colWidth, 5, 'Faculty Of ' . eng_fakultas($fakultas) . ',', 0, 0, 'C');

$yAfterKiri = $pdf->GetY();
$pdf->SetY($pdf->GetY() - 5); // naik 2 baris (7x2) agar sejajar dengan baris atas
$pdf->SetX(15 + $colWidth + $colGap);
$pdf->Cell($colWidth, 7, "Rector,", 0, 1, 'C');
$pdf->SetY($yAfterKiri);
// Baris 3: Spasi tanda tangan
$pdf->Ln(30);
// Baris 4: Nama
$pdf->SetX($marginLeft);
$pdf->Cell($colWidth, 1, $data['nama_dekan'], 0, 0, 'C');
$pdf->SetX(18 + $colWidth + $colGap);
$pdf->Cell($colWidth, 1, $setting['nama_rektor'], 0, 1, 'C');
// Baris 5: NIPT
// $pdf->SetX(1);
// $pdf->SetY(307);
// $pdf->Ln(0.5);

$pdf->SetX(7);
$pdf->Cell($colWidth, 6, 'NIPT: ' . $data['nipt'], 0, 0, 'C');
$pdf->SetX(18 + $colWidth + $colGap);
$pdf->Cell($colWidth, 6,  $setting['nipt_rektor'], 0, 1, 'C');


$pdf->SetDrawColor(180, 180, 180); // abu-abu terang
$pdf->SetFillColor(180, 180, 180); // abu-abu terang
$pdf->SetLineWidth(0.1);

// Ukuran kotak
$fotoX = 99;
$fotoY = $pdf->GetY() - 40;
$fotoW = 30;
$fotoH = 40;
$siku = 4; // panjang garis siku (dalam mm)

// Atur ketebalan garis (optional)
$pdf->SetLineWidth(0.4);

// Kiri Atas
$pdf->Line($fotoX, $fotoY, $fotoX + $siku, $fotoY); // horizontal
$pdf->Line($fotoX, $fotoY, $fotoX, $fotoY + $siku); // vertikal

// Kanan Atas
$pdf->Line($fotoX + $fotoW, $fotoY, $fotoX + $fotoW - $siku, $fotoY); // horizontal
$pdf->Line($fotoX + $fotoW, $fotoY, $fotoX + $fotoW, $fotoY + $siku); // vertikal

// Kiri Bawah
$pdf->Line($fotoX, $fotoY + $fotoH, $fotoX + $siku, $fotoY + $fotoH); // horizontal
$pdf->Line($fotoX, $fotoY + $fotoH, $fotoX, $fotoY + $fotoH - $siku); // vertikal

// Kanan Bawah
$pdf->Line($fotoX + $fotoW, $fotoY + $fotoH, $fotoX + $fotoW - $siku, $fotoY + $fotoH); // horizontal
$pdf->Line($fotoX + $fotoW, $fotoY + $fotoH, $fotoX + $fotoW, $fotoY + $fotoH - $siku); // vertikal

// Teks “Foto” di tengah
$pdf->SetFont('Times', '', 10);
$pdf->SetXY($fotoX, $fotoY + 12);
$pdf->Cell($fotoW, 6, 'Foto', 0, 0, 'C');


$pdf->Output("I", "Transkrip_$nama.pdf");
ob_end_clean();
// ✅ Update status = 1

$id_mahasiswa = intval($data['nim']);
$conn->query("UPDATE mahasiswa SET status_transkip = 1 WHERE nim = $id_mahasiswa");

$pdf->Output('I', 'semua_transkip.pdf');
exit;
