<?php
header('Content-Type: application/json');
include '../koneksi.php';

// Ambil data pengunjung (mahasiswa/dosen) dari tabel kunjungan, urutkan terbaru
$sql = "SELECT DISTINCT nim, nama FROM kunjungan ORDER BY id DESC LIMIT 100";
$result = $conn->query($sql);
$data = [];
while ($row = $result->fetch_assoc()) {
    $text = $row['nama'] . ' (' . $row['nim'] . ')';
    $data[] = [
        'id' => $row['nim'],
        'text' => $text
    ];
}
echo json_encode(['results' => $data]);
