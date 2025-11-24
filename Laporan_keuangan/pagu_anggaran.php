<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
include "koneksi.php";
// Tambah data
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'tambah') {
    echo "<script>localStorage.setItem('showLoading', 'true');</script>";
    $tahun = $_POST['tahun'];
    $program = $_POST['program'];
    $kegiatan = $_POST['kegiatan'];
    $total = $_POST['total'];
    $sisa = $_POST['sisa'];
    mysqli_query($conn, "INSERT INTO pagu_anggaran (tahun, program, kegiatan, total_anggaran, sisa_anggaran) VALUES ('$tahun', '$program', '$kegiatan', '$total', '$sisa')");
    header("Location: pagu_anggaran.php");
    exit();
}

// Edit data
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'edit') {
    echo "<script>localStorage.setItem('showLoading', 'true');</script>";
    $id = $_POST['id'];
    $tahun = $_POST['tahun'];
    $program = $_POST['program'];
    $kegiatan = $_POST['kegiatan'];
    $total = $_POST['total'];
    $sisa = $_POST['sisa'];
    mysqli_query($conn, "UPDATE pagu_anggaran SET tahun='$tahun', program='$program', kegiatan='$kegiatan', total_anggaran='$total', sisa_anggaran='$sisa' WHERE id='$id'");
    header("Location: pagu_anggaran.php");
    exit();
}

// Hapus data
if (isset($_GET['hapus'])) {
    echo "<script>localStorage.setItem('showLoading', 'true');</script>";
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pagu_anggaran WHERE id='$id'");
    header("Location: pagu_anggaran.php");
    exit();
}

