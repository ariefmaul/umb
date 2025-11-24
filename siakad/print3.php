<?php
ini_set('memory_limit', '1024M');

ob_start();
require('../admin/fpdf/fpdf.php');
include("../koneksi.php");

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan.");
}

$id = intval($_GET['id']);

$query = $conn->query("
    SELECT 
        m.id, m.nomor_sk, m.nomor_ijazah_nasional, m.nama_lengkap, m.nik, m.nim,
        m.tempat_lahir, m.tanggal_lahir, m.fakultas, m.program_studi,
        m.tanggal_ijazah, m.tanggal_lulus,
        p.akreditasi, p.nomor, p.gelar, p.keterangan,
        f.nama AS nama_fakultas, f.id_dekan,
        d.nama AS nama_dekan, d.nomor AS nipt
    FROM mahasiswa m
    INNER JOIN prodi p ON m.program_studi = p.nama
    INNER JOIN fakultas f ON p.fakultas = f.nama
    INNER JOIN pegawai d ON f.id_dekan = d.id_pegawai
    WHERE m.id = '$id'
");

$data = $query->fetch_assoc();
if (!$data) {
    die("Data tidak ditemukan.");
}

$setting = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengaturan WHERE id=1"));

class PDF extends FPDF {}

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

// English date formatter: returns e.g. '23 July 2025'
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

$pdf = new PDF('L', 'mm', 'A4');
$bts_tinggi = 30;
$font = 11;
$pdf->SetMargins(0, 0, 0, 0);
$pdf->SetAutoPageBreak(false); // 
$pdf->AddPage();
$pdf->SetFont('Times', '', $font - 1);

// $pdf->SetXY(20, 5);
// $pdf->Cell(40, 6, 'Nomor Ijazah Nasional', 0, 0, 'L');
// $pdf->Ln(1);
// ---------- Header ----------
// $pdf->Image($setting['logo_ijazah'], 140, 5, 20, 20);


$pdf->SetXY(20, 2);
// Nomor Ijazah Nasional (ID)
$pdf->Cell(40, 6, 'Nomor Ijazah Nasional', 0, 0, 'L');
// English label (italic) below
$pdf->SetFont('', 'I');
$pdf->SetXY(20, 2 + 4);
$pdf->Cell(40, 5, 'National Diploma Number', 0, 0, 'L');
$pdf->SetFont('', '');
// Value for Nomor Ijazah Nasional (aligned slightly lower to match two-line label)
$pdf->SetXY(70, 2 + 1);
$pdf->Cell(80, 6, ': ' . $data['nomor_ijazah_nasional'], 0, 0, 'L');

// Nomor S.K Pendirian (ID)
$pdf->SetXY(20, 10);
$pdf->Cell(40, 6, 'Nomor S.K Pendirian', 0, 0, 'L');
// English label split into two lines (italic)
$pdf->SetFont('', 'I');
$pdf->SetXY(20, 10 + 4);
$pdf->Cell(40, 5, 'Decree Number of Establishment', 0, 2, 'L');
// $pdf->Cell(40, 1, 'Establishment', 0, 0, 'L');
$pdf->SetFont('', '');
// Value for Nomor S.K Pendirian
$pdf->SetXY(70, 10 + 2);
$pdf->Cell(80, 6, ': ' . $data['nomor_sk'], 0, 1, 'L');

$pdf->SetXY(132, $bts_tinggi + 21);
$pdf->SetFont('Times', 'Bi', $font);
// $pdf->Cell(40, 6, 'CERTIFICATE', 0, 1, 'C');
$pdf->SetFont('Times', 'B', 20);

$pdf->SetXY(132, $bts_tinggi + 20);
// $pdf->SetTextColor(255, 215, 0);
// $pdf->Cell(40, 6, 'IJAZAH', 0, 1, 'C');
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Times', '', $font);
// ---------- Biodata ----------
$pdf->SetY($bts_tinggi + 25);
// $pdf->Cell(170, 7, "Batas Awal", 0, 0, "C");
$pdf->Ln(1);
$lineHeight = 5;
function row_data($pdf, $label_id, $label_en, $isi, $sub = '')
{
    $font = 11;
    global $lineHeight;
    $smallLine = $lineHeight - 1; // lebih rapat

    $pdf->SetX(50);
    $y = $pdf->GetY();

    // Baris Indonesia
    $pdf->Cell(70, $smallLine, $label_id . '/' . $label_en, 0, 2, 'L');


    $pdf->SetXY(77 + 70, $y - 3);
    $pdf->Cell(5, $lineHeight + $smallLine, ':', 0, 0, 'T');

    // Isi
    $pdf->SetXY(77 + 70 + 5, $y - 3);
    // Print main value in italic except for Akreditasi Program Studi

    $pdf->Cell(90, $lineHeight + $smallLine, $isi . '/' . $sub, 0, 1, 'T');

    // If there's an extra sub-line (e.g. accreditation number), print it smaller and italic below the main value
    if (!empty($sub)) {
        // Print sub-line in italic, slightly smaller, and allow wrapping
        // $pdf->SetFont('Times', 'I', $font - 1);
        if (trim($label_id) === 'Akreditasi Program Studi') {
            $pdf->SetFont('Times', '', $font);
        } else {
            $pdf->SetFont('Times', 'I', $font);
        }
        // $pdf->SetX(80 + 70 + 5);
        // $pdf->Cell(90, 0, $sub, 0, 1, 'L');
        $pdf->SetFont('Times', '', $font);
    }
}



// Contoh penggunaan
row_data($pdf, 'Nama', 'Name', $data['nama_lengkap']);
row_data($pdf, 'Nomor Induk Kependudukan', 'National Identity Number', $data['nik']);
$placeDateOfBirth = $data['tempat_lahir'] . ', ' . tgl_indo($data['tanggal_lahir']);
$gab_fakultas = $data['fakultas'] . ' / ' . $data['program_studi'] . ' (' . kode_prodi($data['program_studi']) . ')';
$gab_eng = eng_fakultas($data['fakultas']) . ' / ' . eng_prodi($data['program_studi']);
row_data(
    $pdf,
    'Tempat, Tanggal Lahir',
    'Place, Date of Birth',
    $placeDateOfBirth,
    $data['tempat_lahir'] . ', ' . tgl_eng($data['tanggal_lahir']) // Add English subline for Date of Birth
);
row_data($pdf, 'Nomor Induk Mahasiswa', 'Student Identification Number', $data['nim']);
row_data($pdf, 'Fakultas / Program Studi', 'Faculty / Study Program', $gab_fakultas, $gab_eng);
// row_data($pdf, 'Program Studi', 'Study Program', $data['program_studi'], eng_prodi($data['program_studi']));
row_data($pdf, 'Akreditasi Program Studi', 'Accreditation of Study Program', $data['akreditasi'] . ' ' . $data['nomor']);

// ---------- Pernyataan Kelulusan ----------
$tanggalLulus = tgl_indo($data['tanggal_lulus']);
$jarak = 6;

// $pdf->SetY($bts_tinggi + 90);
$pdf->SetY($bts_tinggi + 60);
$pdf->Ln(2);
$pdf->SetX(38);
$pdf->SetFont('Times', '', $font);
$pdf->Cell(170, 7, "telah memenuhi seluruh persyaratan akademik yang telah ditentukan dan dinyatakan", 0, 0, 'R');
$pdf->SetFont('Times', 'B', $font);
$pdf->Cell(15, 7, " LULUS ", 0, 1, 'R');

// English translation under the statement (italic, smaller)
$pdf->SetFont('Times', 'I', $font);
$pdf->SetXY(12, $bts_tinggi + 60 + $jarak);
$pdf->Cell(170, 7, "has fulfilled all academic requirements and is officially", 0, 0, 'R');
$pdf->SetFont('Times', 'BI', $font - 2);
// $pdf->SetX(198);
$pdf->Cell(21, 7, " GRADUATED ", 0, 1, 'R');

// $pdf->SetY(119);
$pdf->Ln(-2);
$pdf->SetX(87);
$pdf->SetFont('Times', '', $font);
$pdf->Cell(60, 6, "pada tanggal", 0, 0, 'R');
// $pdf->SetX(149);
$pdf->SetFont('Times', 'B', $font - 2);
$pdf->Cell(24, 6, $tanggalLulus . '.', 0, 1, 'R');

// English translation for date line
$pdf->SetFont('Times', 'I', $font);
// $pdf->Ln(3);
// $pdf->SetX(100);

$pdf->SetX(134);
// $pdf->Cell(15, 1, " | ", 0, 0, 'C');
$pdf->Cell(5, 1, "on", 0, 0, 'C');
$pdf->SetFont('Times', 'BI', $font - 1);
// $pdf->Cell(0, 2, 'September 30, 2001', 0, 1, 'L');
$pdf->Cell(0, 2, tgl_eng($data['tanggal_lulus']) . '.', 0, 1, 'L');

// ---------- Gelar Akademik ----------

$pdf->SetFont('Times', '', $font);
$pdf->Ln(5);
$pdf->SetX(40);
$pdf->Cell(220, 0, "Kepadanya diberikan Ijazah dan gelar akademik", 0, 0, 'C');
// English translation under degree awarding line
$pdf->SetFont('Times', 'I', $font);
$pdf->Ln(3);
$pdf->SetX(40);
$pdf->Cell(220, 2, "Therefore, it is hereby awarded the certificate and conferred the academic degree of", 0, 1, 'C');

$pdf->SetFont('Times', 'B', $font + 4);
$pdf->Ln(7);
$pdf->SetX(40);
$pdf->Cell(220, 0, strtoupper($data['keterangan']) . ' (' . $data['gelar'] . ')', 0, 1, 'C');
$pdf->SetFont('Times', '', $font);

// $pdf->SetY(134 + 6 + 6);
$pdf->Ln(7);
$pdf->SetX(40);
$pdf->Cell(220, 0, 'beserta segala hak dan kewajiban yang melekat pada gelar tersebut', 0, 1, 'C');
// English translation under rights line
$pdf->SetFont('Times', 'I', $font);
$pdf->SetX(40);
$pdf->Cell(220, 7, 'with all the rights responsibilities it entaiils.', 0, 1, 'C');

$pdf->SetFont('Times', '', $font);
$pdf->Ln(-1);
$pdf->SetX(42);
$pdf->Cell(217, 5, 'Diberikan di Tasikmalaya, ' . tgl_indo($data['tanggal_ijazah']) . '.', 0, 1, 'C');
// English translation for place/date of award (use English month names)
$pdf->SetFont('Times', 'I', $font);
$pdf->SetX(42);
$pdf->Cell(217, 2, 'Issued in Tasikmalaya on, ' . tgl_eng($data['tanggal_ijazah']) . '.', 0, 1, 'C');
// ---------- Tanda Tangan ----------
$pdf->SetY(157);
$pdf->SetX(40);
$pdf->SetFont('Times', 'B', $font);
$pdf->Cell(110, 7, 'Dekan/Dean', 0, 0, 'C');


// Geser rektor ke kanan 8 mm
$pdf->SetX(40 + 110 + 8);
$pdf->Cell(110, 7, 'Rektor/Rector,', 0, 0, 'C');
$pdf->SetXY(40, 161);
$pdf->Ln(2);
$pdf->SetX(40);
$pdf->SetFont('Times', '', $font);
$pdf->Cell(110, 2, 'Fakultas' . $data['nama_fakultas'] . ' / Faculty Of ' . eng_fakultas($data['nama_fakultas']), 0, 0, 'C');


$pdf->Cell(110, 7, '', 0, 0, 'C'); // Tambahan kosong agar baris tetap sejajar

$pdf->SetY(171);
$pdf->Ln(21);
$pdf->SetFont('Times', 'B', $font);
$pdf->SetX(40);
$pdf->Cell(110, 7, $data['nama_dekan'], 0, 0, 'C');

// Geser nama rektor ke kanan
$pdf->SetX(40 + 110 + 8);
$pdf->Cell(110, 7, $setting['nama_rektor'], 0, 1, 'C');

$pdf->SetFont('Times', 'B', $font);
$pdf->SetY(197);
$pdf->SetX(40);
$pdf->Cell(110, 6, 'NIPT: ' . $data['nipt'], 0, 0, 'C');

// Geser NIPT rektor ke kanan
$pdf->SetX(40 + 110 + 8);
$pdf->Cell(110, 6,  $setting['nipt_rektor'], 0, 1, 'C');


$pdf->SetDrawColor(180, 180, 180); // abu-abu terang
$pdf->SetFillColor(180, 180, 180); // abu-abu terang
$pdf->SetLineWidth(0.1);

// Ukuran kotak
$fotoX = 147;
$fotoY = $pdf->GetY() - 42;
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


ob_end_clean();
// ✅ Update status = 1
$id_mahasiswa = intval($data['id']);
$conn->query("UPDATE mahasiswa SET status = 1 WHERE id = $id_mahasiswa");
$pdf->Output('I', 'ijazah_' . $data['nama_lengkap'] . '.pdf');
exit;
