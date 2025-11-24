<?php
include 'koneksi.php';

$keg   = $_POST['pencairan_id'];
$jenis = $_POST['jenis'];
$tg    = $_POST['tanggal'];
$jum   = $_POST['jumlah'];
$file  = $_FILES['bukti'];

// Cek folder
$uploadDir = 'bukti/';
if (!is_dir($uploadDir)) {
  mkdir($uploadDir, 0777, true);
}

// Rename dan pindahkan file
$fn = time() . '_' . basename($file['name']);
$dest = $uploadDir . $fn;

if (move_uploaded_file($file['tmp_name'], $dest)) {
  $sql = "INSERT INTO pengeluaran_anggaran 
              (pencairan_id, jenis_pengeluaran, tanggal_pengeluaran, jumlah, bukti_pengeluaran) 
            VALUES 
              ('$keg', '$jenis', '$tg', '$jum', '$dest')";

  $result = mysqli_query($conn, $sql);
  echo $result ? '1' : '0';
} else {
  echo '0';
}
