<?php
header('Content-Type: application/json');
include '../koneksi.php';

$response = ['status' => 'error', 'pesan' => 'Aksi tidak dikenali.'];

if (!isset($_POST['aksi'])) {
    echo json_encode($response);
    exit;
}

$aksi = $_POST['aksi'];

// Fungsi membersihkan input
function clean($val)
{
    global $conn;
    return $conn->real_escape_string(trim($val));
}

// Waktu sekarang
date_default_timezone_set("Asia/Jakarta");
$tanggal = date('Y-m-d');
$created_at = date('Y-m-d H:i:s');

if ($aksi == 'kunjungan') {
    $nama   = clean($_POST['nama'] ?? '');
    $nim    = clean($_POST['nim'] ?? '');
    $nomor  = clean($_POST['nomor'] ?? '');
    $prodi  = clean($_POST['prodi'] ?? '-'); // default prodi kosong
    $status = clean($_POST['status'] ?? '');
    $tujuan = clean($_POST['tujuan'] ?? 'Baca'); // default tujuan membaca

    if ($nama && $nim && $nomor && $status && $tujuan) {
        $insert = $conn->query("INSERT INTO kunjungan (nama, nim, nomor, prodi, status, tujuan, tanggal, created_at) 
                                VALUES ('$nama', '$nim', '$nomor', '$prodi', '$status', '$tujuan', '$tanggal', '$created_at')");
        if ($insert) {
            $response = ['status' => 'success', 'pesan' => 'Data kunjungan berhasil dicatat.'];
        } else {
            $response['pesan'] = 'Gagal menyimpan data kunjungan.';
        }
    } else {
        $response['pesan'] = 'Data kunjungan tidak lengkap.';
    }
} elseif ($aksi == 'pinjam') {
    $nama     = clean($_POST['nama'] ?? '');
    $nim      = clean($_POST['nim'] ?? '');
    $nomor    = clean($_POST['nomor'] ?? '');
    $prodi    = clean($_POST['prodi'] ?? '');
    $status   = clean($_POST['status'] ?? '');
    $buku     = clean($_POST['namaBuku'] ?? '');
    $tujuan = clean($_POST['tujuan'] ?? 'Meminjam'); // default tujuan membaca



    if ($nama && $nim && $nomor && $prodi && $buku && $status) {
        $insert = $conn->query("INSERT INTO peminjaman (nama, nim, nomor, prodi, status, buku, tanggal_pinjam, status_pinjam) 
                                VALUES ('$nama', '$nim', '$nomor', '$prodi', '$status', '$buku', '$tanggal', 'pinjam')");
        $tambah = $conn->query("INSERT INTO kunjungan (nama, nim, nomor, prodi, status, tujuan, tanggal, created_at) 
                                VALUES ('$nama', '$nim', '$nomor', '$prodi', '$status', '$tujuan', '$tanggal', '$created_at')");

        if ($insert) {
            $response = ['status' => 'success', 'pesan' => 'Peminjaman buku berhasil dicatat.'];
        } else {
            $response['pesan'] = 'Gagal menyimpan data peminjaman.';
        }
    } else {
        $response['pesan'] = 'Data peminjaman tidak lengkap.';
    }
} elseif ($aksi == 'kembali') {
    $nim  = clean($_POST['peminjam'] ?? '');
    $buku     = clean($_POST['buku'] ?? '');

    $nama     = clean($_POST['nama'] ?? '');
    $nim      = clean($_POST['nim'] ?? '');
    $nomor    = clean($_POST['nomor'] ?? '');
    $prodi    = clean($_POST['prodi'] ?? '');
    $status   = clean($_POST['status'] ?? '');
    $tujuan = clean($_POST['tujuan'] ?? 'Mengembalikan'); // default tujuan membaca


    if ($nim && $buku) {
        $update = $conn->query("UPDATE peminjaman 
                                SET status_pinjam = 'kembali', tanggal_kembali = '$tanggal' 
                                WHERE nim = '$nim' AND buku = '$buku' AND status_pinjam = 'pinjam' 
                                ORDER BY tanggal_pinjam DESC LIMIT 1");
        $tambah = $conn->query("INSERT INTO kunjungan (nama, nim, nomor, prodi, status, tujuan, tanggal, created_at) 
                                VALUES ('$nama', '$nim', '$nomor', '$prodi', '$status', '$tujuan', '$tanggal', '$created_at')");


        if ($update && $conn->affected_rows > 0) {
            $response = ['status' => 'success', 'pesan' => 'Pengembalian buku berhasil dicatat.'];
        } else {
            $response['pesan'] = 'Data peminjaman tidak ditemukan atau sudah dikembalikan.';
        }
    } else {
        $response['pesan'] = 'Data pengembalian tidak lengkap.';
    }
}

echo json_encode($response);
