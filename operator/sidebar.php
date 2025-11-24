<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}
?>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
}

.sidebar {
    width: 250px;
    background-color: #007f3e;
    color: white;
    position: fixed;
    top: 0;
    bottom: 0;
    padding-top: 20px;
}

.sidebar .nav-link {
    color: white;
    padding: 10px 20px;
    display: flex;
    align-items: center;
}

.sidebar .nav-link:hover {
    background-color: #005f2e;
    text-decoration: none;
}

.sidebar .nav-link i {
    margin-right: 10px;
}

.sidebar .logout {
    position: absolute;
    bottom: 0;
    width: 100%;
    background-color: #ffc107;
    color: black;
    text-align: center;
    padding: 12px 0;
}

.main {
    margin-left: 250px;
    padding: 30px;
}

.card-placeholder {
    background-color: #ddd;
    border-radius: 10px;
    height: 120px;
    margin-bottom: 20px;
}
</style>


<div class="sidebar">
    <div class="text-center mb-4">
        <img src="../assets/logo/umb_logo.png" alt="Logo" width="80">
        <h6 class="mt-2">UNIVERSITAS<br>MAYASARI BAKTI</h6>
    </div>
    <a class="nav-link" href="index.php"><i class="fa fa-home me-2"></i> Dashboard</a>
    <a class="nav-link" href="arsip_surat.php"><i class="fa fa-envelope me-2"></i> Arsip surat</a>
    <a class="nav-link" href="arsip_kerjasama.php"><i class="fa fa-handshake me-2"></i> Arsip kerja sama</a>
    <a class="nav-link" href="laporan.php"><i class="fa fa-file-alt me-2"></i> Laporan Kerjasama</a>
    <a class="nav-link" href="kategori.php"><i class="fa fa-tags me-2"></i> Kategori</a>
    <a class="logout" href="../logout.php"><i class="fa fa-sign-out-alt me-2"></i> Keluar</a>
</div>