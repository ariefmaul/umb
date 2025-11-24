<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Kerja Sama</title>
    <link rel="shortcut icon" href="../assets/logo/umb_logo.png" type="image/x-icon">
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <?php
    include("sidebar.php");
    ?>
    <div class="main">
        <h3>Laporan Kerja Sama</h3>
        <form class="row g-3 mb-4" method="get" action="download.php">
            <div class="col-md-3">
                <label class="form-label">Region</label>
                <select name="region" class="form-select">
                    <option value="">Semua</option>
                    <option value="Nasional">Nasional</option>
                    <option value="Local">Local</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Fakultas</label>
                <select name="fakultas" class="form-select">
                    <option value="">Semua</option>
                    <option value="Fakultas Teknik">Fakultas Teknik</option>
                    <option value="Fakultas Ekonomi">Fakultas Ekonomi</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Jenis</label>
                <select name="jenis" class="form-select">
                    <option value="">Semua</option>
                    <option value="MoU">MoU</option>
                    <option value="MoA">MoA</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tahun</label>
                <input type="number" name="tahun" class="form-control" placeholder="Contoh: 2024">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-success"><i class="fa fa-download"></i> Download Laporan
                    (Excel)</button>
            </div>
        </form>
        <div class="alert alert-info">
            <b>Tips:</b> Filter data sesuai kebutuhan, lalu klik Download untuk mengunduh laporan Excel.
        </div>
    </div>
</body>

</html>