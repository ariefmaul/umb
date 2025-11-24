<?php
include("../../koneksi.php");

// Pastikan permintaan POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];

    // Validasi ID
    if (empty($id)) {
        echo "ID tidak boleh kosong.";
        exit;
    }

    // Hapus user dari database
    $hapus = $conn->query("DELETE FROM fakultas WHERE id_fakultas='$id'");

    if ($hapus) {
        echo "success";
    } else {
        echo "Gagal menghapus data: " . $conn->error;
    }
} else {
    echo "Metode tidak valid.";
}
