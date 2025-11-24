<?php
header('Content-Type: application/json');
include '../koneksi.php'; // sesuaikan path koneksi.php

$results = [];

if (isset($_GET['peminjam'])) {
    // Jika untuk pengembalian buku
    $nim = $conn->real_escape_string($_GET['peminjam']);
    $result = $conn->query("SELECT id, buku FROM peminjaman 
                            WHERE nim = '$nim' AND status_pinjam = 'pinjam' 
                            ORDER BY tanggal_pinjam DESC");

    while ($row = $result->fetch_assoc()) {
        $results[] = [
            'id' => $row['buku'], // value saat submit
            'text' => $row['buku'] // yang ditampilkan di dropdown
        ];
    }

    echo json_encode(['results' => $results]);
    exit;
}

// Jika untuk peminjaman (Select2 autocomplete)
$term = isset($_GET['term']) ? $conn->real_escape_string($_GET['term']) : '';
$query = "SELECT id, judul FROM buku";
if ($term !== '') {
    $query .= " WHERE judul LIKE '%$term%'";
}
$query .= " ORDER BY judul ASC";

$result = $conn->query($query);
while ($row = $result->fetch_assoc()) {
    $results[] = [
        'id' => $row['judul'],
        'text' => $row['judul']
    ];
}

echo json_encode(['results' => $results]);
