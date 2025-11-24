<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
} ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pencairan Anggaran</title>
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

        .pencairan {
            margin-left: 250px;
            margin-top: 60px;
            padding: 20px;
            width: calc(100% - 250px);
            transition: all 0.3s ease;
            min-height: 100vh;
        }

        .pencairan.full {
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

            .pencairan {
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
    </style>
</head>

<body>

    <!-- Header -->
    <header class="header-bar" id="headerBar">
        <button class="toggle-btn" id="toggleSidebar" aria-label="Toggle Sidebar">
            <i class="fa-solid fa-bars"></i>
        </button>
        <h5 class="fw-bold mb-0">Pencairan Anggaran</h5>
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
                    <a href="pengajuan.php" class="nav-link">
                        <i class="fa-solid fa-file-circle-plus ms-2 me-2"></i> Pengajuan Anggaran
                    </a>
                </li>
                <li class="nav-item">
                    <a href="pencairan.php" class="nav-link active">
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

    <!-- Konten Pencairan Anggaran -->
    <main class="pencairan" id="pencairan">
        <div class="judul-pagu">
            <h4>Pencairan Anggaran BIROAKAK</h4>
            <h5>Universitas Mayasari Bakti</h5>
        </div>
        <div class="toolbar-pagu mb-4 mt-2" style="min-height:70px;">
            <div class="d-flex gap-3 align-items-center">
                <span class="search-box" style="width:200px;">
                    <input type="text" class="form-control" id="searchInput" placeholder="Cari data..."
                        style="height:40px; font-size:16px;">
                </span>
                <span class="filter-box" style="width:150px;">
                    <select name="bidang" class="form-select form-select-sm" id="filterBidang" required>
                        <?php
                        include 'koneksi.php';
                        $pengajuan = $conn->query("SELECT * FROM pagu_anggaran");
                        while ($data = $pengajuan->fetch_assoc()) {
                            echo '<option value"' . $data['program'] . '">' . $data['program'] . '</option>';
                        }
                        ?>
                    </select>
                </span>
            </div>
            <button class="btn btn-success btn-tambah" style="min-width:150px; height:40px; font-size:16px;"
                data-bs-toggle="modal" data-bs-target="#modalTambahPencairan">
                <i class="fa fa-plus me-1"></i> Tambah Data
            </button>
        </div>
        <div class="table-responsive" style="margin-top: 24px;">
            <table class="table table-bordered table-hover align-middle text-center table-pagu" id="tabelPencairan"
                style="font-size:15px; min-width:1200px;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Ring</th>
                        <th>Bidang</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($conn, "
  SELECT 
    pencairan_anggaran.id,
    pengajuan_anggaran.kode_ring,
    pengajuan_anggaran.bidang,
    pengajuan_anggaran.nama_kegiatan,
    pencairan_anggaran.tanggal_pencairan AS tanggal,
    pencairan_anggaran.jumlah,
    pencairan_anggaran.catatan
  FROM pencairan_anggaran
  JOIN pengajuan_anggaran ON pencairan_anggaran.pengajuan_id = pengajuan_anggaran.id
  ORDER BY tanggal DESC
");

                    while ($row = mysqli_fetch_assoc($query)) {
                    ?>
                        <tr>
                            <td><?= $no++ ?>.</td>
                            <td><?= $row['kode_ring'] ?></td>
                            <td><?= $row['bidang'] ?></td>
                            <td><?= $row['nama_kegiatan'] ?></td>
                            <td><?= $row['tanggal'] ?></td>
                            <td>Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
                            <td><?= $row['catatan'] ?></td>
                            <td>
                                <button class="btn btn-warning btn-sm btn-edit" data-id="<?= $row['id'] ?>"
                                    data-kode_ring="<?= htmlspecialchars($row['kode_ring']) ?>"
                                    data-bidang="<?= htmlspecialchars($row['bidang']) ?>"
                                    data-nama="<?= htmlspecialchars($row['nama_kegiatan']) ?>"
                                    data-tanggal="<?= $row['tanggal'] ?>" data-jumlah="<?= $row['jumlah'] ?>"
                                    data-catatan="<?= htmlspecialchars($row['catatan']) ?>">
                                    <i class="fa fa-edit"></i>
                                </button>
                                <button class="btn btn-danger btn-sm btn-delete" data-id="<?= $row['id'] ?>">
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
    <div class="modal fade" id="modalTambahPencairan" tabindex="-1" aria-labelledby="modalTambahPencairanLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form class="modal-content" action="upload_pencairan.php" method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title w-100 text-center" id="modalTambahPencairanLabel">Tambah Data Pencairan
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
                            <select name="bidang" class="form-select form-select-sm" id="bidang" required>
                                <?php
                                // include 'koneksi.php';
                                $pengajuan = $conn->query("SELECT * FROM pagu_anggaran");
                                while ($data = $pengajuan->fetch_assoc()) {
                                    echo '<option value"' . $data['program'] . '">' . $data['program'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kegiatan</label>
                            <select name="pengajuan_id" class="form-select form-select-sm" required>
                                <option value="">Pilih Kegiatan</option>
                                <?php
                                $q = mysqli_query($conn, "SELECT id, kode_ring, nama_kegiatan FROM pengajuan_anggaran ORDER BY nama_kegiatan");
                                while ($r = mysqli_fetch_assoc($q)) {
                                    echo '<option value="' . $r['id'] . '">' . $r['kode_ring'] . ' - ' . $r['nama_kegiatan'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jumlah</label>
                            <input type="number" name="jumlah" class="form-control form-control-sm" required
                                placeholder="Masukkan jumlah pencairan" min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Catatan</label>
                            <input type="text" name="catatan" class="form-control form-control-sm"
                                placeholder="Tambahkan catatan">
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
    <div class="modal fade" id="modalEditPencairan" tabindex="-1" aria-labelledby="modalEditPencairanLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form class="modal-content" id="formEditPencairan" action="edit_pencairan.php" method="post"
                enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title w-100 text-center" id="modalEditPencairanLabel">Edit Data Pencairan Anggaran
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="edit_id" id="edit_id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Kode Ring</label>
                            <input type="text" name="edit_kode_ring" id="edit_kode_ring"
                                class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bidang</label>
                            <select name="edit_bidang" class="form-select form-select-sm" id="edit_bidang" required>
                                <?php
                                // include 'koneksi.php';
                                $pengajuan = $conn->query("SELECT * FROM pagu_anggaran");
                                while ($data = $pengajuan->fetch_assoc()) {
                                    echo '<option value"' . $data['program'] . '">' . $data['program'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Kegiatan</label>
                            <select name="edit_nama_kegiatan" id="edit_nama_kegiatan" class="form-select form-select-sm"
                                required>
                                <option value="">Pilih Kegiatan</option>
                                <?php
                                $q = mysqli_query($conn, "SELECT id, kode_ring, nama_kegiatan FROM pengajuan_anggaran ORDER BY nama_kegiatan");
                                while ($r = mysqli_fetch_assoc($q)) {
                                    echo '<option value="' . $r['id'] . '">' . $r['kode_ring'] . ' - ' . $r['nama_kegiatan'] . '</option>';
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
                            <label class="form-label">Jumlah</label>
                            <input type="number" name="edit_jumlah" id="edit_jumlah"
                                class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Catatan</label>
                            <input type="text" name="edit_catatan" id="edit_catatan"
                                class="form-control form-control-sm">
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');
        const pencairan = document.getElementById('pencairan');

        function handleSidebar() {
            if (window.innerWidth <= 991.98) {
                sidebar.classList.remove('hide');
                sidebar.classList.remove('show');
                sidebar.style.left = '-200px';
                pencairan.classList.add('full');
            } else {
                sidebar.classList.remove('hide');
                sidebar.classList.remove('show');
                sidebar.style.left = '0';
                pencairan.classList.remove('full');
            }
        }

        toggleBtn.addEventListener('click', () => {
            if (window.innerWidth <= 991.98) {
                if (sidebar.style.left === '0px') {
                    sidebar.style.left = '-200px';
                    pencairan.classList.add('full');
                } else {
                    sidebar.style.left = '0';
                    pencairan.classList.remove('full');
                }
            } else {
                sidebar.classList.toggle('hide');
                pencairan.classList.toggle('full');
            }
        });

        window.addEventListener('resize', handleSidebar);
        window.addEventListener('DOMContentLoaded', handleSidebar);

        // Filter dan cari data tabel
        const searchInput = document.getElementById('searchInput');
        const filterBidang = document.getElementById('filterBidang');
        const tabelPencairan = document.getElementById('tabelPencairan').getElementsByTagName('tbody')[0];

        function filterTable() {
            const search = searchInput.value.toLowerCase();
            const bidang = filterBidang.value;
            Array.from(tabelPencairan.rows).forEach(row => {
                const text = row.innerText.toLowerCase();
                const bidangCell = row.cells[2].innerText;
                const show = text.includes(search) && (bidang === "" || bidangCell === bidang);
                row.style.display = show ? "" : "none";
            });
        }

        searchInput.addEventListener('input', filterTable);
        filterBidang.addEventListener('change', filterTable);

        // Edit Data
        let rowToEdit = null;
        document.querySelectorAll('#tabelPencairan .btn-warning').forEach((btn, idx) => {
            // Edit Data
            $(document).on('click', '.btn-edit', function() {
                $('#edit_id').val($(this).data('id'));
                $('#edit_kode_ring').val($(this).data('kode_ring'));
                $('#edit_bidang').val($(this).data('bidang'));
                $('#edit_nama_kegiatan').val($(this).data('nama'));
                $('#edit_tanggal').val($(this).data('tanggal'));
                $('#edit_jumlah').val($(this).data('jumlah'));
                $('#edit_catatan').val($(this).data('catatan'));

                const modalEdit = new bootstrap.Modal(document.getElementById('modalEditPencairan'));
                modalEdit.show();
            });

            // Hapus Data
            let idToDelete = null;
            $(document).on('click', '.btn-delete', function() {
                idToDelete = $(this).data('id');
                const modalDelete = new bootstrap.Modal(document.getElementById('modalConfirmDelete'));
                modalDelete.show();
            });

            $('#btnDeleteConfirm').on('click', function() {
                if (idToDelete) {
                    $.post('proses_pencairan.php', {
                        id: idToDelete,
                        aksi: 'hapus'
                    }, function(res) {
                        if (res === 'success') {
                            const modalDelete = bootstrap.Modal.getInstance(document.getElementById(
                                'modalConfirmDelete'));
                            modalDelete.hide();
                            Swal.fire('Dihapus!', 'Data berhasil dihapus.', 'success').then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Gagal', res, 'error');
                        }
                    });
                }
            });

        });

        // Hapus Data
        let rowToDelete = null;
        document.querySelectorAll('#tabelPencairan .btn-danger').forEach((btn) => {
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
        // Simpan Tambah Pencairan
        $('#modalTambahPencairan form').on('submit', function(e) {
            e.preventDefault();
            const form = $(this)[0];
            const data = new FormData(form);
            data.append('aksi', 'tambah');

            $.ajax({
                url: 'proses_pencairan.php',
                method: 'POST',
                data: data,
                contentType: false,
                processData: false,
                success: function(res) {
                    if (res === 'success') {
                        $('#modalTambahPencairan').modal('hide');
                        Swal.fire('Berhasil', 'Data berhasil ditambahkan', 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Gagal', res, 'error');
                    }
                }
            });
        });

        // Simpan Edit
        $('#formEditPencairan').on('submit', function(e) {
            e.preventDefault();
            const form = $(this)[0];
            const data = new FormData(form);
            data.append('aksi', 'edit');

            $.ajax({
                url: 'proses_pencairan.php',
                method: 'POST',
                data: data,
                contentType: false,
                processData: false,
                success: function(res) {
                    if (res === 'success') {
                        $('#modalEditPencairan').modal('hide');
                        Swal.fire('Berhasil', 'Data berhasil diperbarui', 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Gagal', res, 'error');
                    }
                }
            });
        });

        // Hapus Data
        $('#btnDeleteConfirm').on('click', function() {
            const id = rowToDelete.querySelector('.btn-warning').dataset.id; // pastikan tombol edit punya data-id

            $.post('proses_pencairan.php', {
                id: id,
                aksi: 'hapus'
            }, function(res) {
                if (res === 'success') {
                    var modalDelete = bootstrap.Modal.getInstance(document.getElementById(
                        'modalConfirmDelete'));
                    modalDelete.hide();
                    Swal.fire('Dihapus!', 'Data berhasil dihapus.', 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Gagal', res, 'error');
                }
            });
        });
    </script>

    <script src="jquery.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="fontawesome/js/all.js"></script>
</body>

</html>