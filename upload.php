<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
include 'koneksi.php';

// Ambil kategori dari database
$kategori = mysqli_query($conn, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Upload Dokumen</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
</head>

<body class="container p-5">
    <h3>Upload Dokumen</h3>
    <form action="proses_upload.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Judul Dokumen</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Pilih Kategori --</option>
                <?php while ($row = mysqli_fetch_assoc($kategori)) : ?>
                <option value="<?= $row['id'] ?>"><?= $row['name'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>File (PDF, DOCX, XLSX)</label>
            <input type="file" name="file" class="form-control" accept=".pdf,.docx,.xlsx" required>
        </div>

        <button type="submit" class="btn btn-primary">Upload</button>
        <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
    </form>
</body>

</html>