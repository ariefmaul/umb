<?php
include("../koneksi.php");
// session_start();

function clean($str)
{
    global $conn;
    return $conn->real_escape_string(trim($str));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi == 'tambah') {
        $kode = clean($_POST['kode_buku']);
        $judul = clean($_POST['judul']);
        $penulis = clean($_POST['penulis']);
        $penerbit = clean($_POST['penerbit']);
        $tahun = intval($_POST['tahun']);
        $stok = intval($_POST['stok']);

        $conn->query("INSERT INTO buku (kode_buku, judul, penulis, penerbit, tahun, stok) 
                      VALUES ('$kode', '$judul', '$penulis', '$penerbit', $tahun, $stok)");
        echo json_encode(['status' => 'success', 'pesan' => 'Data buku ditambahkan']);
        exit;
    } elseif ($aksi == 'update') {
        $id = intval($_POST['id']);
        $kode = clean($_POST['kode_buku']);
        $judul = clean($_POST['judul']);
        $penulis = clean($_POST['penulis']);
        $penerbit = clean($_POST['penerbit']);
        $tahun = intval($_POST['tahun']);
        $stok = intval($_POST['stok']);

        $conn->query("UPDATE buku SET 
            kode_buku = '$kode',
            judul = '$judul',
            penulis = '$penulis',
            penerbit = '$penerbit',
            tahun = $tahun,
            stok = $stok
            WHERE id = $id");
        echo json_encode(['status' => 'success', 'pesan' => 'Data buku diperbarui']);
        exit;
    } elseif ($aksi == 'hapus') {
        $id = intval($_POST['id']);
        $conn->query("DELETE FROM buku WHERE id = $id");
        echo json_encode(['status' => 'success', 'pesan' => 'Data buku dihapus']);
        exit;
    } elseif ($aksi == 'import') {
        require '../vendor/autoload.php';
        $file = $_FILES['file_excel']['tmp_name'];

        if (!$file) {
            echo json_encode(['status' => 'error', 'pesan' => 'File tidak ditemukan']);
            exit;
        }

        try {
            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::load($file);
            $sheet = $reader->getActiveSheet()->toArray();

            foreach ($sheet as $i => $row) {
                if ($i == 0) continue; // skip header
                list($kode, $judul, $penulis, $penerbit, $tahun, $stok) = $row;
                $kode = clean($kode);
                $judul = clean($judul);
                $penulis = clean($penulis);
                $penerbit = clean($penerbit);
                $tahun = intval($tahun);
                $stok = intval($stok);

                $conn->query("INSERT INTO buku (kode_buku, judul, penulis, penerbit, tahun, stok)
                              VALUES ('$kode', '$judul', '$penulis', '$penerbit', $tahun, $stok)");
            }
            echo json_encode(['status' => 'success', 'pesan' => 'Import selesai']);
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'pesan' => 'Gagal membaca file Excel']);
        }
        exit;
    }
}

// Jika bukan POST dan aksi hapus tidak valid, tampilkan error
http_response_code(400);
echo json_encode(['status' => 'error', 'pesan' => 'Aksi tidak valid']);
exit;
