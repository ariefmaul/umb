<?php
header('Content-Type: application/json');
include("../koneksi.php");

if (!isset($_POST['id'])) {
    echo json_encode(['error' => 'ID tidak ditemukan']);
    exit;
}

$id = intval($_POST['id']);
$q = mysqli_query($conn, "SELECT * FROM documents WHERE id = $id");

if (!$q) {
    echo json_encode(['error' => 'Query error: ' . mysqli_error($conn)]);
    exit;
}

$data = mysqli_fetch_assoc($q);
echo json_encode($data);
