<?php
ini_set('memory_limit', '1024M');
set_time_limit(300);

require('../admin/fpdf/fpdf.php');
include("../koneksi.php");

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



$pdf = new PDF('L', 'mm', 'A4');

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
    WHERE m.status IS NULL
");
function row_data($pdf, $label_id, $label_en, $isi, $sub = '')
{
    $font = 12;

    // ----------------------------
    // Layout & ukuran kolom
    // ----------------------------
    $margin_kiri   = 85;   // posisi awal kolom label
    $lebar_label   = 60;   // lebar kolom label (kiri)
    $lebar_titik   = 5;    // lebar kolom titik dua
    $x_isi         = $margin_kiri + $lebar_label + $lebar_titik;

    // ----------------------------
    // Simpan posisi awal
    // ----------------------------
    $y_awal = $pdf->GetY() + 0.3; // dikurangi sedikit biar rapat

    // ==========================================================
    // Label (selalu dua baris)
    // ==========================================================
    $pdf->SetFont('Times', '', $font);
    $pdf->SetX($margin_kiri);
    $pdf->Cell($lebar_label, 4, $label_id, 0, 2, 'L'); // tinggi dikurangi

    $pdf->SetFont('Times', 'I', $font - 1);
    $pdf->Cell($lebar_label, 3, $label_en, 0, 0, 'L');

    // Titik dua sejajar di tengah label
    $pdf->SetFont('Times', '', $font);
    $pdf->SetXY($margin_kiri + $lebar_label, $y_awal + 1.2);
    $pdf->Cell($lebar_titik, 5, ':', 0, 0, 'C');

    // ==========================================================
    // Isi (berdasarkan ada/tidaknya sub)
    // ==========================================================
    if (empty($sub)) {
        // hanya isi Indonesia → sejajar titik dua
        $pdf->SetFont('Times', '', $font);
        $pdf->SetXY($x_isi, $y_awal + 2);
        $pdf->Cell(0, 4.5, $isi, 0, 2, 'L');
    } else {
        // dua baris isi (Indo + Inggris)
        $pdf->SetFont('Times', '', $font);
        $pdf->SetXY($x_isi, $y_awal + 0.3);
        $pdf->Cell(0, 3.5, $isi, 0, 2, 'L');

        $pdf->SetFont('Times', 'I', $font - 1);
        $pdf->SetX($x_isi);
        $pdf->Cell(0, 3.2, $sub, 0, 2, 'L');
    }

    // ==========================================================
    // Spasi antarbaris (lebih rapat)
    // ==========================================================
    $pdf->Ln(0.5);
}
function eng_fakultas($fakultas)
{
    $map = [
        'Teknik' => 'Engineering',
        'Ekonomi dan Bisnis' => 'Economics and Business',
        'Hukum' => 'Law',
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
        'Teknik Informatika' => '55201',
        'Manajemen' => '61201',
        'Teknik Mesin' => '21201',
        'Teknik Mekatronika' => '21204',
        'Bisnis Digital' => '61316',
        'Hukum' => '74207',
        'Akuntansi Keuangan Lembaga Syariah' => '62301',
        'Usaha Perjalanan Wisata' => '93304',
        'Kewirausahaan' => '94202',

        // Tambahkan prodi lain sesuai kebutuhan
    ];
    return $map[$prodi] ?? '';
}
$setting = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengaturan WHERE id=1"));
ob_end_clean();
while ($data = $query->fetch_assoc()) {

    $pdf->SetMargins(0, 0, 0, 0);
    $pdf->SetAutoPageBreak(false); // 
    // $pdf->AddPage();
    $pdf->SetFont('Times', '', 11);

    $bts_tinggi = 29;
    $font = 11;
    $pdf->SetMargins(0, 0, 0, 0);
    $pdf->SetAutoPageBreak(false); // 
    $pdf->AddPage();
    $pdf->SetFont('Times', '', $font - 1);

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







    // Contoh penggunaan
    row_data($pdf, 'Nama', 'Name', $data['nama_lengkap']);
    row_data($pdf, 'Nomor Induk Kependudukan', 'National Identity Number', $data['nik']);
    $placeDateOfBirth = $data['tempat_lahir'] . ', ' . tgl_indo($data['tanggal_lahir']);
    $gab_fakultas = $data['fakultas'] . ' / (' . kode_prodi($data['program_studi']) . ') ' . $data['program_studi'];
    $gab_eng = eng_fakultas($data['fakultas']) . ' / (' . kode_prodi($data['program_studi']) . ') ' . eng_prodi($data['program_studi']);
    row_data(
        $pdf,
        'Tempat, Tanggal Lahir',
        'Place, Date of Birth',
        $placeDateOfBirth,
        $data['tempat_lahir'] . ', ' . tgl_eng($data['tanggal_lahir']) // Add English subline for Date of Birth
    );
    row_data($pdf, 'Nomor Induk Mahasiswa', 'Student Identification Number', $data['nim']);
    row_data($pdf, 'Fakultas / (Kode) Program Studi', 'Faculty / (Code) Study Program', $gab_fakultas, $gab_eng);
    // row_data($pdf, 'Program Studi', 'Study Program', $data['program_studi'], eng_prodi($data['program_studi']));
    row_data($pdf, 'Akreditasi Program Studi', 'Accreditation of Study Program', $data['akreditasi'] . ' ' . $data['nomor']);

    // ---------- Pernyataan Kelulusan ----------
    $tanggalLulus = tgl_indo($data['tanggal_lulus']);
    $jarak = 6;

    // $pdf->SetY($bts_tinggi + 90);
    $pdf->SetY($bts_tinggi + 70);
    $pdf->Ln(2);
    $pdf->SetX(38);
    $pdf->SetFont('Times', '', $font);
    $pdf->Cell(170, 7, "telah memenuhi seluruh persyaratan akademik yang telah ditentukan dan dinyatakan", 0, 0, 'R');
    $pdf->SetFont('Times', 'B', $font);
    $pdf->Cell(15, 7, " LULUS ", 0, 1, 'R');

    // English translation under the statement (italic, smaller)
    $pdf->SetFont('Times', 'I', $font);
    $pdf->SetXY(12, $bts_tinggi + 70 + $jarak);
    $pdf->Cell(170, 6, "has fulfilled all academic requirements and is officially", 0, 0, 'R');
    $pdf->SetFont('Times', 'BI', $font - 2);
    $pdf->Cell(21, 6, " GRADUATED ", 0, 1, 'R');
    // Tambah sedikit spasi antarbaris
    $pdf->Ln(-2);

    // Baris bahasa Indonesia
    $pdf->SetFont('Times', '', $font);
    $teks_id = "pada tanggal " . tgl_indo($data['tanggal_lulus']) . ".";
    $pdf->Cell(0, 6, $teks_id, 0, 1, 'C'); // 'C' = Center

    // Baris bahasa Inggris (italic)
    $pdf->SetFont('Times', 'I', $font);
    $teks_en = "on " . tgl_eng($data['tanggal_lulus']) . ".";
    $pdf->Cell(0, 2, $teks_en, 0, 1, 'C'); // Tengah juga

    // ---------- Gelar Akademik ----------

    $pdf->SetFont('Times', '', $font);
    $pdf->Ln(3);
    $pdf->SetX(40);
    $pdf->Cell(220, 0, "Kepadanya diberikan Ijazah dan gelar akademik", 0, 0, 'C');
    // English translation under degree awarding line
    $pdf->SetFont('Times', 'I', $font);
    $pdf->Ln(3);
    $pdf->SetX(40);
    $pdf->Cell(220, 2, "Therefore, it is hereby awarded the certificate and conferred the academic degree of", 0, 1, 'C');

    $pdf->SetFont('Times', 'B', $font + 4);
    $pdf->Ln(5);
    // $pdf->SetX(40);
    $pdf->Cell(0, 0, strtoupper($data['keterangan']) . ' (' . $data['gelar'] . ')', 0, 1, 'C');
    $pdf->SetFont('Times', '', $font);

    // $pdf->SetY(134 + 6 + 6);
    $pdf->Ln(6);
    // $pdf->SetX(40);
    $pdf->Cell(0, 0, 'beserta segala hak dan kewajiban yang melekat pada gelar tersebut', 0, 1, 'C');
    // English translation under rights line
    $pdf->SetFont('Times', 'I', $font);
    // $pdf->SetX(40);
    $pdf->Cell(0, 7, 'with all the rights responsibilities it entaiils.', 0, 1, 'C');

    $pdf->SetFont('Times', '', $font);
    $pdf->Ln(-1);
    // $pdf->SetX(42);
    $pdf->Cell(0, 5, 'Diberikan di Tasikmalaya, ' . tgl_indo($data['tanggal_ijazah']) . '.', 0, 1, 'C');
    // English translation for place/date of award (use English month names)
    $pdf->SetFont('Times', 'I', $font);
    // $pdf->SetX(42);
    $pdf->Cell(0, 2, 'Issued in Tasikmalaya on, ' . tgl_eng($data['tanggal_ijazah']) . '.', 0, 1, 'C');
    // ---------- Tanda Tangan ----------
    $pdf->SetY(157);
    $pdf->SetFont('Times', 'B', $font);

    // --- Kolom Dekan / Dean ---
    $colWidth = 110;  // lebar kolom tanda tangan
    $colGap = 8;      // jarak antar kolom

    // Posisi awal kolom kiri (Dekan)
    $xDek = 40;
    $xRek = $xDek + $colWidth + $colGap;

    // === Baris 1: Jabatan (Dekan / Dean) ===
    $pdf->SetX($xDek);
    $pdf->Cell($colWidth / 2, 7, 'Dekan', 0, 0, 'R'); // teks Indonesia rata kanan

    $pdf->SetFont('Times', 'BI', $font);
    $pdf->Cell($colWidth / 2, 7, '/ Dean', 0, 0, 'L'); // teks Inggris miring

    // === Baris 1: Jabatan (Rektor / Rector) ===
    $pdf->SetX($xRek);
    $pdf->SetFont('Times', 'B', $font);
    $pdf->Cell($colWidth / 2, 7, 'Rektor', 0, 0, 'R');

    $pdf->SetFont('Times', 'BI', $font);
    $pdf->Cell($colWidth / 2, 7, '/ Rector,', 0, 1, 'L'); // pindah ke baris berikut

    // === Baris 2: Fakultas (di bawah Dekan) ===
    $pdf->SetY(161);
    $pdf->SetX($xDek);
    // ---------- Tanda Tangan ----------
    $pdf->SetY(157);
    $pdf->SetFont('Times', 'B', $font);

    // --- Pengaturan posisi kolom ---
    $colWidth = 110; // lebar area tiap kolom tanda tangan
    $colGap = 8;     // jarak antar kolom
    $xDek = 40;      // posisi awal kolom kiri (Dekan)
    $xRek = $xDek + $colWidth + $colGap; // posisi kolom kanan (Rektor)

    // === Baris 1: Jabatan ===
    $pdf->SetX($xDek);
    $pdf->Cell($colWidth / 2, 7, 'Dekan', 0, 0, 'R');
    $pdf->SetFont('Times', 'BI', $font);
    $pdf->Cell($colWidth / 2, 7, '/ Dean', 0, 0, 'L');

    // Kolom kanan (Rektor)
    $pdf->SetX($xRek);
    $pdf->SetFont('Times', 'B', $font);
    $pdf->Cell($colWidth / 2, 7, 'Rektor', 0, 0, 'R');
    $pdf->SetFont('Times', 'BI', $font);
    $pdf->Cell($colWidth / 2, 7, '/ Rector,', 0, 1, 'L');

    // === Baris 2: Fakultas (di bawah Dekan, tengah sejajar) ===

    $pdf->SetY(162); // sedikit lebih turun agar proporsional
    $pdf->SetFont('Times', '', $font);

    // Prepare Indonesian and English faculty texts
    $fak_id = 'Fakultas ' . $data['nama_fakultas'];
    $fak_en_text = 'Faculty of ' . eng_fakultas('Ekonomi dan Bisnis');

    // Print Indonesian faculty name centered within the Dean column
    $pdf->SetX($xDek);
    $pdf->Cell($colWidth, 6, $fak_id, 0, 1, 'C');

    // Print English faculty name (italic) centered below
    $pdf->SetFont('Times', 'I', $font);
    $pdf->SetX($xDek);
    $pdf->Cell($colWidth, 1, $fak_en_text, 0, 1, 'C');

    $pdf->SetFont('Times', '', $font);

    // (opsional) jika ingin Rektor punya baris fakultas sendiri, bisa tambahkan blok serupa dengan $xRek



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


    // ✅ Update status = 1
    $id_mahasiswa = intval($data['id']);
    $conn->query("UPDATE mahasiswa SET status = 1 WHERE id = $id_mahasiswa");
}

$pdf->Output('I', 'semua_ijazah.pdf');
exit;
