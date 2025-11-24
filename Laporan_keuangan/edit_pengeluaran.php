<?php
include 'koneksi.php';
$id = $_POST['edit_id'];
$jenis = $_POST['edit_jenis'];
$tg = $_POST['edit_tanggal'];
$jum = $_POST['edit_jumlah'];
if (!empty($_FILES['edit_bukti']['name'])) {
    $file = $_FILES['edit_bukti'];
    $fn = time() . '_' . $file['name'];
    $dest = 'bukti/' . $fn;
    move_uploaded_file($file['tmp_name'], $dest);
    $sql = "UPDATE pengeluaran_anggaran SET jenis_pengeluaran='$jenis', tanggal_pengeluaran='$tg', jumlah='$jum', bukti_pengeluaran='$dest' WHERE id='$id'";
} else {
    $sql = "UPDATE pengeluaran_anggaran SET jenis_pengeluaran='$jenis', tanggal_pengeluaran='$tg', jumlah='$jum' WHERE id='$id'";
}
echo mysqli_query($conn, $sql) ? '1' : '0';
