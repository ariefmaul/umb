<?php
include("../../koneksi.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];

    // Validasi ID
    if (empty($id)) {
        echo "ID tidak boleh kosong.";
        exit;
    }

    // Cek apakah dosen ini dipakai sebagai dekan di fakultas
    $cek = $conn->query("SELECT * FROM fakultas WHERE id_dekan = '$id'");
    if ($cek && $cek->num_rows > 0) {
        echo "Dosen tidak bisa dihapus karena sedang menjabat sebagai Dekan.";
        exit;
    }

    // Jika aman, hapus dosennya
    $hapus = $conn->query("DELETE FROM pegawai WHERE id_pegawai = '$id'");

    if ($hapus) {
        echo "success";
    } else {
        echo "Gagal menghapus data: " . $conn->error;
    }
} else {
    echo "Metode tidak valid.";
}