// Ambil data untuk form edit
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM pagu_anggaran WHERE id='$id'");
    if (mysqli_num_rows($result) == 1) {
        $editData = mysqli_fetch_assoc($result);
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pagu Anggaran</title>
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
            width: 0;
            overflow: hidden;
            padding: 0;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                width: 0;
                left: -250px;
                padding: 0;
                transition: all 0.3s;
            }

            .sidebar.show {
                width: 200px;
                left: 0;
                padding-top: 18px;
                transition: all 0.3s;
            }

            .pagu_anggaran {
                margin-left: 0 !important;
                width: 100% !important;
            }

            .sidebar .btn-logout {
                position: static;
                margin: 12px;
                width: calc(100% - 24px);
            }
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

        .pagu_anggaran {
            margin-left: 250px;
            margin-top: 60px;
            padding: 20px;
            width: calc(100% - 250px);
            transition: all 0.3s ease;
            min-height: 100vh;
        }

        .pagu_anggaran.full {
            margin-left: 0;
            width: 100%;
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
            max-width: 220px;
        }

        .toolbar-pagu .filter-box {
            max-width: 180px;
        }

        .toolbar-pagu .btn-tambah {
            min-width: 120px;
        }

        #modalConfirmDelete .modal-dialog {
            max-width: 370px;
        }

        #modalConfirmDelete .modal-content {
            border-radius: 16px;
            min-height: 220px;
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
        <h5 class="fw-bold mb-0">Pagu Anggaran</h5>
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
                    <a href="dashboard.php  " class="nav-link">
                        <i class="fa-solid fa-gauge-high ms-2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="pagu_anggaran.php  " class="nav-link active">
                        <i class="fa-solid fa-coins ms-2 me-2"></i> Pagu Anggaran
                    </a>
                </li>
                <li class="nav-item">
                    <a href="pengajuan.php  " class="nav-link">
                        <i class="fa-solid fa-file-circle-plus ms-2 me-2"></i> Pengajuan Anggaran
                    </a>
                </li>
                <li class="nav-item">
                    <a href="pencairan.php  " class="nav-link">
                        <i class="fa-solid fa-money-check-dollar ms-2 me-2"></i> Pencairan Anggaran
                    </a>
                </li>
                <li class="nav-item">
                    <a href="pengeluaran.php  " class="nav-link">
                        <i class="fa-solid fa-arrow-up-right-dots ms-2 me-2"></i> Pengeluaran Anggaran
                    </a>
                </li>
                <li class="nav-item">
                    <a href="laporan.php  " class="nav-link">
                        <i class="fa-solid fa-file-invoice-dollar ms-2 me-2"></i> Laporan Anggaran
                    </a>
                </li>
            </ul>
            <button type="button" class="btn btn-logout" onclick="window.location.href='logout.php'">

                <i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Keluar
            </button>
        </div>
    </nav>

    <!-- Konten Pagu Anggaran -->
    <main class="pagu_anggaran" id="pagu_anggaran">
        <div class="judul-pagu">
            <h4>Pagu Anggaran BIROAKAK</h4>
            <h5>Universitas Mayasari Bakti</h5>
        </div>
        <div class="toolbar-pagu mb-1 mt-2" style="min-height:70px;">
            <div class="d-flex gap-3 align-items-center">
                <span class="search-box" style="width:200px;">
                    <input type="text" class="form-control" id="searchInput" placeholder="Cari data..."
                        style="height:40px; font-size:16px;">
                </span>
                <span class="filter-box" style="width:150px;">
                    <select class="form-select" id="filterTahun" style="height:40px; font-size:16px;">
                        <option value="">Tahun</option>
                        <?php
                        $tahunList = mysqli_query($conn, "SELECT DISTINCT tahun FROM pagu_anggaran ORDER BY tahun DESC");
                        while ($t = mysqli_fetch_assoc($tahunList)) {
                            echo "<option value='{$t['tahun']}'>{$t['tahun']}</option>";
                        }
                        ?>
                    </select>

                </span>
            </div>

        </div>
        <!-- Form Tambah/Edit -->
        <div class="mt-1">
            <p>Tambah atau Edit</p>
            <form method="POST" onsubmit="showLoading()">
                <input type="hidden" name="aksi" value="<?= $editData ? 'edit' : 'tambah'; ?>">
                <?php if ($editData): ?>
                    <input type="hidden" name="id" value="<?= $editData['id']; ?>">
                <?php endif; ?>
                <div class="row mb-3">
                    <div class="col-md-2">
                        <input type="number" name="tahun" class="form-control" placeholder="Tahun"
                            value="<?= $editData['tahun'] ?? ''; ?>" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="program" class="form-control" placeholder="Program"
                            value="<?= $editData['program'] ?? ''; ?>" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="kegiatan" class="form-control" placeholder="Kegiatan"
                            value="<?= $editData['kegiatan'] ?? ''; ?>" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="total" class="form-control" placeholder="Total Anggaran"
                            value="<?= $editData['total_anggaran'] ?? ''; ?>" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="sisa" class="form-control" placeholder="Sisa Anggaran"
                            value="<?= $editData['sisa_anggaran'] ?? ''; ?>" required>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit"
                        class="btn btn-success"><?= $editData ? 'Simpan Perubahan' : 'Tambah Data'; ?></button>
                    <?php if ($editData): ?>
                        <a href="pagu_anggaran.php" class="btn btn-secondary">Batal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        <div class="table-responsive" style="margin-top: 24px;">
            <table class="table table-bordered table-hover align-middle text-center table-pagu" id="tabelPagu"
                style="font-size:15px; min-width:1200px;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tahun</th>
                        <th>Program</th>
                        <th>Nama Kegiatan</th>
                        <th>Total Anggaran</th>
                        <th>Sisa Anggaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $q = mysqli_query($conn, "SELECT * FROM pagu_anggaran ORDER BY tahun DESC");
                    while ($r = mysqli_fetch_assoc($q)) {
                        $sisa = isset($r['sisa_anggaran']) ? $r['sisa_anggaran'] : 0;
                    ?>
                        <tr>
                            <td><?= $no++; ?>.</td>
                            <td><?= $r['tahun']; ?></td>
                            <td><?= $r['program']; ?></td>
                            <td><?= $r['kegiatan']; ?></td>
                            <td>Rp <?= number_format($r['total_anggaran'], 0, ',', '.'); ?></td>
                            <td>Rp <?= number_format($sisa, 0, ',', '.'); ?></td>
                            <td>
                                <a href="?edit=<?= $r['id']; ?>" class="btn btn-warning btn-sm"><i
                                        class="fa fa-edit"></i></a>
                                <a href="?hapus=<?= $r['id']; ?>" onclick="return confirm('Yakin ingin menghapus?')"
                                    class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>


    </main>

    <!-- Modal Tambah Data -->
    <div class="modal fade" id="modalTambahPagu" tabindex="-1" aria-labelledby="modalTambahPaguLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title w-100 text-center" id="modalTambahPaguLabel">Tambah Data Pagu Anggaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tahun" class="form-label">Tahun</label>
                        <input type="number" class="form-control" id="tahun" name="tahun" required
                            placeholder="Masukan Tahun" min="0">
                    </div>
                    <div class="mb-3">
                        <label for="program" class="form-label">Program</label>
                        <input type="text" class="form-control" id="program" name="program" required
                            placeholder="Masukan nama program">
                    </div>
                    <div class="mb-3">
                        <label for="kegiatan" class="form-label">Nama Kegiatan</label>
                        <input type="text" class="form-control" id="kegiatan" name="kegiatan" required
                            placeholder="Masukan nama kegiatan">
                    </div>
                    <div class="mb-3">
                        <label for="total" class="form-label">Total Anggaran</label>
                        <input type="number" class="form-control" id="total" name="total" required
                            placeholder="Masukan total anggaran" min="0">
                    </div>
                    <div class="mb-3">
                        <label for="sisa" class="form-label">Sisa Anggaran</label>
                        <input type="number" class="form-control" id="sisa" name="sisa" required
                            placeholder="Masukan sisa anggaran" min="0">
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-center">
                    <button type="submit" class="btn btn-success w-100">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="modalEditPagu" tabindex="-1" aria-labelledby="modalEditPaguLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title w-100 text-center" id="modalEditPaguLabel">Edit Data Pagu Anggaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="editIndex">
                    <div class="mb-3">
                        <label for="edit_tahun" class="form-label">Tahun</label>
                        <input type="number" class="form-control" id="edit_tahun" required min="0">
                    </div>
                    <div class="mb-3">
                        <label for="edit_program" class="form-label">Program</label>
                        <input type="text" class="form-control" id="edit_program" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_kegiatan" class="form-label">Nama Kegiatan</label>
                        <input type="text" class="form-control" id="edit_kegiatan" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_total" class="form-label">Total Anggaran</label>
                        <input type="number" class="form-control" id="edit_total" required min="0">
                    </div>
                    <div class="mb-3">
                        <label for="edit_sisa" class="form-label">Sisa Anggaran</label>
                        <input type="number" class="form-control" id="edit_sisa" required min="0">
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-center">
                    <button type="submit" class="btn btn-warning w-100 text-dark fw-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tambahkan modal konfirmasi hapus sebelum </body> -->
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

        document.addEventListener("DOMContentLoaded", () => {
            if (localStorage.getItem('showLoading') === 'true') {
                document.getElementById("loading-overlay").style.display = "flex";
                localStorage.removeItem('showLoading');
            }
        });
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');
        const pagu_anggaran = document.getElementById('pagu_anggaran');

        function handleSidebar() {
            if (window.innerWidth <= 991.98) {
                sidebar.classList.toggle('show');
            } else {
                sidebar.classList.toggle('hide');
                pagu_anggaran.classList.toggle('full');
            }
        }

        toggleBtn.addEventListener('click', handleSidebar);

        // Close sidebar on outside click (mobile)
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 991.98) {
                if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });

        // Responsive reset on resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 991.98) {
                sidebar.classList.remove('show');
                sidebar.classList.remove('hide');
                pagu_anggaran.classList.remove('full');
            }
        });

        // Filter dan cari data tabel
        const searchInput = document.getElementById('searchInput');
        const filterTahun = document.getElementById('filterTahun');
        const tabelPagu = document.getElementById('tabelPagu').getElementsByTagName('tbody')[0];

        function filterTable() {
            const search = searchInput.value.toLowerCase();
            const tahun = filterTahun.value;
            Array.from(tabelPagu.rows).forEach(row => {
                const text = row.innerText.toLowerCase();
                const tahunCell = row.cells[1].innerText;
                const show = text.includes(search) && (tahun === "" || tahunCell === tahun);
                row.style.display = show ? "" : "none";
            });
        }

        searchInput.addEventListener('input', filterTable);
        filterTahun.addEventListener('change', filterTable);

        let rowToDelete = null; // Simpan baris yang akan dihapus

        document.querySelectorAll('#tabelPagu .btn-danger').forEach((btn) => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                rowToDelete = btn.closest('tr');
                var modalDelete = new bootstrap.Modal(document.getElementById('modalConfirmDelete'));
                modalDelete.show();
            });
        });

        document.getElementById('btnDeleteConfirm').addEventListener('click', function() {
            if (rowToDelete) {
                // Simulasi hapus baris dari tabel
                rowToDelete.remove();
                rowToDelete = null;
                var modalDelete = bootstrap.Modal.getInstance(document.getElementById('modalConfirmDelete'));
                modalDelete.hide();
                // Tampilkan notifikasi sukses jika ingin
                // alert('Data berhasil dihapus.');
            }
        });

        // Modal Edit & Alert Hapus
        const editButtons = document.querySelectorAll('.btn-warning');
        editButtons.forEach((btn, index) => {
            btn.addEventListener('click', () => {
                const row = btn.closest('tr');
                document.getElementById('editIndex').value = index;
                document.getElementById('edit_tahun').value = row.cells[1].innerText;
                document.getElementById('edit_program').value = row.cells[2].innerText;
                document.getElementById('edit_kegiatan').value = row.cells[3].innerText;
                document.getElementById('edit_total').value = row.cells[4].innerText.replace(/[^0-9]/g, '');
                document.getElementById('edit_sisa').value = row.cells[5].innerText.replace(/[^0-9]/g, '');

                const modal = new bootstrap.Modal(document.getElementById('modalEditPagu'));
                modal.show();
            });
        });
    </script>

    <script src="jquery.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="fontawesome/js/all.js"></script>
</body>

</html>