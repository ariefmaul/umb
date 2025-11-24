<?php
include 'koneksi.php';
$aksi = $_POST['aksi'];

if ($aksi == 'tambah') {
    $pengajuan_id = $_POST['pengajuan_id'];
    $tanggal = $_POST['tanggal'];
    $jumlah = $_POST['jumlah'];
    $catatan = $_POST['catatan'];

    $query = mysqli_query($conn, "INSERT INTO pencairan_anggaran (pengajuan_id, tanggal_pencairan, jumlah, catatan)
                                VALUES ('$pengajuan_id', '$tanggal', '$jumlah', '$catatan')");
    echo $query ? 'success' : 'Gagal menambah';
}

if ($aksi == 'edit') {
    $id = $_POST['edit_id'];
    $tanggal = $_POST['edit_tanggal'];
    $jumlah = $_POST['edit_jumlah'];
    $catatan = $_POST['edit_catatan'];

    $query = mysqli_query($conn, "UPDATE pencairan_anggaran SET 
    tanggal_pencairan='$tanggal', jumlah='$jumlah', catatan='$catatan'
    WHERE id='$id'");
    echo $query ? 'success' : 'Gagal update';
}

if ($aksi == 'hapus') {
    $id = $_POST['id'];
    $query = mysqli_query($conn, "DELETE FROM pencairan_anggaran WHERE id='$id'");
    echo $query ? 'success' : 'Gagal hapus';
}
