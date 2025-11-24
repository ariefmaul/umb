<?php
session_start();
include("../koneksi.php");

header('Content-Type: application/json');
$response = ['success' => false];

if (!isset($_SESSION['id'])) {
    $response['error'] = 'Sesi tidak valid.';
    echo json_encode($response);
    exit;
}

$id_upload = $_SESSION['id'];

// Ambil dan sanitasi data POST
$region           = mysqli_real_escape_string($conn, $_POST['region'] ?? '');
$bidang           = mysqli_real_escape_string($conn, $_POST['bidang'] ?? '');
$no_kerjasama     = mysqli_real_escape_string($conn, $_POST['noKerjaSama'] ?? '');
$jenis            = mysqli_real_escape_string($conn, $_POST['jenis'] ?? '');
$unit             = mysqli_real_escape_string($conn, $_POST['unit'] ?? '');
$subtansi         = mysqli_real_escape_string($conn, $_POST['subtansi'] ?? '');
$dasar            = mysqli_real_escape_string($conn, $_POST['dasar'] ?? '');
$pihak_2          = mysqli_real_escape_string($conn, $_POST['pihak_2'] ?? '');
$alamat           = mysqli_real_escape_string($conn, $_POST['alamat'] ?? '');
$penanda_1        = mysqli_real_escape_string($conn, $_POST['penanda_1'] ?? '');
$jabatan_1        = mysqli_real_escape_string($conn, $_POST['jabatan_1'] ?? '');
$penanda_2        = mysqli_real_escape_string($conn, $_POST['penanda_2'] ?? '');
$jabatan_2        = mysqli_real_escape_string($conn, $_POST['jabatan_2'] ?? '');
$tanggal_ttd      = mysqli_real_escape_string($conn, $_POST['tanggal_ttd'] ?? '');
$tanggal_berakhir = mysqli_real_escape_string($conn, $_POST['tanggal_berakhir'] ?? '');
date_default_timezone_set("Asia/Jakarta");
$uploaded_at      = date('Y-m-d H:i:s');

// Upload file jika ada

$filename = '';
if (!empty($_FILES['file']['name'])) {
    $originalName = basename($_FILES['file']['name']);
    $target_dir = "../uploads/";
    $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $baseName = pathinfo($originalName, PATHINFO_FILENAME);
    $safeBase = preg_replace('/[^a-zA-Z0-9_-]/', '_', $baseName); // hindari karakter aneh
    $target_file = $target_dir . $safeBase . '.' . $fileExt;

    // Validasi ekstensi file
    $allowed_ext = ['pdf', 'docx', 'xlsx'];
    if (!in_array($fileExt, $allowed_ext)) {
        $response['error'] = "Format file tidak diizinkan. Hanya PDF, DOCX, XLSX.";
        echo json_encode($response);
        exit;
    }

    // Validasi ukuran file (maks 5MB)
    $max_size = 5 * 1024 * 1024; // 5MB
    if ($_FILES['file']['size'] > $max_size) {
        $response['error'] = "Ukuran file maksimal 5MB.";
        echo json_encode($response);
        exit;
    }

    // Pastikan folder upload ada
    if (!is_dir($target_dir)) {
        if (!mkdir($target_dir, 0777, true)) {
            $response['error'] = "Folder upload tidak dapat dibuat.";
            echo json_encode($response);
            exit;
        }
    }

    $i = 1;
    while (file_exists($target_file)) {
        $target_file = $target_dir . $safeBase . '_' . $i . '.' . $fileExt;
        $i++;
    }

    $filename = basename($target_file);

    if ($_FILES['file']['error'] === UPLOAD_ERR_OK) {
        if (!move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
            $response['error'] = "Gagal memindahkan file ke folder upload.";
            echo json_encode($response);
            exit;
        }
    } else {
        $phpFileUploadErrors = array(
            0 => 'Tidak ada error, file berhasil diupload.',
            1 => 'Ukuran file melebihi upload_max_filesize di php.ini.',
            2 => 'Ukuran file melebihi MAX_FILE_SIZE di form HTML.',
            3 => 'File hanya terupload sebagian.',
            4 => 'Tidak ada file yang diupload.',
            6 => 'Folder temporary hilang.',
            7 => 'Gagal menulis file ke disk.',
            8 => 'Ekstensi PHP menghentikan upload file.'
        );
        $err = $_FILES['file']['error'];
        $response['error'] = isset($phpFileUploadErrors[$err]) ? $phpFileUploadErrors[$err] : 'Error upload file.';
        echo json_encode($response);
        exit;
    }
} else {
    $response['error'] = "File belum dipilih.";
    echo json_encode($response);
    exit;
}

// Simpan ke database
$query = "INSERT INTO documents (
    filename, region, bidang, no_kerjasama, unit, jenis, subtansi,
    dasar, pihak_2, alamat, penanda_1, jabatan_1, penanda_2, jabatan_2,
    tanggal_ttd, tanggal_berakhir, uploaded_at, id_upload
) VALUES (
    '$filename', '$region', '$bidang', '$no_kerjasama', '$unit', '$jenis', '$subtansi',
    '$dasar', '$pihak_2', '$alamat', '$penanda_1', '$jabatan_1', '$penanda_2', '$jabatan_2',
    '$tanggal_ttd', '$tanggal_berakhir', '$uploaded_at', '$id_upload'
)";

if (mysqli_query($conn, $query)) {
    $response['success'] = true;
} else {
    $response['error'] = "Gagal menyimpan data: " . mysqli_error($conn);
}

echo json_encode($response);
