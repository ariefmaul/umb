<?php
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

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="fontawesome/css/all.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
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

        .pengeluaran {
            margin-left: 250px;
            margin-top: 60px;
            padding: 20px;
            width: calc(100% - 250px);
            transition: all 0.3s ease;
            min-height: 100vh;
        }

        .pengeluaran.full {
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

            .pengeluaran {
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
            background: rgba(255, 255, 255, 0.8);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        #loading-spinner {
            border: 6px solid #f3f3f3;
            border-top: 6px solid #00A635;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg)
            }
        }
    </style>
</head>

<body>
    <!-- <div id="loading-overlay">
        <div id="loading-spinner"></div>
    </div> -->
    <!-- Header -->
    <header class="header-bar" id="headerBar">
        <button class="toggle-btn" id="toggleSidebar" aria-label="Toggle Sidebar">
            <i class="fa-solid fa-bars"></i>
        </button>
        <h5 class="fw-bold mb-0">Pengeluaran Anggaran</h5>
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
                    <a href="pengeluaran.php" class="nav-link active">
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

    <!-- Konten Pengeluaran Anggaran -->
    <main class="pengeluaran" id="pengeluaran">
        <div class="judul-pagu">
            <h4>Pengeluaran Anggaran BIROAKAK</h4>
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
                        <option value="snack">snack</option>
                        <option value="transportasi">transportasi</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </span>
            </div>
            <button class="btn btn-success btn-tambah" style="min-width:150px; height:40px; font-size:16px;"
                data-bs-toggle="modal" onclick="$('#modalTambahPengeluaran').modal('show');">
                <i class="fa fa-plus me-1"></i> Tambah Data
            </button>
        </div>
        <div class="table-responsive" style="margin-top: 24px;">
            <table class="table table-bordered table-hover align-middle text-center table-pagu" id="tabelPengeluaran"
                style="font-size:15px; min-width:1200px;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kegiatan</th>
                        <th>Jenis Pengeluaran</th>
                        <th>Tanggal Pengeluaran</th>
                        <th>Jumlah</th>
                        <th>Bukti</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </main>

    <!-- Form Tambah Data -->
    <div class="modal fade" id="modalTambahPengeluaran" tabindex="-1" aria-labelledby="modalTambahPengeluaranLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form class="modal-content" action="upload_pengeluaran.php" id="tambah_pengeluaran" method="post"
                enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title w-100 text-center">Tambah Data Pengeluaran Anggaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Kegiatan</label>
                            <select name="pencairan_id" class="form-select" required>
                                <option value="">-- Pilih Kegiatan / Pencairan --</option>
                                <?php
                                include 'koneksi.php';
                                $sql = "SELECT pc.id, pj.nama_kegiatan, pc.tanggal_pencairan
                                    FROM pencairan_anggaran pc
                                    LEFT JOIN pengajuan_anggaran pj ON pc.pengajuan_id = pj.id
                                    ORDER BY pc.tanggal_pencairan DESC";
                                $result = mysqli_query($conn, $sql);

                                if (!$result) {
                                    echo '<option disabled>Error mengambil data</option>';
                                } else {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        $kegiatan = $row['nama_kegiatan'] ?: 'Tanpa Kegiatan';
                                        $tanggal = date('d-m-Y', strtotime($row['tanggal_pencairan']));
                                        echo '<option value="' . $row['id'] . '">' . htmlspecialchars($kegiatan) . ' - ' . $tanggal . '</option>';
                                    }
                                }
                                ?>

                            </select>

                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jenis</label>
                            <input type="text" name="jenis" class="form-control" required
                                placeholder="Masukan jenis pengeluaran">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jumlah</label>
                            <input type="number" name="jumlah" class="form-control" required
                                placeholder="Masukan jumlah pengeluaran">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Upload Bukti</label>
                            <input type="file" name="bukti" class="form-control" required accept=".pdf">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success w-100">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Data -->
    <div class="modal fade" id="modalEditPengeluaran" tabindex="-1" aria-labelledby="modalEditPengeluaranLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form class="modal-content" id="formEditPengeluaran" action="edit_pengeluaran.php" method="post"
                enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title w-100 text-center" id="modalEditPengeluaranLabel">Edit Data Pengeluaran
                        Anggaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="edit_id" id="edit_id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Kegiatan</label>
                            <!-- <input type="text" name="edit_pencairan_id" id="edit_pencairan_id" class="form-control"
                placeholder="Pilih Kegiatan / Pencairan" readonly> -->
                            <select name="edit_pencairan_id" id="edit_pencairan_id" class="form-select" required>
                                <option value="">-- Pilih Kegiatan / Pencairan --</option>
                                <?php
                                // include 'koneksi.php';
                                $sql = "SELECT pc.id, pj.nama_kegiatan, pc.tanggal_pencairan
                                    FROM pencairan_anggaran pc
                                    LEFT JOIN pengajuan_anggaran pj ON pc.pengajuan_id = pj.id
                                    ORDER BY pc.tanggal_pencairan DESC";
                                $result = mysqli_query($conn, $sql);

                                if (!$result) {
                                    echo '<option disabled>Error mengambil data</option>';
                                } else {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        $kegiatan = $row['nama_kegiatan'] ?: 'Tanpa Kegiatan';
                                        $tanggal = date('d-m-Y', strtotime($row['tanggal_pencairan']));
                                        echo '<option value="' . $row['id'] . '">' . htmlspecialchars($kegiatan) . ' - ' . $tanggal . '</option>';
                                    }
                                }
                                ?>
                            </select>


                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jenis Pengeluaran</label>
                            <input type="text" name="edit_jenis" id="edit_jenis" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="edit_tanggal" id="edit_tanggal" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jumlah</label>
                            <input type="number" name="edit_jumlah" id="edit_jumlah" class="form-control" required>
                        </div>
                        <!-- <div class="col-md-12">
              <label class="form-label">Upload Bukti (jpg/png/pdf)</label>
              <input type="file" name="edit_bukti" id="edit_bukti" class="form-control"
                accept=".jpg,.jpeg,.png,.pdf">
              <small class="text-muted">Kosongkan jika tidak ingin mengubah bukti.</small>
            </div> -->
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
    <script src="jquery.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(function() {
            loadData();

            function showLoading() {
                // $('#loading-overlay').show();
            }

            function hideLoading() {
                // $('#loading-overlay').hide();
            }

            function loadData() {
                // showLoading();
                $.get('get_pengeluaran.php', res => {
                    let rows = '';
                    res.forEach((r, i) => {
                        // Ambil ekstensi file bukti
                        const ext = r.bukti_pengeluaran.split('.').pop().toLowerCase();

                        // Jika PDF, tampilkan ikon/link, kalau gambar tampilkan thumbnail
                        let buktiHtml = '';
                        if (ext === 'pdf') {
                            buktiHtml = `<a href="${r.bukti_pengeluaran}" target="_blank" class="btn btn-sm btn-outline-danger">
                      <i class="fa fa-file-pdf"></i> Lihat PDF
                    </a>`;
                        } else {
                            buktiHtml = `<a href="${r.bukti_pengeluaran}" target="_blank">
                      <img src="${r.bukti_pengeluaran}" class="img-bukti" />
                    </a>`;
                        }

                        rows += `<tr>
        <td>${i + 1}</td>
        <td>${r.kegiatan || '–'}</td>
        <td>${r.jenis_pengeluaran}</td>
        <td>${r.tanggal_pengeluaran}</td>
        <td>${r.jumlah}</td>
        <td>${buktiHtml}</td>
        <td>
          <button class="btn btn-warning btn-sm btn-edit" data-id="${r.id}"
          data-nama="${r.pencairan_id}"
            data-jenis="${r.jenis_pengeluaran}" data-tanggal="${r.tanggal_pengeluaran}"
            data-jumlah="${r.jumlah}" data-bukti="${r.bukti_pengeluaran}">
            <i class="fa fa-edit"></i>
          </button>
          <button class="btn btn-danger btn-sm btn-delete" data-id="${r.id}">
            <i class="fa fa-trash"></i>
          </button>
        </td>
      </tr>`;
                    });
                    $('#tabelPengeluaran tbody').html(rows);
                    hideLoading();
                }, 'json');
            }




            $('#tambah_pengeluaran , #formEditPengeluaran').submit(function(e) {
                e.preventDefault();
                showLoading();
                let fd = new FormData(this);
                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    success: () => {
                        Swal.fire('Berhasil', 'Data tersimpan', 'success').then(() => {
                            $('#modalTambahPengeluaran').modal('hide');
                            $('#modalEditPengeluaran').modal('hide');
                            loadData();
                        });
                    },
                    error: () => {
                        Swal.fire('Error', 'Terjadi kesalahan', 'error');
                    },
                    complete: hideLoading // ✅ selalu dijalankan di akhir (sukses/gagal)

                });

            });



            $(document).on('click', '.btn-delete', function() {
                let id = $(this).data('id');
                Swal.fire({
                    title: 'Konfirmasi',
                    text: 'Yakin ingin dihapus?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya'
                }).then(res => {
                    if (res.isConfirmed) {
                        showLoading();
                        $.post('delete_pengeluaran.php', {
                            id
                        }, data => {
                            if (data == '1') {
                                Swal.fire('Dihapus', 'Data berhasil dihapus',
                                    'success');
                                loadData();
                            } else Swal.fire('Gagal', 'Tidak berhasil dihapus',
                                'error');
                        }).always(hideLoading);
                    }
                });
            });

            $(document).on('click', '.btn-edit', function() {
                let m = $('#modalEditPengeluaran');
                m.find('#edit_id').val($(this).data('id'));
                m.find('#edit_pencairan_id').val($(this).data('nama'));
                m.find('#edit_jenis').val($(this).data('jenis'));
                m.find('#edit_tanggal').val($(this).data('tanggal'));
                m.find('#edit_jumlah').val($(this).data('jumlah'));
                // m.find('#edit_bukti').val($(this).data('bukti'));
                m.modal('show');
            });
        });
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');
        const pengeluaran = document.getElementById('pengeluaran');

        function handleSidebar() {
            if (window.innerWidth <= 991.98) {
                sidebar.classList.remove('hide');
                sidebar.classList.remove('show');
                sidebar.style.left = '-200px';
                pengeluaran.classList.add('full');
            } else {
                sidebar.classList.remove('hide');
                sidebar.classList.remove('show');
                sidebar.style.left = '0';
                pengeluaran.classList.remove('full');
            }
        }

        toggleBtn.addEventListener('click', () => {
            if (window.innerWidth <= 991.98) {
                if (sidebar.style.left === '0px') {
                    sidebar.style.left = '-200px';
                    pengeluaran.classList.add('full');
                } else {
                    sidebar.style.left = '0';
                    pengeluaran.classList.remove('full');
                }
            } else {
                sidebar.classList.toggle('hide');
                pengeluaran.classList.toggle('full');
            }
        });

        window.addEventListener('resize', handleSidebar);
        window.addEventListener('DOMContentLoaded',
            handleSidebar);

        // Filter dan cari data tabel
        const searchInput = document.getElementById('searchInput');
        const filterBidang = document.getElementById('filterBidang');
        const tabelPengeluaran = document.getElementById('tabelPengeluaran').getElementsByTagName('tbody')[0];
        let rowToEdit = null;

        function filterTable() {
            const search = searchInput.value.toLowerCase();
            const bidang = filterBidang ? filterBidang.value : "";
            Array.from(tabelPengeluaran.rows).forEach(row => {
                const text = row.innerText.toLowerCase();
                const bidangCell = row.cells[2].innerText;
                const show = text.includes(search) && (bidang === "" || bidangCell === bidang);
                row.style.display = show ? "" : "none";
            });
        }

        if (searchInput) searchInput.addEventListener('input', filterTable);
        if (filterBidang) filterBidang.addEventListener('change', filterTable);

        // Modal Edit
        document.querySelectorAll('#tabelPengeluaran .btn-warning').forEach((btn, idx) => {
            btn.addEventListener('click', function() {
                const row = btn.closest('tr');
                rowToEdit = row;
                document.getElementById('edit_id').value = idx + 1;
                document.getElementById('edit_nama_kegiatan').value = row.cells[1].innerText;
                document.getElementById('edit_jenis').value = row.cells[2].innerText;
                document.getElementById('edit_tanggal').value = row.cells[3].innerText;
                document.getElementById('edit_jumlah').value = row.cells[4].innerText;
                // Tidak perlu isi upload bukti
                var modalEdit = new bootstrap.Modal(document.getElementById('modalEditPengeluaran'));
                modalEdit.show();
            });
        });

        // Modal Hapus
        let rowToDelete = null;
        document.querySelectorAll('#tabelPengeluaran .btn-danger').forEach((btn) => {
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