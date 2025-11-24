<?php
session_start();
include("koneksi.php");

$id = $_SESSION['user_id'];
$field = $_POST['field'];
$value = $_POST['value'];

$allowedFields = ['nama', 'username', 'password', 'jabatan'];

// Validasi field yang diperbolehkan
if (!in_array($field, $allowedFields)) {
    echo json_encode(['status' => 'error', 'message' => 'Field tidak valid']);
    exit;
}

// Jika yang diupdate adalah password, hash dulu
if ($field === 'password') {
    $value = password_hash($value, PASSWORD_DEFAULT);
}

// Prepare statement update
$stmt = $conn->prepare("UPDATE users SET $field = ? WHERE id = ?");
$stmt->bind_param("si", $value, $id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal update']);
}
exit;
