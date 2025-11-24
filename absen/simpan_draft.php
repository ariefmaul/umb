<?php
include("koneksi.php");
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $deskripsi = $_POST['deskripsi_tugas'] ?? '';
    $nomor_surat = $_POST['nomor_surat'] ?? '';
    $izin_kepada = $_POST['izin_kepada'] ?? '';
    $alasan_izin = $_POST['alasan_izin'] ?? '';
    $aksi = $_POST['aksi']; // draft atau kirim

    if ($aksi === "draft") {
        $sql = "UPDATE absen_records 
                SET deskripsi_tugas=?, nomor_surat=?, izin_kepada=?, alasan_izin=?, is_draft=1 
                WHERE id=?";
    } else {
        $sql = "UPDATE absen_records 
                SET deskripsi_tugas=?, nomor_surat=?, izin_kepada=?, alasan_izin=?, is_draft=0 
                WHERE id=?";
    }

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $deskripsi, $nomor_surat, $izin_kepada, $alasan_izin, $id);
    $success = $stmt->execute();

    if ($success) {
        echo json_encode([
            "status" => "success",
            "message" => $aksi === "draft" ? "Data berhasil disimpan sebagai draft." : "Data berhasil dikirim."
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Terjadi kesalahan saat menyimpan data."
        ]);
    }
}
