<?php
include '../koneksi.php';

$jumlah_user = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
$jumlah_fakultas = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM fakultas"));
$jumlah_prodi = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM prodi"));
$jumlah_dosen = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pegawai"));
$jumlah_divisi = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM divisi"));
$jumlah_ijazah = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM mahasiswa"));
?>
<style>
    body {
        background-color: #FCFCFC;
        font-family: 'Segoe UI', sans-serif;
    }

    .card-title {
        font-size: 0.95rem;
        color: #1D1616;
    }

    .card h3 {
        margin: 0;
    }

    .card-custom {
        border-left: 5px solid #0F7A66;
        transition: transform 0.3s ease;
    }

    .card-custom:hover {
        transform: translateY(-4px);
    }

    .icon-box {
        background-color: #0F7A66;
        padding: 10px;
        border-radius: 10px;
        color: #fff;
    }
</style>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold" style="color: #0F7A66;">Dashboard Admin</h2>
            <p class="text-muted">Selamat datang kembali, <?= $_SESSION['nama'] ?>!</p>
        </div>
        <img src="../assets/logo/umb_logo.png" alt="Logo UMB" width="60">
    </div>

    <div class="row g-4">
        <!-- Users -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 card-custom">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="card-title">Users</h5>
                        <h3 class="fw-bold"><?= $jumlah_user ?></h3>
                    </div>
                    <div class="icon-box"><i class="fa-solid fa-users fa-xl"></i></div>
                </div>
            </div>
        </div>

        <!-- Fakultas -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 card-custom">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="card-title">Fakultas</h5>
                        <h3 class="fw-bold"><?= $jumlah_fakultas ?></h3>
                    </div>
                    <div class="icon-box"><i class="fa-solid fa-building-columns fa-xl"></i></div>
                </div>
            </div>
        </div>

        <!-- Prodi -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 card-custom">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="card-title">Program Studi</h5>
                        <h3 class="fw-bold"><?= $jumlah_prodi ?></h3>
                    </div>
                    <div class="icon-box"><i class="fa-solid fa-book fa-xl"></i></div>
                </div>
            </div>
        </div>

        <!-- Dosen -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 card-custom">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="card-title">Dosen</h5>
                        <h3 class="fw-bold"><?= $jumlah_dosen ?></h3>
                    </div>
                    <div class="icon-box"><i class="fa-solid fa-chalkboard-user fa-xl"></i></div>
                </div>
            </div>
        </div>

        <!-- Divisi -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 card-custom">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="card-title">Divisi</h5>
                        <h3 class="fw-bold"><?= $jumlah_divisi ?></h3>
                    </div>
                    <div class="icon-box"><i class="fa-solid fa-address-book fa-xl"></i></div>
                </div>
            </div>
        </div>

        <!-- Ijazah -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 card-custom">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="card-title">Ijazah</h5>
                        <h3 class="fw-bold"><?= $jumlah_ijazah ?></h3>
                    </div>
                    <div class="icon-box"><i class="fa-solid fa-user-graduate fa-xl"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>