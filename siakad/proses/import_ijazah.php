<?php
error_reporting(E_ALL);

include("../../koneksi.php");
require '../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

function getMySQLDateFormat($date)
{
    if (!empty($date)) {
        $tanggal = str_ireplace("/", "-", trim($date));
        $tgls = explode(" ", $tanggal);
        $tgl  = explode("-", $tgls[0]);

        if (count($tgl) === 3) {
            $mysqlDate = $tgl[2] . "-" . $tgl[1] . "-" . $tgl[0];
            if (count($tgls) === 2) {
                $mysqlDate .= " " . $tgls[1];
            }
        } else {
            $mysqlDate = "";
        }
    } else {
        $mysqlDate = "";
    }
    return $mysqlDate;
}

if (isset($_POST['import'])) {
    $file = $_FILES['file']['tmp_name'];

    if ($_FILES['file']['size'] > 0) {
        try {


            $spreadsheet = IOFactory::load($file);
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            $jumlah_update = 0;
            $jumlah_insert = 0;
            $update_nama   = [];

            foreach ($rows as $index => $data) {
                if ($index == 0) continue; // lewati header

                // ===== Cek baris kosong =====
                // jika semua kolom kosong, skip baris
                if (
                    empty(array_filter($data, fn($v) => trim($v) !== ''))
                ) {
                    continue; // <-- inilah kunci
                }

                $judul        = $conn->real_escape_string($data[0]);
                $nomor_sk     = $conn->real_escape_string($data[1]);
                $no_transkip    = $conn->real_escape_string($data[2]);
                $nomor_ijazah = $conn->real_escape_string($data[3]);
                $nik          = str_replace("'", '', $data[4]);
                $nim          = str_replace("'", '', $data[5]);
                $nama         = $conn->real_escape_string($data[6]);
                $tempat       = $conn->real_escape_string($data[7]);
                $tgl_lahir    = getMySQLDateFormat($data[8]);
                $fakultas     = $conn->real_escape_string($data[9]);
                $prodi        = $conn->real_escape_string($data[10]);
                $tgl_ijazah   = getMySQLDateFormat($data[11]);
                $tgl_lulus    = getMySQLDateFormat($data[12]);

                $cek = $conn->query("SELECT * FROM mahasiswa WHERE nik = '$nik'");

                if ($cek->num_rows > 0) {
                    $row = $cek->fetch_assoc();

                    if (
                        $row['judul'] != $judul ||
                        $row['no_transkip'] != $no_transkip ||
                        $row['nomor_sk'] != $nomor_sk ||
                        $row['nomor_ijazah_nasional'] != $nomor_ijazah ||
                        $row['nama_lengkap'] != $nama ||
                        $row['tempat_lahir'] != $tempat ||
                        $row['tanggal_lahir'] != $tgl_lahir ||
                        $row['fakultas'] != $fakultas ||
                        $row['program_studi'] != $prodi ||
                        $row['tanggal_ijazah'] != $tgl_ijazah ||
                        $row['tanggal_lulus'] != $tgl_lulus ||
                        $row['nim'] != $nim
                    ) {
                        $update = "UPDATE mahasiswa SET
                        judul = '$judul',
                        no_transkip = '$no_transkip',
                        nomor_sk = '$nomor_sk',
                        nomor_ijazah_nasional = '$nomor_ijazah',
                        nama_lengkap = '$nama',
                        tempat_lahir = '$tempat',
                        tanggal_lahir = '$tgl_lahir',
                        fakultas = '$fakultas',
                        program_studi = '$prodi',
                        tanggal_ijazah = '$tgl_ijazah',
                        tanggal_lulus = '$tgl_lulus',
                        nim = '$nim'
                        WHERE nik = '$nik'";
                        $conn->query($update);
                        $jumlah_update++;
                        $update_nama[] = $nama;
                    }
                } else {
                    $insert = "INSERT INTO mahasiswa (
                    judul, nomor_sk, no_transkip, nomor_ijazah_nasional, nama_lengkap, tempat_lahir, tanggal_lahir,
                    fakultas, program_studi, tanggal_ijazah, tanggal_lulus, nik, nim
                ) VALUES (
                    '$judul','$nomor_sk','$no_transkip', '$nomor_ijazah', '$nama', '$tempat', '$tgl_lahir',
                    '$fakultas', '$prodi', '$tgl_ijazah', '$tgl_lulus', '$nik', '$nim'
                )";
                    $conn->query($insert);
                    $jumlah_insert++;
                }
            }

            $nama_baru = implode(', ', $update_nama);
            $pesan = "Data berhasil diimport!\\n";
            $pesan .= "Jumlah data baru ditambahkan: $jumlah_insert\\n";
            $pesan .= "Jumlah data diupdate: $jumlah_update";
            if ($jumlah_update > 0) {
                $pesan .= "\\nNama yang diupdate: $nama_baru";
            }

            echo "<script>alert('$pesan'); window.location.href='../admin_transkip.php';</script>";
        } catch (Exception $e) {
            echo ('Terjadi Error:' . $e->getMessage());
        }
    } else {
        echo "<script>alert('File kosong!'); window.history.back();</script>";
    }
}
