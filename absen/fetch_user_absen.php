<?php
// Set header untuk respons JSON
header('Content-Type: application/json');
date_default_timezone_set("Asia/Jakarta");

// --- Koneksi Database ---
include("koneksi.php"); // Pastikan file ini berisi $conn

// Cek koneksi
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Koneksi database gagal: ' . $conn->connect_error]);
    exit();
}

// --- Ambil Parameter Filter dari Request GET ---
$userId = $_GET['user_id'] ?? null;
$filterMonth = $_GET['month'] ?? null; // Format: MM
$filterYear = $_GET['year'] ?? null;   // Format: YYYY

// Validasi user_id (penting!)
if (!$userId) {
    echo json_encode(['status' => 'error', 'message' => 'User ID tidak ditemukan.']);
    $conn->close();
    exit();
}

// --- Bangun Query SQL ---
$sql = "SELECT
            ar.id AS id_absen,
            ar.user_id,
            u.nama AS nama_pegawai, -- Asumsi: 'nama_lengkap' di tabel 'users'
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
        JOIN
            users u ON ar.user_id = u.id -- Sesuaikan dengan nama tabel user dan kolom ID user Anda
        WHERE
            ar.user_id = ?";

$params = [$userId];
$types = "i"; // 'i' for integer (user_id)

// Tambahkan filter bulan dan tahun jika disediakan
if ($filterMonth && $filterYear) {
    $sql .= " AND MONTH(ar.timestamp) = ? AND YEAR(ar.timestamp) = ?";
    $params[] = $filterMonth;
    $params[] = $filterYear;
    $types .= "ss"; // 's' for string for month and year
} else {
    // Default to current month and year if no filter is provided
    $sql .= " AND MONTH(ar.timestamp) = ? AND YEAR(ar.timestamp) = ?";
    $params[] = date('m');
    $params[] = date('Y');
    $types .= "ss";
}


$sql .= " ORDER BY ar.timestamp ASC"; // Urutkan berdasarkan tanggal termuda ke tertua

// --- Siapkan dan Eksekusi Prepared Statement ---
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyiapkan statement: ' . $conn->error]);
    $conn->close();
    exit();
}

// Bind parameter
$stmt->bind_param($types, ...$params);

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
