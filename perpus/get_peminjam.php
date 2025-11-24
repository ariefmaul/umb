<?php
header('Content-Type: application/json');
include '../koneksi.php'; // sesuaikan path koneksi

$results = [];

$term = isset($_POST['nim']) ? $conn->real_escape_string($_POST['nim']) : '';

// Ambil data peminjam unik dari tabel peminjaman
$query = "SELECT DISTINCT nim, nama FROM peminjaman WHERE status_pinjam = 'pinjam'";
if ($term !== '') {
    $query .= " AND (nama LIKE '%$term%' OR nim LIKE '%$term%')";
}
$query .= " ORDER BY nama ASC";

$result = $conn->query($query);
while ($row = $result->fetch_assoc()) {
    $results[] = [
        'id' => $row['nim'],
        'text' => $row['nama'] . ' (' . $row['nim'] . ')'
    ];
}

echo json_encode(['results' => $results]);
