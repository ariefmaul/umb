<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] == false) {
    header("Location: login.php");
    exit();
}
include("../koneksi.php");

$id = $_GET['id'] ?? 0;

// ambil data SKPI
$q_skpi = $conn->query("SELECT s.*, m.nim, m.nama_lengkap, m.program_studi, m.fakultas 
                        FROM skpi s 
                        INNER JOIN mahasiswa m ON s.mahasiswa_id = m.id
                        WHERE s.id = '$id'");
if ($q_skpi->num_rows < 1) {
    die("Data SKPI tidak ditemukan");
}
$skpi = $q_skpi->fetch_assoc();

// ambil capaian
$q_capaian = $conn->query("SELECT * FROM skpi_capaian WHERE skpi_id = '$id'");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail SKPI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/font/css/all.min.css">
    <style>
    body {
        background: #f8f9fa;
    }

    .card {
        margin-bottom: 20px;
    }

    .judul {
        font-weight: bold;
        font-size: 20px;
        color: #0F7A66;
    }
    </style>
</head>

<body class="container py-4">
    <h2 class="mb-4">Detail Surat Keterangan Pendamping Ijazah (SKPI)</h2>

    <!-- Data Mahasiswa -->
    <div class="card">
        <div class="card-header judul">Data Mahasiswa</div>
        <div class="card-body">
            <p><b>NIM:</b> <?= $skpi['nim'] ?></p>
            <p><b>Nama:</b> <?= $skpi['nama_lengkap'] ?></p>
            <p><b>Prodi:</b> <?= $skpi['program_studi'] ?></p>
            <p><b>Fakultas:</b> <?= $skpi['fakultas'] ?></p>
        </div>
    </div>

    <!-- Data SKPI -->
    <div class="card">
        <div class="card-header judul">Informasi SKPI</div>
        <div class="card-body">
            <p><b>No. SKPI:</b> <?= $skpi['nomor_skpi'] ?? '-' ?></p>
            <p><b>Tanggal Terbit:</b> <?= $skpi['tanggal_terbit'] ?? '-' ?></p>
            <p><b>Keterangan Tambahan:</b> <?= $skpi['keterangan'] ?? '-' ?></p>
        </div>
    </div>

    <!-- Capaian SKPI -->
    <div class="card">
        <div class="card-header judul">Capaian Pembelajaran</div>
        <div class="card-body">
            <?php if ($q_capaian->num_rows > 0): ?>
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Kategori</th>
                        <th>Deskripsi (Indonesia)</th>
                        <th>Deskripsi (English)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($c = $q_capaian->fetch_assoc()): ?>
                    <tr>
                        <td><?= $c['kategori'] ?></td>
                        <td><?= $c['deskripsi_id'] ?></td>
                        <td><?= $c['deskripsi_en'] ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p class="text-danger">Belum ada capaian dimasukkan.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tombol Aksi -->
    <div class="mt-3">

        <a href="print_skpi.php?id=<?= $skpi['mahasiswa_id'] ?>" target="_blank" class="btn btn-success">
            <i class="fa-solid fa-print"></i> Cetak
        </a>
        <a onclick="window.history.back()" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
    </div>
</body>

</html>