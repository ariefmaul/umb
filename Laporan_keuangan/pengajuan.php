<?php
include 'koneksi.php'; // pastikan file ini koneksi ke DB
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: index.php");
  exit;
}
$pengajuan = mysqli_query($conn, "SELECT * FROM pengajuan_anggaran ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pengajuan Anggaran</title>
    <link rel="shortcut icon" href="../assets/logo/umb_logo.png" type="image/x-icon">

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="fontawesome/css/all.css" />
    <style>
    body {
        margin: 0;
        font-family: 'Segoe UI', Arial, sans-serif;
        background-color: #f8f9fa;
    }

    .header-bar {
        background-color: #d2f4d2;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 50px;
        z-index: 1030;
        border-bottom: 1px solid #ccc;
        display: flex;
        align-items: center;
        padding: 0 20px;
    }

    .toggle-btn {
        font-size: 22px;
        cursor: pointer;
        margin-right: 15px;
        color: #006d3c;
        background: none;
        border: none;
        outline: none;
    }

    .sidebar {
        width: 250px;
        background-color: #00A635;
        color: white;
        position: fixed;
        top: 50px;
        left: 0;
        bottom: 0;
        padding-top: 18px;
        transition: all 0.3s ease;
        z-index: 1020;
        overflow-y: auto;
    }

    .sidebar.hide {
        width: 0 !important;
        min-width: 0 !important;
        overflow: hidden;
        padding: 0;
    }

    .sidebar .nav-link {
        color: white;
        padding: 10px 20px;
        display: flex;
        align-items: center;
        white-space: nowrap;
    }

    .sidebar .nav-link.active {
        background-color: #005f2e;
        border-radius: 10px;
        margin: 5px;
    }

    .sidebar .nav-link i {
        margin-right: 10px;
    }

    .logo-wrapper {
        display: flex;
        justify-content: center;
        margin-bottom: 20px;
    }

    .sidebar img {
        width: 130px;
        margin-top: 20px;
    }

    .btn-logout {
        position: absolute;
        bottom: 12px;
        left: 12px;
        right: 12px;
        background-color: #ffc107;
        color: black;
        text-align: center;
        padding: 6px 0;
        border: none;
        border-radius: 5px;
    }

    .sidebar h6 {
        text-align: center;
        font-size: 18px;
        margin-top: 5px;
    }

    .pengajuan {
        margin-left: 250px;
        margin-top: 60px;
        padding: 20px;
        width: calc(100% - 250px);
        transition: all 0.3s ease;
        min-height: 100vh;
    }

    .pengajuan.full {
        margin-left: 0 !important;
        width: 100% !important;
    }

    @media (max-width: 991.98px) {
        .sidebar {
            width: 200px;
            min-width: 200px;
            left: -200px;
        }

        .sidebar.show {
            left: 0;
            width: 200px;
            min-width: 200px;
        }

        .sidebar.hide {
            left: -200px !important;
            width: 0 !important;
            min-width: 0 !important;
        }

        .pengajuan {
            margin-left: 0 !important;
            width: 100% !important;
            margin-top: 60px;
            padding: 10px;
        }
    }

    /* Custom Table Styles */
    .table-pagu thead th {
        background-color: #FFF8F6 !important;
        /* soft pink */
        color: #333;
        font-weight: 600;
        border: 1px solid #ddd;
        vertical-align: middle;
        text-align: center;
        height: 50px;
    }

    .table-pagu tbody td {
        border: 1px solid #ddd;
        vertical-align: middle;
        background-color: #fff;
        text-align: center;
    }

    .table-pagu tbody tr:hover {
        background-color: #f1f1f1;
    }

    .table-pagu td,
    .table-pagu th {
        font-size: 13px;
        padding: 8px 6px;
    }

    .table-pagu .btn-warning {
        background-color: #ffc107;
        border: none;
        color: #333;
    }

    .table-pagu .btn-warning:hover {
        background-color: #e0a800;
        color: #fff;
    }

    .table-pagu .btn-danger {
        background-color: #dc3545;
        border: none;
        color: #fff;
    }

    .table-pagu .btn-danger:hover {
        background-color: #b52a37;
        color: #fff;
    }

    /* Left align for title */
    .judul-pagu {
        text-align: left;
        margin-bottom: 10px;
        margin-top: 0;
    }

    .judul-pagu h4 {
        font-size: 1.15rem;
        font-weight: 600;
        margin-bottom: 2px;
    }

    .judul-pagu h5 {
        font-size: 1rem;
        font-weight: 400;
        color: #555;
        margin-bottom: 0;
    }

    /* Bukti image style */
    .img-bukti {
        max-width: 60px;
        max-height: 60px;
        border-radius: 6px;
        border: 1px solid #eee;
        object-fit: cover;
        transition: box-shadow 0.2s;
    }

    .img-bukti:hover {
        box-shadow: 0 0 8px #aaa;
    }

    .toolbar-pagu {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        margin-bottom: 16px;
        justify-content: space-between;
    }

    .toolbar-pagu .search-box {
        max-width: 260px;
    }

    .toolbar-pagu .filter-box {
        max-width: 220px;
    }

    .toolbar-pagu .btn-tambah {
        min-width: 180px;
        height: 44px;
        font-size: 17px;
    }

    /* Tambahkan di bagian <style> */
    #modalConfirmDelete .modal-dialog {
        max-width: 370px;
        /* Lebar card */
    }

    #modalConfirmDelete .modal-content {
        border-radius: 16px;
        min-height: 220px;
        /* Tinggi minimum card */
        padding: 0 8px;
    }

    #modalConfirmDelete .modal-body {
        padding-top: 28px;
        padding-bottom: 28px;
    }

    #modalConfirmDelete h5 {
        font-size: 1.1rem;
    }

    #loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(255, 255, 255, 0.8);
        z-index: 9999;
        display: none;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    #loading-spinner {
        border: 6px solid #f3f3f3;
        border-top: 6px solid #00A635;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
    }

    #loading-text {
        margin-top: 15px;
        font-size: 16px;
        color: #00A635;
        font-weight: bold;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }
    </style>
