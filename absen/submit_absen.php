<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting();

include("koneksi.php");

header('Content-Type: application/json');
date_default_timezone_set("Asia/Jakarta");

$ambil_pengaturan = $conn->query("SELECT * FROM pengaturan_absen");
$pengaturan = $ambil_pengaturan->fetch_assoc();

function sendJsonResponse($status, $message, $data = [])
{
    echo json_encode(['status' => $status, 'message' => $message, 'data' => $data]);
    exit();
}

// Fungsi Upload File
function uploadFile($fileInputName, $targetDir, $prefix, $isRequired = true)
{
    if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] !== UPLOAD_ERR_OK) {
        if ($isRequired) {
            return ['success' => false, 'message' => 'File ' . $fileInputName . ' gagal diunggah.'];
        }
        return ['success' => true, 'path' => ''];
    }

    $file = $_FILES[$fileInputName];
    $fileName = uniqid($prefix) . '_' . time() . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
    $targetPath = $targetDir . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['success' => false, 'message' => 'Gagal menyimpan file ' . $file['name'] . '.'];
    }
    return ['success' => true, 'path' => $targetPath];
}
date_default_timezone_set("Asia/Jakarta");
$tanggal = date('Y-m-d');
$waktu = date('H:i:s');
$id = $_SESSION['user_id'];
$latitude = $_POST['latitude'] ?? '';
$longitude = $_POST['longitude'] ?? '';
if ($_POST['status_absen'] == 'dinasDiluar') {
    $status_absen = 'Dinas Di Luar';
} elseif ($_POST['status_absen'] == 'izin') {
    $status_absen = 'Izin';
} elseif ($_POST['status_absen'] == 'sakit') {
    $status_absen = 'Sakit';
} else {
    $status_absen = 'Masuk';
}


$deskripsi = $_POST['deskripsi_tugas'] ?? '';
$nomor = $_POST['nomor_surat'] ?? '';
$waktu_manual = $_POST['manual_time'] ?? '';
$kepada = $_POST['izin_kepada'] ?? '';
$alasan = $_POST['alasan_izin'] ?? '';  // Nama POST dari frontend pakai 'alasanIzin'
$jam_kerja = $_POST['jam_kerja'] ?? '';
$is_draft = ($_POST['is_draft'] ?? 'false') === 'true';

if ($waktu > $pengaturan['batas_masuk'] && $jam_kerja == 'Di Dalam Jam Kerja') {
    // if ($waktu > '07:00:00' && $jam_kerja == 'Di Dalam Jam Kerja') {
    $absen = 'Terlambat';
} else {
    $absen = 'Masuk';
}

$lokasiOtomatisDiluar = ($status_absen !== 'Masuk' && !empty($status_absen));

// Validasi Dasar
if (!$id) sendJsonResponse('error', 'User ID tidak valid.');
if (empty($latitude) || empty($longitude)) sendJsonResponse('error', 'Lokasi tidak terdeteksi.');

// Direktori Upload
$targetDir = "uploads/";
if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

// Upload Selfie
$uploadSelfieResult = uploadFile('selfie', $targetDir, 'selfie_', !$is_draft);
if (!$uploadSelfieResult['success']) sendJsonResponse('error', $uploadSelfieResult['message']);
$selfiePath = $uploadSelfieResult['path'];

// Siapkan Data untuk Database
$dataToSave = [
    'user_id' => $id,
    'timestamp' => date('H:i:s'),
    'latitude' => $latitude,
    'longitude' => $longitude,
    'location_status' => $lokasiOtomatisDiluar ? 'Diluar Kampus' : 'Dalam Kampus',
    'attendance_type' => $lokasiOtomatisDiluar ? $status_absen : 'Masuk',
    'selfie_path' => $selfiePath,
    'jam_kerja' => $jam_kerja,
    'tanggal' => $tanggal,
    'is_draft' => ($is_draft ? 1 : 0),
    'deskripsi_tugas' => '',
    'nomor_surat' => '',
    'surat_dinas_path' => '',
    'izin_kepada' => '',
    'alasan_izin' => '',
    'surat_sakit_path' => '',
    'status_absen' => $absen,
];

