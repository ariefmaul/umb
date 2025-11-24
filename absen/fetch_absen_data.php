<?php
// Set header untuk respons JSON
header('Content-Type: application/json');
date_default_timezone_set("Asia/Jakarta");


include("koneksi.php");

if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Koneksi database gagal: ' . $conn->connect_error]);
    exit();
}

// --- Ambil Parameter Filter dari Request GET ---
$filterStatus = $_GET['status'] ?? '';
$filterDate = $_GET['date'] ?? '';

$sql = "SELECT
            ar.id AS id_absen,
            ar.user_id,
            u.nama AS nama_pegawai, -- Asumsi ada kolom nama_lengkap di tabel users
            ar.timestamp,
            ar.latitude,
            ar.longitude,
            ar.location_status,
            ar.attendance_type,
            ar.selfie_path,
            ar.jam_kerja,
            ar.is_draft,
            ar.deskripsi_tugas,
            ar.nomor_surat,
            ar.surat_dinas_path,
            ar.izin_kepada,
            ar.alasan_izin,
            ar.surat_sakit_path
        FROM
            absen_records ar
        INNER JOIN
            users u ON ar.user_id = u.id -- Sesuaikan dengan nama tabel user dan kolom ID user Anda
        WHERE 1=1"; // Kondisi WHERE dasar agar mudah menambahkan filter

$params = [];
$types = "";

// Tambahkan filter status
if (!empty($filterStatus)) {
    if ($filterStatus === 'Dalam Kampus' || $filterStatus === 'Diluar Kampus') {
        $sql .= " AND ar.location_status = ?";
        $params[] = $filterStatus;
        $types .= "s";
    } else if ($filterStatus === 'dinasDiluar' || $filterStatus === 'izin' || $filterStatus === 'sakit') {
        $sql .= " AND ar.attendance_type = ?";
        $params[] = $filterStatus;
        $types .= "s";
    } else if ($filterStatus === 'draft') {
        $sql .= " AND ar.is_draft = 1"; // Jika ingin melihat hanya draft
    }
}

// Tambahkan filter tanggal
if (!empty($filterDate)) {
    $sql .= " AND DATE(ar.timestamp) = ?";
    $params[] = $filterDate;
    $types .= "s";
}

// Urutkan data terbaru ke terlama
$sql .= " ORDER BY ar.timestamp DESC";

// --- Siapkan dan Eksekusi Prepared Statement ---
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyiapkan statement: ' . $conn->error]);
    $conn->close();
    exit();
}

// Bind parameter jika ada
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

// Eksekusi query
if ($stmt->execute()) {
    $result = $stmt->get_result();
    $absenData = [];
    while ($row = $result->fetch_assoc()) {
        $absenData[] = $row;
    }
    echo json_encode(['status' => 'success', 'data' => $absenData]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal mengambil data absen: ' . $stmt->error]);
}

// Tutup statement dan koneksi
$stmt->close();
$conn->close();
