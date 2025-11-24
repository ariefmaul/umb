<?php
include("../koneksi.php");

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
if ($id > 0) {
    // Ambil nama file untuk dihapus dari folder
    $q = mysqli_query($conn, "SELECT filename FROM documents WHERE id=$id");
    $row = mysqli_fetch_assoc($q);
    if ($row && !empty($row['filename'])) {
        $file = '../uploads/' . $row['filename'];
        if (file_exists($file)) {
            unlink($file);
        }
    }
    $del = mysqli_query($conn, "DELETE FROM documents WHERE id=$id");
    if ($del) {
        echo 'berhasil';
    } else {
        echo 'gagal';
    }
} else {
    echo 'ID tidak valid';
}
