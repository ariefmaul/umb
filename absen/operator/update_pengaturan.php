<?php
include("../koneksi.php"); // sesuaikan path koneksi.php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $jam_masuk_akhir = mysqli_real_escape_string($conn, $_POST['jam_masuk_akhir']);
    $jam_pulang_awal = mysqli_real_escape_string($conn, $_POST['jam_pulang_awal']);
    $latitude        = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude       = mysqli_real_escape_string($conn, $_POST['longitude']);
    $radius          = mysqli_real_escape_string($conn, $_POST['radius']);

    // Query update
    $sql = "UPDATE pengaturan_absen 
            SET batas_masuk = '$jam_masuk_akhir',
                pulang      = '$jam_pulang_awal',
                lat         = '$latitude',
                lang        = '$longitude',
                toleran     = '$radius'
            WHERE id = 1";

    if (mysqli_query($conn, $sql)) {
        echo "success"; // biar bisa dicek di fetch JS
    } else {
        http_response_code(500);
        echo "error: " . mysqli_error($conn);
    }
} else {
    http_response_code(405); // method not allowed
    echo "Method tidak diizinkan";
}
