<?php
include 'koneksi.php';

$sql = "SELECT pg.*, pa.nama_kegiatan AS kegiatan
        FROM pengeluaran_anggaran pg
        LEFT JOIN pencairan_anggaran pc ON pg.pencairan_id = pc.id
        LEFT JOIN pengajuan_anggaran pa ON pc.pengajuan_id = pa.id
        ORDER BY pg.tanggal_pengeluaran DESC";

$res = mysqli_query($conn, $sql);
$data = mysqli_fetch_all($res, MYSQLI_ASSOC);

header('Content-Type: application/json');
echo json_encode($data);