</head>

<body>
    <div id="loading-overlay">
        <div id="loading-spinner"></div>
        <div id="loading-text">Memproses...</div>
    </div>
    <!-- Header -->
    <header class="header-bar" id="headerBar">
        <button class="toggle-btn" id="toggleSidebar" aria-label="Toggle Sidebar">
            <i class="fa-solid fa-bars"></i>
        </button>
        <h5 class="fw-bold mb-0">Pengajuan Anggaran</h5>
    </header>

    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-wrapper">
            <div class="logo-wrapper mb-4">
                <img src="image/logo.png" alt="Logo Universitas" class="img-fluid" />
            </div>
            <h6>UNIVERSITAS MAYASARI BAKTI</h6>
            <ul class="nav flex-column mt-3" id="sidebar-menu">
                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link">
                        <i class="fa-solid fa-gauge-high ms-2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="pagu_anggaran.php" class="nav-link">
                        <i class="fa-solid fa-coins ms-2 me-2"></i> Pagu Anggaran
                    </a>
                </li>
                <li class="nav-item">
                    <a href="pengajuan.php" class="nav-link active">
                        <i class="fa-solid fa-file-circle-plus ms-2 me-2"></i> Pengajuan Anggaran
                    </a>
                </li>
                <li class="nav-item">
                    <a href="pencairan.php" class="nav-link">
                        <i class="fa-solid fa-money-check-dollar ms-2 me-2"></i> Pencairan Anggaran
                    </a>
                </li>
                <li class="nav-item">
                    <a href="pengeluaran.php" class="nav-link">
                        <i class="fa-solid fa-arrow-up-right-dots ms-2 me-2"></i> Pengeluaran Anggaran
                    </a>
                </li>
                <li class="nav-item">
                    <a href="laporan.php" class="nav-link">
                        <i class="fa-solid fa-file-invoice-dollar ms-2 me-2"></i> Laporan Anggaran
                    </a>
                </li>
            </ul>
            <button type="button" class="btn btn-logout" onclick="window.location.href='logout.php'">

                <i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Keluar
            </button>
        </div>
    </nav>

    <!-- Konten Pengajuan Anggaran -->
    <main class="pengajuan" id="pengajuan">
        <div class="judul-pagu">
            <h4>Pengajuan Anggaran BIROAKAK</h4>
            <h5>Universitas Mayasari Bakti</h5>
        </div>
        <div class="toolbar-pagu mb-4 mt-2" style="min-height:70px;">
            <div class="d-flex gap-3 align-items-center">
                <span class="search-box" style="width:200px;">
                    <input type="text" class="form-control" id="searchInput" placeholder="Cari data..."
                        style="height:40px; font-size:16px;">
                </span>
                <span class="filter-box" style="width:150px;">
                    <select class="form-select" id="filterBidang" style="height:40px; font-size:16px;">
                        <option value="">Bidang</option>
                        <option value="Akademik">Akademik</option>
                        <option value="Non Akademik">Non Akademik</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </span>
            </div>
            <button class="btn btn-success btn-tambah" style="min-width:150px; height:40px; font-size:16px;"
                data-bs-toggle="modal" data-bs-target="#modalTambahPengajuan">
                <i class="fa fa-plus me-1"></i> Tambah Data
            </button>
        </div>
        <div class="table-responsive" style="margin-top: 24px;">
            <table class="table table-bordered table-hover align-middle text-center table-pagu" id="tabelPengajuan"
                style="font-size:15px; min-width:1200px;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Ring</th>
                        <th>Bidang</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Frekuensi</th>
                        <th>Total</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
          $no = 1;
          while ($r = mysqli_fetch_assoc($pengajuan)) {
            $total = $r['jumlah'] * $r['frekuensi'] * $r['harga_satuan'];
            $par = "'" . $r['id'] . "','" . $r['kode_ring'] . "','" . $r['bidang'] . "','" . $r['nama_kegiatan'] . "','" . $r['tanggal'] . "','" . $r['harga_satuan'] . "','" . $r['jumlah'] . "','" . $r['frekuensi'] . "','" . $total . "','" . $r['keterangan'] . "','" . $r['status'] . "'";

          ?>
                    <tr>
                        <td><?= $no++; ?>.</td>
                        <td><?= $r['kode_ring']; ?></td>
                        <td><?= $r['bidang']; ?></td>
                        <td><?= $r['nama_kegiatan']; ?></td>
                        <td><?= $r['tanggal']; ?></td>
                        <td>Rp <?= number_format($r['harga_satuan'], 0, ',', '.'); ?></td>
                        <td><?= $r['jumlah']; ?></td>
                        <td><?= $r['frekuensi']; ?></td>
                        <td>Rp <?= number_format($total, 0, ',', '.'); ?></td>
                        <td><?= $r['keterangan']; ?></td>
                        <?php
              if ($r['status'] == 'Disetujui') {
                echo "<td class='text-success fw-bold'>" . $r['status'] . "</td>";
              } else if ($r['status'] == 'Ditolak') {
                echo "<td class='text-danger fw-bold'>" . $r['status'] . "</td>";
              } else {
                echo "<td class='text-warning fw-bold'>" . $r['status'] . "</td>";
              } ?>

                        <td>
                            <button type="button" class="btn btn-warning btn-sm btn-edit" data-id="<?= $r['id']; ?>"
                                data-kode_ring="<?= $r['kode_ring']; ?>" data-bidang="<?= $r['bidang']; ?>"
                                data-nama_kegiatan="<?= $r['nama_kegiatan']; ?>" data-tanggal="<?= $r['tanggal']; ?>"
                                data-harga_satuan="<?= $r['harga_satuan']; ?>" data-jumlah="<?= $r['jumlah']; ?>"
                                data-frekuensi="<?= $r['frekuensi']; ?>" data-keterangan="<?= $r['keterangan']; ?>"
                                data-status="<?= $r['status']; ?>">
                                <i class="fa fa-edit"></i>
                            </button>

                            <button type="button" class="btn btn-danger btn-sm btn-hapus" data-id="<?= $r['id']; ?>">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>

                    </tr>
                    <?php } ?>
                </tbody>

            </table>
        </div>
    </main>

    <!-- Modal Tambah Data -->
    <div class="modal fade" id="modalTambahPengajuan" tabindex="-1" aria-labelledby="modalTambahPengajuanLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form class="modal-content" onsubmit="return showLoading()" action="upload_pengajuan.php" method="post"
                enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title w-100 text-center" id="modalTambahPengajuanLabel">Tambah Data Pengajuan
                        Anggaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Kode Ring</label>
                            <input type="text" name="kode_ring" class="form-control form-control-sm" required
                                placeholder="Masukan kode ring">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bidang</label>
                            <select name="bidang" class="form-select form-select-sm" required>
                                <?php
                $pengajuan = $conn->query("SELECT * FROM pagu_anggaran");
                while ($data = $pengajuan->fetch_assoc()) {
                  echo '<option value"' . $data['program'] . '">' . $data['program'] . '</option>';
                }
                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Kegiatan</label>
                            <select name="nama_kegiatan" id="nama_kegiatan" required class="form-select form-select-sm">
                                <?php
                $pengajuan = $conn->query("SELECT * FROM pagu_anggaran");
                while ($data = $pengajuan->fetch_assoc()) {
                  echo '<option value"' . $data['kegiatan'] . '">' . $data['kegiatan'] . '</option>';
                }
                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Harga Satuan</label>
                            <input type="number" name="harga_satuan" class="form-control form-control-sm" required
                                placeholder="Masukan harga satuan">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jumlah</label>
                            <input type="number" name="jumlah" class="form-control form-control-sm" required
                                placeholder="Masukan jumlah pencairan" min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Frekuensi</label>
                            <input type="number" name="frekuensi" class="form-control form-control-sm" required
                                placeholder="Masukan frekuensi" min="1">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" id="keterangan" class="form-control"
                                placeholder="Tambahkan Keterangan"></textarea>

                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" id="status" class="form-select form-select-sm" required>
                                <option value="">Pilih Status</option>
                                <option value="Disetujui">Disetujui</option>
                                <option value="Ditolak">Ditolak</option>
                                <option value="Di Ajukan">Di Ajukan</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-center">
                    <button type="submit" class="btn btn-success w-100">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Data -->
    <div class="modal fade" id="modalEditPengajuan" tabindex="-1" aria-labelledby="modalEditPengajuanLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form class="modal-content" id="formEditPengajuan" action="edit_pengajuan.php" method="POST"
                onsubmit="return showLoading()">

                <div class="modal-header">
                    <h5 class="modal-title w-100 text-center" id="modalEditPengajuanLabel">Edit Data Pengajuan Anggaran
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="edit_id" id="edit_id" class="d-none">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Kode Ring</label>
                            <input type="text" name="edit_kode_ring" id="edit_kode_ring"
                                class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bidang</label>
                            <select name="edit_bidang" id="edit_bidang" class="form-select form-select-sm" required>
                                <?php
                $pengajuan = $conn->query("SELECT * FROM pagu_anggaran");
                while ($data = $pengajuan->fetch_assoc()) {
                  echo '<option value"' . $data['program'] . '">' . $data['program'] . '</option>';
                }
                ?>
                            </select>
                        </div>
                        <!-- <input type="text" name="edit_id" id="edit_id"> -->

                        <div class="col-md-6">
                            <label class="form-label">Nama Kegiatan</label>

                            <select name="edit_nama_kegiatan" id="edit_nama_kegiatan" required
                                class="form-select form-select-sm">
                                <?php
                $pengajuan = $conn->query("SELECT * FROM pagu_anggaran");
                while ($data = $pengajuan->fetch_assoc()) {
                  echo '<option value"' . $data['kegiatan'] . '">' . $data['kegiatan'] . '</option>';
                }
                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="edit_tanggal" id="edit_tanggal"
                                class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Harga Satuan</label>
                            <input type="number" name="edit_harga_satuan" id="edit_harga_satuan"
                                class="form-control form-control-sm" required min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jumlah</label>
                            <input type="number" name="edit_jumlah" id="edit_jumlah"
                                class="form-control form-control-sm" required min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Frekuensi</label>
                            <input type="number" name="edit_frekuensi" id="edit_frekuensi"
                                class="form-control form-control-sm" required min="1">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Keterangan</label>
                            <textarea name="edit_keterangan" id="edit_keterangan" placeholder="Tambahkan Keterangan"
                                class="form-control"></textarea>


                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="edit_status" id="edit_status" class="form-select form-select-sm" required>
                                <option value="">Pilih Status</option>
                                <option value="Disetujui">Disetujui</option>
                                <option value="Ditolak">Ditolak</option>
                                <option value="Diajukan">Di Ajukan</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-center">
                    <button type="submit" class="btn btn-warning w-100 text-dark fw-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="modalConfirmDelete" tabindex="-1" aria-labelledby="modalConfirmDeleteLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center">
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <i class="fa fa-exclamation-triangle text-danger fa-3x"></i>
                    </div>
                    <h5 class="mb-3">Apakah Anda yakin ingin menghapus data ini?</h5>
                    <div class="d-flex justify-content-center gap-3">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-danger" id="btnDeleteConfirm">Hapus</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script -->
    <script>
    function showLoading() {
        document.getElementById("loading-overlay").style.display = "flex";
    }
    let deleteId = null;

    document.querySelectorAll('.btn-hapus').forEach(btn => {
        btn.addEventListener('click', function() {
            deleteId = this.dataset.id;
            const modal = new bootstrap.Modal(document.getElementById('modalConfirmDelete'));
            modal.show();
        });
    });

    document.getElementById('btnDeleteConfirm').addEventListener('click', function() {
        if (deleteId) {
            showLoading();
            setTimeout(() => {
                window.location.href = `hapus_pengajuan.php?id=${deleteId}`;
            }, 300); // kasih delay sedikit biar animasi sempat muncul
        }
    });

    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit_id').value = this.dataset.id;
            document.getElementById('edit_kode_ring').value = this.dataset.kode_ring;
            document.getElementById('edit_bidang').value = this.dataset.bidang;
            document.getElementById('edit_nama_kegiatan').value = this.dataset.nama_kegiatan;
            document.getElementById('edit_tanggal').value = this.dataset.tanggal;
            document.getElementById('edit_harga_satuan').value = this.dataset.harga_satuan;
            document.getElementById('edit_jumlah').value = this.dataset.jumlah;
            document.getElementById('edit_frekuensi').value = this.dataset.frekuensi;
            document.getElementById('edit_keterangan').value = this.dataset.keterangan;
            document.getElementById('edit_status').value = this.dataset.status;

            const modal = new bootstrap.Modal(document.getElementById('modalEditPengajuan'));
            modal.show();
        });
    });

    const toggleBtn = document.getElementById('toggleSidebar');
    const sidebar = document.getElementById('sidebar');
    const pengajuan = document.getElementById('pengajuan');

    function handleSidebar() {
        if (window.innerWidth <= 991.98) {
            sidebar.classList.remove('hide');
            sidebar.classList.remove('show');
            sidebar.style.left = '-200px';
            pengajuan.classList.add('full');
        } else {
            sidebar.classList.remove('hide');
            sidebar.classList.remove('show');
            sidebar.style.left = '0';
            pengajuan.classList.remove('full');
        }
    }

    toggleBtn.addEventListener('click', () => {
        if (window.innerWidth <= 991.98) {
            if (sidebar.style.left === '0px') {
                sidebar.style.left = '-200px';
                pengajuan.classList.add('full');
            } else {
                sidebar.style.left = '0';
                pengajuan.classList.remove('full');
            }
        } else {
            sidebar.classList.toggle('hide');
            pengajuan.classList.toggle('full');
        }
    });

    window.addEventListener('resize', handleSidebar);
    window.addEventListener('DOMContentLoaded', handleSidebar);

    // Filter dan cari data tabel
    const searchInput = document.getElementById('searchInput');
    const filterBidang = document.getElementById('filterBidang');
    const tabelPengajuan = document.getElementById('tabelPengajuan').getElementsByTagName('tbody')[0];

    function filterTable() {
        const search = searchInput.value.toLowerCase();
        const bidang = filterBidang.value;
        Array.from(tabelPengajuan.rows).forEach(row => {
            const text = row.innerText.toLowerCase();
            const bidangCell = row.cells[2].innerText;
            const show = text.includes(search) && (bidang === "" || bidangCell === bidang);
            row.style.display = show ? "" : "none";
        });
    }

    searchInput.addEventListener('input', filterTable);
    filterBidang.addEventListener('change', filterTable);

    // Modal Edit
    let rowToEdit = null;
    document.querySelectorAll('#tabelPengajuan .btn-warning').forEach((btn, idx) => {
        btn.addEventListener('click', function() {
            const row = btn.closest('tr');
            rowToEdit = row;
            document.getElementById('edit_id').value = dataset.id;
            document.getElementById('edit_kode_ring').value = row.cells[1].innerText;
            document.getElementById('edit_bidang').value = row.cells[2].innerText;
            document.getElementById('edit_nama_kegiatan').value = row.cells[3].innerText;
            // Tanggal: pastikan format di tabel sudah YYYY-MM-DD, jika tidak, konversi dulu
            document.getElementById('edit_tanggal').value = row.cells[4].innerText;
            document.getElementById('edit_harga_satuan').value = row.cells[5].innerText.replace(
                /[^0-9]/g, '');
            document.getElementById('edit_jumlah').value = row.cells[6].innerText;
            document.getElementById('edit_frekuensi').value = row.cells[7].innerText;
            document.getElementById('edit_total').value = row.cells[8].innerText.replace(/[^0-9]/g, '');
            document.getElementById('edit_keterangan').value = row.cells[9].innerText;
            document.getElementById('edit_status').value = row.cells[10].innerText;
            var modalEdit = new bootstrap.Modal(document.getElementById('modalEditPengajuan'));
            modalEdit.show();
        });
    });

    // Modal Hapus
    let rowToDelete = null;
    document.querySelectorAll('#tabelPengajuan .btn-danger').forEach((btn) => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            rowToDelete = btn.closest('tr');
            var modalDelete = new bootstrap.Modal(document.getElementById('modalConfirmDelete'));
            modalDelete.show();
        });
    });

    document.getElementById('btnDeleteConfirm').addEventListener('click', function() {
        if (rowToDelete) {
            rowToDelete.remove();
            rowToDelete = null;
            var modalDelete = bootstrap.Modal.getInstance(document.getElementById('modalConfirmDelete'));
            modalDelete.hide();
        }
    });
    </script>

    <script src="jquery.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="fontawesome/js/all.js"></script>
</body>

</html>