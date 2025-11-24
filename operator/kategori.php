<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
include '../koneksi.php';

$kategori = mysqli_query($conn, "SELECT * FROM categories");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Manajemen Kategori</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/font/css/all.min.css">
    <style>
    body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        background: #f7f7f7;
    }

    .main {
        margin-left: 250px;
        padding: 40px 20px 20px 20px;
    }

    .card {
        border-radius: 16px;
    }

    .table th,
    .table td {
        vertical-align: middle;
    }

    .input-group input {
        border-radius: 8px 0 0 8px;
    }

    .input-group .btn {
        border-radius: 0 8px 8px 0;
    }
    </style>
</head>

<body>
    <?php include("sidebar.php"); ?>
    <div class="main">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h3 class="mb-4"><i class="fa fa-tags text-success me-2"></i>Manajemen Kategori</h3>
                            <!-- Form tambah kategori -->
                            <form action="proses_kategori.php" method="POST" class="mb-4">
                                <div class="input-group">
                                    <input type="text" name="nama_kategori" class="form-control"
                                        placeholder="Nama kategori baru" required>
                                    <button class="btn btn-primary" name="tambah" type="submit"><i
                                            class="fa fa-plus"></i>
                                        Tambah</button>
                                </div>
                            </form>
                            <!-- Tabel daftar kategori -->
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width:60px;">No</th>
                                            <th>Nama Kategori</th>
                                            <th style="width:120px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1;
                                        while ($row = mysqli_fetch_assoc($kategori)) : ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= htmlspecialchars($row['name']) ?></td>
                                            <td>
                                                <a href="proses_kategori.php?hapus=<?= $row['id'] ?>"
                                                    onclick="return confirm('Hapus kategori ini?')"
                                                    class="btn btn-danger btn-sm"><i class="fa fa-trash"></i> Hapus</a>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/jquery.js"></script>
</body>

</html>