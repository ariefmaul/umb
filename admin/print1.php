<?php
ini_set('memory_limit', '1024M');
ob_start();
require('fpdf/fpdf.php');
include("../koneksi.php");

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan.");
}

$id = intval($_GET['id']);

// Ambil data mahasiswa
$query = $conn->query("
    SELECT 
        m.id, m.nomor_sk, m.nomor_ijazah_nasional, m.nama_lengkap, m.nik, m.nim,
        m.tempat_lahir, m.tanggal_lahir, m.fakultas, m.program_studi,
        m.tanggal_ijazah, m.tanggal_lulus, m.status,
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
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $tgl = date('j', strtotime($tanggal));
    $bln = date('n', strtotime($tanggal));
    $thn = date('Y', strtotime($tanggal));
    return $tgl . ' ' . $bulan[$bln] . ' ' . $thn;
}
$lineHeight = 6;
function row_data($pdf, $label, $isi)
{
    global $lineHeight;
    $pdf->SetX(80);
    $pdf->Cell(70, $lineHeight, $label, 0, 0, 'L');
    $pdf->Cell(5, $lineHeight, ':', 0, 0, 'L');
    $pdf->Cell(90, $lineHeight, $isi, 0, 1, 'L');
}

$pdf = new PDF('L', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Times', '', 12);

// ---------- Header ----------
$pdf->Image($setting['logo_ijazah'], 140, 5, 20, 20);
$pdf->SetXY(200, 13);
$pdf->Cell(40, 6, 'Nomor Ijazah Nasional', 0, 0, 'L');
$pdf->SetX(240);
$pdf->Cell(80, 6, ':' . $data['nomor_ijazah_nasional'], 0, 1, 'L');
$pdf->SetXY(200, 20);
$pdf->Cell(40, 6, 'Nomor Sk Pendirian', 0, 0, 'L');
$pdf->SetX(240);
$pdf->Cell(80, 6, ':' . $data['nomor_sk'], 0, 1, 'L');
$pdf->SetXY(132, 31);
$pdf->SetFont('Times', 'B', 22);
$pdf->Cell(40, 6, 'UNIVERSITAS MAYASARI BAKTI', 0, 1, 'C');
$pdf->SetFont('Times', 'B', 20);
$pdf->SetXY(132, 40);
$pdf->Cell(40, 6, 'IJAZAH', 0, 1, 'C');
$pdf->SetFont('Times', '', 12);

// ---------- Biodata ----------
$pdf->SetY(50);
row_data($pdf, 'Nama', $data['nama_lengkap']);
row_data($pdf, 'Nomor Induk Kependudukan', $data['nik']);
row_data($pdf, 'Tempat / Tanggal Lahir', $data['tempat_lahir'] . ', ' . tgl_indo($data['tanggal_lahir']));
row_data($pdf, 'Nomor Induk Mahasiswa', $data['nim']);
row_data($pdf, 'Fakultas', $data['fakultas']);
row_data($pdf, 'Program Studi', $data['program_studi']);
row_data($pdf, 'Akreditasi Program Studi', $data['akreditasi']);
$pdf->SetX(155);
$pdf->Cell(120, $lineHeight, $data['nomor'], 0, 1, 'L');

// ---------- Pernyataan Kelulusan ----------
$tanggalLulus = tgl_indo($data['tanggal_lulus']);
$pdf->SetY(101);
$pdf->SetX(50);
$pdf->Cell(170, 7, "telah memenuhi seluruh persyaratan akademik yang telah ditentukan dan dinyatakan", 0, 0, 'R');
$pdf->SetFont('Times', 'B', 14);
$pdf->Cell(19, 7, " LULUS ", 0, 0, 'R');
$pdf->SetFont('Times', '', 12);
$pdf->Cell(140, 7, "pada tanggal", 0, 0, 'R');
$pdf->SetFont('Times', 'B', 12);
$pdf->Cell(40, 7, $tanggalLulus, 0, 1, 'L');

// ---------- Gelar Akademik ----------
$pdf->SetFont('Times', '', 12);
$pdf->SetX(40);
$pdf->Cell(220, 5, "Kepadanya diberikan ijazah dan gelar akademik", 0, 1, 'C');
$pdf->Ln(1);
$pdf->SetFont('Times', 'B', 14);
$pdf->SetX(40);
$pdf->Cell(220, 10, strtoupper($data['keterangan']) . ' (' . strtoupper($data['gelar']) . ')', 0, 1, 'C');
$pdf->SetFont('Times', '', 12);
$pdf->SetX(40);
$pdf->Cell(220, 5, 'beserta segala hak dan kewajiban yang melekat pada gelar tersebut.', 0, 1, 'C');
$pdf->SetX(42);
$pdf->Cell(220, 5, 'diberikan di Tasikmalaya ' . tgl_indo($data['tanggal_ijazah']), 0, 1, 'C');

// ---------- Tanda Tangan ----------
$pdf->Ln(5);
$pdf->SetY(142);
$pdf->SetFont('Times', 'B', 14);
$pdf->SetX(40);
$pdf->Cell(110, 7, 'Dekan', 0, 1, 'C');
$pdf->SetX(40);
$pdf->Cell(110, 7, 'Fakultas ' . $data['nama_fakultas'], 0, 0, 'C');
$pdf->Cell(110, 7, 'Rektor,', 0, 1, 'C');
$pdf->Ln(18);
$pdf->SetFont('Times', 'BU', 14);
$pdf->SetX(40);
$pdf->Cell(110, 7, $data['nama_dekan'], 0, 0, 'C');
$pdf->Cell(110, 7, $setting['nama_rektor'], 0, 1, 'C');
$pdf->SetFont('Times', 'B', 14);
$pdf->SetX(40);
$pdf->Cell(110, 6, 'NIPT: ' . $data['nipt'], 0, 0, 'C');
$pdf->Cell(110, 6, 'NIPT: ' . $setting['nipt_rektor'], 0, 1, 'C');

// ---------- Kotak Foto ----------
$fotoX = 143;
$fotoY = 153;
$fotoW = 24;
$fotoH = 32;
$pdf->Rect($fotoX, $fotoY, $fotoW, $fotoH);
$pdf->SetFont('Times', '', 10);
$pdf->SetXY($fotoX, $fotoY + $fotoH + 1);

// ✅ Update status jika belum dicetak
if ($data['status'] == 0) {
    $conn->query("UPDATE mahasiswa SET status = 1 WHERE id = $id");
}

ob_end_clean();
$pdf->Output('I', 'ijazah_' . $data['nama_lengkap'] . '.pdf');
exit;
