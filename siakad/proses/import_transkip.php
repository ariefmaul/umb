<?php
include("../../koneksi.php");
include("../../vendor/autoload.php");

use PhpOffice\PhpSpreadsheet\IOFactory;

if (isset($_POST['import'])) {
    $file = $_FILES['file']['tmp_name'];

    if ($_FILES['file']['size'] > 0) {
        $spreadsheet = IOFactory::load($file);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        foreach ($rows as $index => $data) {
            if ($index == 0 || count($data) < 5) continue;

            $nim = str_replace("'", "", $data[0]);
            $kode = $conn->real_escape_string($data[1]);
            $mata = $conn->real_escape_string($data[2]);
            $eng = $conn->real_escape_string($data[3]);
            $sks = $conn->real_escape_string($data[4]);
            $huruf = $conn->real_escape_string($data[5]);
            $nilai = $conn->real_escape_string($data[6]);
            $cari = $conn->query("SELECT * FROM mahasiswa WHERE nim = '$nim'");
            // echo $cari->num_rows;
            if ($cari->num_rows == 0) {
                echo "<script>alert('NIM $nim tidak sesuai!'); window.history.back();</script>";
                exit;
            }
            $conn->query("INSERT INTO transkip (nim, kode, sks, huruf, nilai, mata_kuliah, mat_eng) 
                          VALUES ('$nim', '$kode', '$sks', '$huruf', '$nilai', '$mata', '$eng')");
        }
        // echo $conn;
        echo "<script>alert('Data Berhasil Di Import!!'); window.history.back();</script>";
    } else {
        echo "<script>alert('File kosong!'); window.history.back();</script>";
    }
}
