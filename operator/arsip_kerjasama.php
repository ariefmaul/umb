<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>UMB - Arsip Kerja Sama</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="shortcut icon" href="../assets/logo/umb_logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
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



    .table thead th {
        background-color: #f5f5f5;
    }
    </style>
</head>

<body>

    <?php
    include("sidebar.php");
    ?>

    <div class="main">
        <h3>ARSIP KERJA SAMA</h3>

        <!-- Search dan filter -->
        <form method="get" class="d-flex mb-3 align-items-center flex-wrap gap-2 row">
            <div class="col-md-2 ">
                <label for="cari">Cari</label>
                <input type="text" id="cari" name="cari" class="form-control" placeholder="Cari Data Kerja Sama"
                    value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : '' ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Region</label>
                <select id="region" name="region" class="form-select">
                    <option value="">Semua</option>
                    <option value="Nasional"
                        <?= (isset($_GET['region']) && $_GET['region'] === 'Nasional') ? 'selected' : '' ?>>Nasional
                    </option>
                    <option value="Local"
                        <?= (isset($_GET['region']) && $_GET['region'] === 'Local') ? 'selected' : '' ?>>Local
                    </option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Fakultas</label>
                <select id="fakultas" name="fakultas" class="form-select">
                    <option value="">Semua</option>
                    <option value="Fakultas Teknik"
                        <?= (isset($_GET['fakultas']) && $_GET['fakultas'] === 'Fakultas Teknik') ? 'selected' : '' ?>>
                        Fakultas Teknik</option>
                    <option value="Fakultas Ekonomi"
                        <?= (isset($_GET['fakultas']) && $_GET['fakultas'] === 'Fakultas Ekonomi') ? 'selected' : '' ?>>
                        Fakultas Ekonomi</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Jenis</label>
                <select id="jenis" name="jenis" class="form-select">
                    <option value="">Semua</option>
                    <option value="MoU" <?= (isset($_GET['jenis']) && $_GET['jenis'] === 'MoU') ? 'selected' : '' ?>>MoU
                    </option>
                    <option value="MoA" <?= (isset($_GET['jenis']) && $_GET['jenis'] === 'MoA') ? 'selected' : '' ?>>MoA
                    </option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Tahun</label>
                <input type="number" id="tahun" name="tahun" class="form-control" placeholder="Contoh: 2024"
                    value="<?= isset($_GET['tahun']) ? htmlspecialchars($_GET['tahun']) : '' ?>">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-outline-success"><i class="fa fa-filter"></i> Tampilkan
                </button>
                <a href="arsip_kerjasama.php" class="btn btn-outline-secondary">Reset</a>
                <button type="button" onclick="syncDownloadForm()" class="btn btn-outline-success"><i
                        class="fa fa-download"></i>
                    Download Laporan (CSV)
                </button>
                <button type="button" onclick="tambah()" class="btn btn-outline-primary ms-auto">
                    <i class="fa fa-upload"></i> Upload Dokumen
                </button>
            </div>
        </form>

        <!-- Tabel -->
        <div>
            <table class="table table-bordered">
                <thead>
                    <tr>

                        <th>No</th>
                        <th>Dokumen</th>
                        <th>Region</th>
                        <th>Bidang</th>
                        <th>No. Kerja Sama</th>
                        <th>Jenis</th>
                        <th>Lembaga/Mitra</th>
                        <th>Fakultas</th>
                        <th>Subtansi</th>
                        <th>Tanggal TTD</th>
                        <th>Tanggal Berakhir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include '../koneksi.php';
                    $where = [];
                    if (!empty($_GET['cari'])) {
                        $cari = mysqli_real_escape_string($conn, $_GET['cari']);
                        $where[] = "(title LIKE '%$cari%' OR mitra LIKE '%$cari%' OR no_kerjasama LIKE '%$cari%')";
                    }
                    if (!empty($_GET['region'])) {
                        $region = mysqli_real_escape_string($conn, $_GET['region']);
                        $where[] = "region = '$region'";
                    }
                    if (!empty($_GET['fakultas'])) {
                        $fakultas = mysqli_real_escape_string($conn, $_GET['fakultas']);
                        $where[] = "fakultas = '$fakultas'";
                    }
                    if (!empty($_GET['jenis'])) {
                        $jenis = mysqli_real_escape_string($conn, $_GET['jenis']);
                        $where[] = "jenis = '$jenis'";
                    }
                    if (!empty($_GET['tahun'])) {
                        $tahun = intval($_GET['tahun']);
                        $where[] = "YEAR(tanggal_ttd) = '$tahun'";
                    }
                    $sql = "SELECT * FROM documents";
                    if ($where) {
                        $sql .= " WHERE " . implode(' AND ', $where);
                    }
                    $sql .= " ORDER BY uploaded_at DESC";
                    $result = mysqli_query($conn, $sql);
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)) : ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['title']) ?></td>
                        <td><?= isset($row['region']) ? htmlspecialchars($row['region']) : '-' ?></td>
                        <td><?= isset($row['bidang']) ? htmlspecialchars($row['bidang']) : '-' ?></td>
                        <td><?= isset($row['no_kerjasama']) ? htmlspecialchars($row['no_kerjasama']) : '-' ?></td>
                        <td><?= isset($row['jenis']) ? htmlspecialchars($row['jenis']) : '-' ?></td>
                        <td><?= isset($row['mitra']) ? htmlspecialchars($row['mitra']) : '-' ?></td>
                        <td><?= isset($row['fakultas']) ? htmlspecialchars($row['fakultas']) : '-' ?></td>
                        <td><?= isset($row['subtansi']) ? htmlspecialchars($row['subtansi']) : '-' ?></td>
                        <td><?= isset($row['tanggal_ttd']) ? htmlspecialchars($row['tanggal_ttd']) : (isset($row['uploaded_at']) ? date('Y-m-d', strtotime($row['uploaded_at'])) : '-') ?>
                        </td>
                        <td><?= isset($row['tanggal_berakhir']) ? htmlspecialchars($row['tanggal_berakhir']) : '-' ?>
                        </td>
                        <td>
                            <a href="../uploads/<?= htmlspecialchars($row['filename']) ?>"
                                class="btn btn-sm btn-success" target="_blank"><i class="fa fa-download"></i>
                                Download</a>
                            <a href="hapus_kerjasama.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
                                onclick="return confirm('Hapus data ini?')"><i class="fa fa-trash"></i> Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>

    <div class="modal fade" id="tambah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="form-upload" action="proses_upload.php" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label>Judul Dokumen</label>
                            <input type="text" name="title" class="form-control" required
                                placeholder="Masukkan Judul Dokumen">
                        </div>
                        <div class="mb-3">
                            <label>Region</label>
                            <select name="region" class="form-select" required>
                                <option value="">Pilih Region</option>
                                <option value="Nasional">Nasional</option>
                                <option value="Local">Local</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Kategori</label>
                            <?php
                            include '../koneksi.php';
                            $kategori = mysqli_query($conn, "SELECT * FROM categories");
                            ?>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php while ($row = mysqli_fetch_assoc($kategori)) : ?>
                                <option value="<?= $row['id'] ?>"><?= $row['name'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="bidang">Bidang</label>
                            <select name="bidang" id="bidang" class="form-select">
                                <option value="">Pilih</option>
                                <option value="Akademik">Akademik</option>
                                <option value="Non Akademik">Non Akademik</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                            <input type="text" name="bidang_lain" id="inputBidangLain" class="form-control mt-2"
                                placeholder="Jika Lainnya, Sebutkan" style="display: none;">
                        </div>
                        <div class="mb-3">
                            <label>No. Kerja Sama</label>
                            <input type="text" name="no_kerjasama" class="form-control" required
                                placeholder="Masukkan No. Kerja Sama">
                        </div>
                        <div class="mb-3">
                            <label>Jenis</label>
                            <select name="jenis" class="form-select" required>
                                <option value="">Pilih Jenis</option>
                                <option value="MoU">MoU</option>
                                <option value="MoA">MoA</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Lembaga/Mitra</label>
                            <input type="text" name="mitra" class="form-control" required
                                placeholder="Masukkan Nama Lembaga/Mitra">
                        </div>
                        <div class="mb-3">
                            <label>Fakultas</label>
                            <select name="fakultas" class="form-select" required>
                                <option value="">Pilih Fakultas</option>
                                <option value="Fakultas Teknik">Fakultas Teknik</option>
                                <option value="Fakultas Ekonomi">Fakultas Ekonomi</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Subtansi</label>
                            <input type="text" name="subtansi" class="form-control" required
                                placeholder="Masukkan Subtansi">
                        </div>
                        <div class="mb-3">
                            <label>Tanggal TTD</label>
                            <input type="date" name="tanggal_ttd" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Tanggal Berakhir</label>
                            <input type="date" name="tanggal_berakhir" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>File (PDF, DOCX, XLSX)</label>
                            <input type="file" name="file" class="form-control" accept=".pdf,.docx,.xlsx" required>
                        </div>

                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" form="form-upload" class="btn btn-primary">Save</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Form download laporan tersembunyi -->
    <form id="form-download" method="get" action="download.php" style="display:none">
        <input type="hidden" name="region"
            value="<?= isset($_GET['region']) ? htmlspecialchars($_GET['region']) : '' ?>">
        <input type="hidden" name="fakultas"
            value="<?= isset($_GET['fakultas']) ? htmlspecialchars($_GET['fakultas']) : '' ?>">
        <input type="hidden" name="jenis" value="<?= isset($_GET['jenis']) ? htmlspecialchars($_GET['jenis']) : '' ?>">
        <input type="hidden" name="tahun" value="<?= isset($_GET['tahun']) ? htmlspecialchars($_GET['tahun']) : '' ?>">
        <input type="hidden" name="cari" value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : '' ?>">
    </form>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script src="../assets/js/jquery.js"></script>
    <script>
    function download() {
        var data = {
            region: $('#region').val(),
            fakultas: $('#fakultas').val(),
            jenis: $('#jenis').val(),
            tahun: $('#tahun').val()
        };
        $("#aksi").load("download.php", data, function(response, status, xhr) {
            if (status == "error") {
                alert("Terjadi kesalahan saat mengunduh laporan: " + xhr.status + " " + xhr.statusText);
            } else {
                alert("Laporan berhasil diunduh.");
            }
        });
    }

    function tambah() {
        $("#tambah").modal('show');

    }

    // Sinkronkan filter ke form download sebelum submit
    function syncDownloadForm() {
        document.querySelector('#form-download [name=region]').value = document.getElementById('region')
            .value;
        document.querySelector('#form-download [name=fakultas]').value = document.getElementById(
            'fakultas').value;
        document.querySelector('#form-download [name=jenis]').value = document.getElementById('jenis')
            .value;
        document.querySelector('#form-download [name=tahun]').value = document.getElementById('tahun')
            .value;
        document.querySelector('#form-download [name=cari]').value = document.getElementById('cari')
            .value;
        document.getElementById('form-download').submit();
    }
    </script>
    <script>
    $(document).ready(function() {
        $('#bidang').change(function() {
            if ($(this).val() === 'lainnya') {
                $('#inputBidangLain').show();
            } else {
                $('#inputBidangLain').hide();
            }
        });
    });
    </script>

</body>

</html>