// Proses Status Absen Diluar Kampus
if ($lokasiOtomatisDiluar) {
    switch ($status_absen) {
        case 'Dinas Di Luar':
            $dataToSave['deskripsi_tugas'] = $deskripsi;
            $dataToSave['nomor_surat'] = $nomor;
            if (!empty($waktu_manual)) $dataToSave['timestamp'] = date('Y-m-d') . ' ' . $waktu_manual . ':00';

            if (!$is_draft) {
                if (empty($deskripsi)) sendJsonResponse('error', 'Deskripsi Tugas wajib diisi.');
                if (empty($nomor)) sendJsonResponse('error', 'Nomor Surat wajib diisi.');
                if (empty($waktu_manual)) sendJsonResponse('error', 'Waktu Manual wajib diisi.');
            }

            $uploadDinasResult = uploadFile('upload_surat_dinas', $targetDir, 'surat_dinas_', !$is_draft);
            if (!$uploadDinasResult['success']) sendJsonResponse('error', $uploadDinasResult['message']);
            $dataToSave['surat_dinas_path'] = $uploadDinasResult['path'];
            break;

        case 'Izin':
            $dataToSave['izin_kepada'] = $kepada;
            $dataToSave['alasan_izin'] = $alasan;

            if (!$is_draft) {
                if (empty($kepada)) sendJsonResponse('error', 'Izin Kepada wajib diisi.');
                if (empty($alasan)) sendJsonResponse('error', 'Alasan Izin wajib diisi.');
            }
            break;

        case 'Sakit':
            $uploadSakitResult = uploadFile('upload_surat_sakit', $targetDir, 'surat_sakit_', !$is_draft);
            if (!$uploadSakitResult['success']) sendJsonResponse('error', $uploadSakitResult['message']);
            $dataToSave['surat_sakit_path'] = $uploadSakitResult['path'];
            break;

        default:
            if (!$is_draft) sendJsonResponse('error', 'Status absen tidak valid.');
            break;
    }
} else {
    // Di dalam kampus harus pilih jam kerja
    if (!$is_draft && empty($jam_kerja)) sendJsonResponse('error', 'Jam Kerja wajib dipilih.');
}



$pilih = $conn->query("SELECT * FROM absen_records WHERE user_id = '$id' AND tanggal = '$tanggal'");
// $cek = $pilih->fetch_assoc();
if ($pilih->num_rows < 1) {
    $stmt = $conn->prepare("
    INSERT INTO absen_records (
        user_id, timestamp, latitude, longitude, location_status,
        attendance_type, selfie_path, jam_kerja, is_draft,
        deskripsi_tugas, nomor_surat, surat_dinas_path,
        izin_kepada, alasan_izin, surat_sakit_path, tanggal, status_absen
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?,?)
");

    if (!$stmt) sendJsonResponse('error', 'DB Prepare Error: ' . $conn->error);

    $stmt->bind_param(
        "isddssssissssssss",
        $dataToSave['user_id'],
        $dataToSave['timestamp'],
        $dataToSave['latitude'],
        $dataToSave['longitude'],
        $dataToSave['location_status'],
        $dataToSave['attendance_type'],
        $dataToSave['selfie_path'],
        $dataToSave['jam_kerja'],
        $dataToSave['is_draft'],
        $dataToSave['deskripsi_tugas'],
        $dataToSave['nomor_surat'],
        $dataToSave['surat_dinas_path'],
        $dataToSave['izin_kepada'],
        $dataToSave['alasan_izin'],
        $dataToSave['surat_sakit_path'],
        $dataToSave['tanggal'],
        $dataToSave['status_absen']
    );

    if ($stmt->execute()) {
        sendJsonResponse('success', $is_draft ? 'Draft berhasil disimpan.' : 'Absen masuk berhasil direkam.');
    } else {
        sendJsonResponse('error', 'Gagal menyimpan data: ' . $stmt->error);
    }
} else {
    $jam = date('H:i:s');
    $alasanPulang = $_POST['alasan_pulang'] ?? '';
    $coba = $pilih->fetch_assoc();

    // CEK jika absensi pertama adalah "Diluar Kampus" -> Tidak boleh absen pulang
    if ($coba['location_status'] == 'Diluar Kampus') {
        sendJsonResponse('warning', "Anda Sudah Melakukan Absen");
        exit;
    }

    if ($jam <= $pengaturan['pulang']) {
        sendJsonResponse('warning', 'Anda Sudah Absen', 'Tunggu waktu pulang ya :)');
        exit;
    } else {
        if ($coba['status_absen'] == 'Lengkap') {
            sendJsonResponse('success', 'Anda telah Absen Pulang', 'Selamat Beraktivitas di rumah :)');
        } else {

            $stmt = $conn->prepare("
                UPDATE absen_records SET
                    foto_pulang = ?,
                    jam_pulang = ?,
                    lang_pulang = ?,
                    long_pulang = ?,
                    alasan_pulang = ?,
                    status_absen = 'Lengkap'
                WHERE user_id = ? AND tanggal = ?
            ");
            if (!$stmt) sendJsonResponse('error', 'DB Prepare Error: ' . $conn->error);

            $stmt->bind_param(
                "sssssss",
                $selfiePath,
                $jam,
                $latitude,
                $longitude,
                $alasanPulang,
                $id,
                $tanggal
            );

            if ($stmt->execute()) {
                sendJsonResponse('success', $is_draft ? 'Draft berhasil disimpan.' : 'Absen pulang berhasil direkam.');
            } else {
                sendJsonResponse('error', 'Gagal menyimpan data: ' . $stmt->error);
            }
        }
    }
}


$stmt->close();
$conn->close();
