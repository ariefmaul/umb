<?php
include 'koneksi.php';

$sql = "
SELECT 
    pg.program,
    pg.kegiatan AS kegiatan_pagu,
    pj.nama_kegiatan,
    pj.harga_satuan, pj.jumlah AS jumlah_pengajuan, pj.frekuensi, pj.total AS total_pengajuan,
    pj.status,
    pc.tanggal_pencairan, IFNULL(pc.jumlah,0) AS jumlah_pencairan,
    pl.tanggal_pengeluaran, pl.jenis_pengeluaran, IFNULL(pl.jumlah,0) AS jumlah_pengeluaran
FROM pagu_anggaran pg
LEFT JOIN pengajuan_anggaran pj ON pj.bidang = pg.program AND pj.nama_kegiatan = pg.kegiatan
LEFT JOIN pencairan_anggaran pc ON pc.pengajuan_id = pj.id
LEFT JOIN pengeluaran_anggaran pl ON pl.pencairan_id = pc.id
ORDER BY pg.program, pj.nama_kegiatan
";

$data = mysqli_query($conn, $sql);
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pengeluaran Anggaran</title>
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

        .laporan {
            margin-left: 250px;
            margin-top: 60px;
            padding: 20px;
            width: calc(100% - 250px);
            transition: all 0.3s ease;
            min-height: 100vh;
        }

        .laporan.full {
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

            .laporan {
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
    </style>
</head>

<body>

    <!-- Header -->
    <header class="header-bar" id="headerBar">
        <button class="toggle-btn" id="toggleSidebar" aria-label="Toggle Sidebar">
            <i class="fa-solid fa-bars"></i>
        </button>
        <h5 class="fw-bold mb-0">Laporan Anggaran</h5>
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
                    <a href="laporan.php" class="nav-link active">
                        <i class="fa-solid fa-file-invoice-dollar ms-2 me-2"></i> Laporan Anggaran
                    </a>
                </li>
            </ul>
            <button type="button" class="btn btn-logout" onclick="window.location.href='logout.php'">

                <i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Keluar
            </button>
        </div>
    </nav>

    <!-- Konten Laporan Anggaran -->
    <main class="laporan" id="laporan">
        <div class="judul-pagu">
            <h4>Laporan Anggaran BIROAKAK</h4>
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
                        <option value="">Program</option>

                    </select>
                </span>
            </div>

        </div>
        <div class="table-responsive" style="margin-top: 24px;">
            <table class="table table-bordered table-hover align-middle text-center table-pagu" id="tabelLaporan"
                style="font-size:15px; min-width:1200px;">
                <thead>
                    <tr>
                        <th>Program</th>
                        <th>Kegiatan (Pagu)</th>
                        <th>Nama Kegiatan (Pengajuan)</th>
                        <th>Harga x Jumlah x Frek</th>
                        <th>Total Pengajuan</th>
                        <th>Status</th>
                        <th>Tanggal Pencairan</th>
                        <th>Jumlah Pencairan</th>
                        <th>Tanggal Pengeluaran</th>
                        <th>Jenis Pengeluaran</th>
                        <th>Jumlah Pengeluaran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($data)) : ?>
                        <tr>
                            <td><?= htmlspecialchars($row['program']) ?></td>
                            <td><?= htmlspecialchars($row['kegiatan_pagu']) ?></td>
                            <td><?= htmlspecialchars($row['nama_kegiatan']) ?></td>
                            <td>
                                <?= "Rp " . number_format($row['harga_satuan'], 0, ',', '.') ?>
                                x <?= $row['jumlah_pengajuan'] ?> x <?= $row['frekuensi'] ?>
                            </td>
                            <td><?= "Rp " . number_format($row['total_pengajuan'], 0, ',', '.') ?></td>
                            <td><?= $row['status'] ?></td>
                            <td><?= $row['tanggal_pencairan'] ?></td>
                            <td><?= "Rp " . number_format($row['jumlah_pencairan'], 0, ',', '.') ?></td>
                            <td><?= $row['tanggal_pengeluaran'] ?></td>
                            <td><?= $row['jenis_pengeluaran'] ?></td>
                            <td><?= "Rp " . number_format($row['jumlah_pengeluaran'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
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
    </main>

    <!-- Script -->
    <script>
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');
        const laporan = document.getElementById('laporan');

        function handleSidebar() {
            if (window.innerWidth <= 991.98) {
                sidebar.classList.remove('hide');
                sidebar.classList.remove('show');
                sidebar.style.left = '-200px';
                laporan.classList.add('full');
            } else {
                sidebar.classList.remove('hide');
                sidebar.classList.remove('show');
                sidebar.style.left = '0';
                laporan.classList.remove('full');
            }
        }

        toggleBtn.addEventListener('click', () => {
            if (window.innerWidth <= 991.98) {
                if (sidebar.style.left === '0px') {
                    sidebar.style.left = '-200px';
                    laporan.classList.add('full');
                } else {
                    sidebar.style.left = '0';
                    laporan.classList.remove('full');
                }
            } else {
                sidebar.classList.toggle('hide');
                laporan.classList.toggle('full');
            }
        });

        window.addEventListener('resize', handleSidebar);
        window.addEventListener('DOMContentLoaded', handleSidebar);

        // Filter dan cari data tabel
        const searchInput = document.getElementById('searchInput');
        const filterBidang = document.getElementById('filterBidang');
        const tabelLaporan = document.getElementById('tabelLaporan').getElementsByTagName('tbody')[0];
        let rowToEdit = null;

        function filterTable() {
            const search = searchInput.value.toLowerCase();
            const bidang = filterBidang ? filterBidang.value : "";
            Array.from(tabelLaporan.rows).forEach(row => {
                const text = row.innerText.toLowerCase();
                const bidangCell = row.cells[1].innerText;
                const show = text.includes(search) && (bidang === "" || bidangCell === bidang);
                row.style.display = show ? "" : "none";
            });
        }

        if (searchInput) searchInput.addEventListener('input', filterTable);
        if (filterBidang) filterBidang.addEventListener('change', filterTable);

        // Modal Edit
        document.querySelectorAll('#tabelLaporan .btn-warning').forEach((btn, idx) => {
            btn.addEventListener('click', function() {
                const row = btn.closest('tr');
                rowToEdit = row;
                document.getElementById('edit_id').value = idx + 1;
                document.getElementById('edit_program').value = row.cells[1].innerText;
                document.getElementById('edit_nama_kegiatan').value = row.cells[2].innerText;
                document.getElementById('edit_pagu').value = row.cells[3].innerText.replace(/[^0-9]/g, '');
                document.getElementById('edit_pengajuan').value = row.cells[4].innerText.replace(/[^0-9]/g,
                    '');
                document.getElementById('edit_pencairan').value = row.cells[5].innerText.replace(/[^0-9]/g,
                    '');
                document.getElementById('edit_pengeluaran').value = row.cells[6].innerText.replace(
                    /[^0-9]/g, '');
                document.getElementById('edit_sisa_dana').value = row.cells[7].innerText.replace(/[^0-9]/g,
                    '');
                var modalEdit = new bootstrap.Modal(document.getElementById('modalEditLaporan'));
                modalEdit.show();
            });
        });

        // Modal Hapus
        let rowToDelete = null;
        document.querySelectorAll('#tabelLaporan .btn-danger').forEach((btn) => {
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