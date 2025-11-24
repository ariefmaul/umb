<?php
include 'koneksi.php';
$id = $_POST['id'];
echo mysqli_query($conn, "DELETE FROM pengeluaran_anggaran WHERE id='$id'") ? '1' : '0';
