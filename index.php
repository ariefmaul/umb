<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
if (!in_array($_SESSION['tipe'], ['Arsip', 'Dekan'])) {
    header("Location: login.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>UMB E-Arsip</title>
    <link rel="shortcut icon" href="assets/logo/umb_logo.png" type="image/x-icon">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="assets/font/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* --- Global Layout --- */
        html,
        body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            background-color: #f4f6f9;
        }

        #page-wrapper {
            display: flex;
            flex: 1;
        }

        #main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            margin-left: 250px;
            transition: margin-left 0.3s ease;
        }

        #main-content {
            flex: 1;
            padding: 20px;
        }

        footer {
            background-color: #0F7A66;
            color: white;
            text-align: center;
            padding: 12px 0;
        }

        /* --- Sidebar --- */
        .sidebar {
            width: 250px;
            background-color: #00A635;
            color: white;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1040;
            transition: transform 0.3s ease, width 0.3s ease;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            transform: translateX(0);
        }

        .sidebar-wrapper {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .sidebar .nav-link {
            color: white;
            padding: 10px 20px;
            display: flex;
            align-items: center;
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

        .btn-keluar {
            background-color: #ffc107;
            color: black;
            text-align: center;
            padding: 6px 0;
            border: none;
            border-radius: 5px;
            width: calc(100% - 24px);
            margin: 0 auto 12px auto;
            margin-top: auto;
        }

        .sidebar h6 {
            text-align: center;
            font-size: 18px;
            margin-top: 5px;
        }

        /* --- Table Style --- */
        .table-wrapper {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 12px;
            overflow-x: auto;
        }

        .table td,
        .table th {
            border: 1px solid #ddd;
            vertical-align: middle;
            background-color: #fff;
            text-align: center;
        }

        .table td:last-child,
        .table th:last-child {
            width: 100px;
        }

        td {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        td .pdf-box span {
            display: inline-block;
            max-width: 160px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        /* --- Toggle Button --- */
        #sidebarToggle {
            position: fixed;
            top: 15px;
            left: 15px;
            background: #00A635;
            border: none;
            color: white;
            padding: 6px 10px;
            z-index: 1050;
            border-radius: 4px;
            display: none;
        }

        /* --- Overlay --- */
        #overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1035;
            display: none;
        }

        /* --- Loading Overlay --- */
        #loading-overlay {
            position: fixed;
            z-index: 9999;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 166, 53, 0.85);
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        @keyframes jump {

            0%,
            100% {
                transform: translateY(0);
            }

            30% {
                transform: translateY(-18px);
            }
        }

        #jumping-text .jump {
            display: inline-block;
            animation: jump 1.2s infinite;
        }

        footer {
            background-color: #0F7A66;
            color: white;
            text-align: center;
            padding: 12px 0;
        }




        #jumping-text .jump {
            display: inline-block;
            animation: jump 1.2s infinite;
        }

        /* --- Responsive Behavior --- */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
                width: 250px !important;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            #main-wrapper {
                margin-left: 0 !important;
            }

            .sidebar .nav-link span,
            .sidebar h6,
            .sidebar a {
                font-size: 14px !important;
            }

            .sidebar img {
                width: 40px !important;
                margin-top: 10px;
            }

            .sidebar .nav-link {
                text-align: center;
                padding: 10px 0;
                font-size: 0.9rem;
            }

            .btn-keluar {
                font-size: 0;
            }

            .btn-keluar i {
                font-size: 1.2rem;
            }

            #sidebarToggle {
                display: flex !important;
            }
        }
    </style>
    <!-- PHP untuk animasi delay -->
    <?php for ($i = 1; $i <= 18; $i++): ?>
        <style>
            #jumping-text .jump:nth-child(<?= $i ?>) {
                animation-delay: <?= ($i - 1) * 0.08 ?>s;
            }
        </style>
    <?php endfor; ?>
</head>


<body>
    <button id="sidebarToggle" class="">
        <i class="fas fa-bars"></i>
    </button>

    <div id="loading-overlay"
        style="display:none; position:fixed;z-index:9999;top:0;left:0;width:100vw;height:100vh;background:rgba(0,166,53,0.85);display:flex;flex-direction:column;align-items:center;justify-content:center;">
        <img src="assets/logo/umb_logo.png" alt="" width="110" class="mb-3">
        <div id="jumping-text"
            style="font-size:38px;font-weight:bold;color:white;letter-spacing:2px;display:flex;gap:2px;">
            <span class="jump">T</span><span class="jump">u</span><span class="jump">n</span><span class="jump">g</span>
            <span class="jump">g</span><span class="jump">u</span><span style="width:10px;"></span>
            <span class="jump">S</span><span class="jump">e</span><span class="jump">b</span><span class="jump">e</span>
            <span class="jump">n</span><span class="jump">t</span><span class="jump">a</span><span class="jump">r</span>
            <span class="jump">.</span><span class="jump">.</span>
        </div>
    </div>

    <div id="page-wrapper">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-wrapper">
                <div class="logo-wrapper mb-4">
                    <img src="assets/logo/umb_logo.png" alt="Logo Universitas" class="img-fluid" />
                </div>
                <h6>UNIVERSITAS MAYASARI BAKTI</h6>
                <ul class="nav flex-column mt-3" id="sidebar-menu">
                    <a href="index.php?page=dashboard"
                        class="nav-link text-white <?php if (isset($_GET['page']) && $_GET['page'] == 'dashboard') echo 'active'; ?>">
                        <i class="fa-solid fa-house ms-1 me-3"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="index.php?page=arsip_surat"
                        class="nav-link text-white <?php if (isset($_GET['page']) && $_GET['page'] == 'arsip_surat') echo 'active'; ?>">
                        <i class="fa-solid fa-envelope ms-2 me-3"></i>
                        <span>Arsip Surat</span>
                    </a>
                    <a href="index.php?page=arsip_kerjasama"
                        class="nav-link text-white <?php if (isset($_GET['page']) && $_GET['page'] == 'arsip_kerjasama') echo 'active'; ?>">
                        <i class="fa-solid fa-handshake-simple ms-2 me-3"></i>
                        <span>Arsip Kerja Sama</span>
                    </a>
                    <?php


                    if ($_SESSION['id'] == 'Perpus') {

                        $active = (isset($_GET['page']) && $_GET['page'] == 'pengunjung') ? 'active' : '';
                        echo '
            <a href="index.php?page=pengunjung" class="nav-link text-white ' . $active . '">
                <i class="fa-solid fa-person ms-2 me-3"></i>
                <span>Pengunjung</span>
            </a>
            ';


                        $active1 = (isset($_GET['page']) && $_GET['page'] == 'buku') ? 'active' : '';
                        echo '
            <a href="index.php?page=buku" class="nav-link text-white ' . $active1 . '">
                <i class="fa-solid fa-book ms-2 me-3"></i>
                <span>Buku</span>
            </a>
            ';
                    }
                    ?>
                </ul>

                <a href="logout.php" class="btn btn-keluar">
                    <i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Keluar
                </a>
            </div>
        </div>

        <!-- Main Area -->
        <div id="main-wrapper" class="">
            <div id="main-content" class="container pe-4">
                <?php
                $page = $_GET['page'] ?? 'dashboard';
                $allowed_pages = ['dashboard', 'arsip_surat', 'arsip_kerjasama', 'ijazah', 'pengunjung', 'buku'];

                // Jika halaman tidak valid
                if (!in_array($page, $allowed_pages)) {
                    $page = 'dashboard';
                }

                // Validasi akses untuk halaman tertentu
                if ($page === 'ijazah') {
                    if (!(isset($_SESSION['id']) && ($_SESSION['id'] === 'Akademik' || $_SESSION['tipe'] === 'Dekan'))) {
                        echo "<script>alert('Akses ditolak! Hanya Akademik atau Dekan yang dapat mengakses halaman ini.'); window.location.href = 'index.php?page=dashboard';</script>";
                        exit;
                    }
                }
                if ($page === 'pengunjung') {
                    if (!(isset($_SESSION['id']) && ($_SESSION['id'] === 'Perpus'))) {
                        echo "<script>alert('Akses ditolak! Hanya Petugas Perpus yang dapat mengakses halaman ini.'); window.location.href = 'index.php?page=dashboard';</script>";
                        exit;
                    }
                }

                // Load halaman setelah validasi
                include("load/$page.php");
                ?>

            </div>

            <!-- Footer -->
            <footer class="text-center">
                <small>&copy; <?= date('Y') ?> UNIVERSITAS MAYASARI BAKTI. All rights reserved.</small><br>
                <small class="text-light">Dibuat oleh siswa PKL dari SMKN 2 Tasikmalaya</small>

            </footer>

        </div>

    </div>

    <div id="aksi" class="d-none"></div>

    <!-- Scripts -->
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/jquery.js"></script>
    <script src="assets/font/js/all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function lapkerma(id) {
            var id = {
                id: id
            }
            $("#aksi").load('proses/status.php', id, function(hasil) {
                // alert(hasil);
                if (hasil == 1) {
                    kerjasama();
                }
            })
        }

        $('#sidebarToggle').on('click', function() {
            $('#sidebar').toggleClass('show');
            $('#overlay').toggle();
        });

        $('#overlay').on('click', function() {
            $('#sidebar').removeClass('show');
            $('#overlay').hide();
        });

        function hapus_ijazah(id) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger"
                },
                buttonsStyling: false
            });

            swalWithBootstrapButtons.fire({
                title: "Apakah kamu yakin?",
                text: "Data ini akan dihapus secara permanen!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya, tetap hapus!",
                cancelButtonText: "Tidak, batal!",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Kirim permintaan hapus ke PHP via AJAX
                    showLoading();
                    $.post("proses/hapus_ijazah.php", {
                        id: id
                    }, function(res) {
                        if (res === "success") {
                            hideLoading()
                            swalWithBootstrapButtons.fire(
                                "Terhapus!",
                                "Akun telah terhapus!",
                                "success"
                            ).then(() => {
                                ijazah(); // Refresh tabel
                            });
                        } else {
                            hideLoading();
                            swalWithBootstrapButtons.fire(
                                "Gagal!",
                                res,
                                "error"
                            );
                        }
                    });
                } else if (result.dismiss === Swal.DismissReason.cancel) {

                    swalWithBootstrapButtons.fire(
                        "Dibatalkan",
                        "Akun masih aman kok :)",
                        "error"
                    );
                }
            });
        }

        function ijazah() {
            var data = {
                cari: $("#cari1").val(),
                fakultas: $("#cari2").val(),
                tanggal: $("#tanggal1").val()
            }
            $("#konten_ijazah").load("load/load/ijazah.php", data)
        }
        // Opsional: Sembunyikan semuanya saat halaman baru dibuka
        window.addEventListener("DOMContentLoaded", () => {
            handleJenisChange(); // atau sembunyikan semua jika ingin awalnya kosong
            // gantiselek(); // atau sembunyikan semua jika ingin awalnya kosong
        });

        function showLoading() {
            $("#loading-overlay").show();

        }

        function hideLoading() {
            $("#loading-overlay").hide();
        }
        // Trigger on page load (useful for edit form)
        $(document).ready(function() {
            $('#jenisKerjaSama').trigger('change');
        });
        window.onload = () => {
            kerjasama();
            surat();
            hideLoading();
            ijazah();
        }

        function tambah_data() {
            $("#tambahDataModal").modal("show");
            $(".form-control").val("");
            $(".disposisi").addClass("d-none");
            $("#status").val("");
            $("#alasan").val("");
            $("#alasanGroup").addClass("d-none");
        }

        function disposisi() {
            const kategori = $("#kategoriSurat").val();
            if (kategori === "Masuk") {
                $(".disposisi").removeClass("d-none");
            } else {
                $(".disposisi").addClass("d-none");
            }
        }

        function kosong_surat() {
            $("#nomorSurat").val("");
            $("#kategoriSurat").val("");
            $("#jenisSurat").val("");
            $("#perihal").val("");
            $("#tanggalSurat").val("");
            $("#filename").val("");
            $("#disposisi").val("");
            $("#unit").val("");
            $("#tanggal_tindak").val("");
            $("#status").val("");
            $("#alasan").val("");
            $("#alasanGroup").addClass("d-none");
        }

        function toggleAlasan() {
            const status = document.getElementById('status').value;
            const alasanGroup = document.getElementById('alasanGroup');
            if (status === 'Tidak Terlaksana') {
                alasanGroup.classList.remove('d-none');
            } else {
                alasanGroup.classList.add('d-none');
                document.getElementById('alasan').value = '';
            }
        }

        function simpan_data() {
            let nomor = $("#nomorSurat").val();
            let kategori = $("#kategoriSurat").val();
            let jenis = $("#jenisSurat").val();
            let perihal = $("#perihal").val();
            let tanggal = $("#tanggalSurat").val();
            let file = $("#filename")[0].files[0];
            let disposisi = $("#disposisi").val();
            let unit = $("#unit").val();
            let tanggal_tindak = $("#tanggal_tindak").val();
            let status = $("#status").val();
            let alasan = $("#alasan").val();

            // Validasi
            if (!nomor || !kategori || !jenis || !perihal || !tanggal || !file) {
                Swal.fire('Gagal', 'Kolom utama wajib diisi!', 'error');
                return;
            }

            if (kategori === "Masuk") {
                if (!disposisi || !unit || !tanggal_tindak || !status) {
                    Swal.fire('Gagal', 'Data disposisi wajib diisi!', 'error');
                    return;
                }

                if (status === "Tidak Terlaksana" && !alasan) {
                    Swal.fire('Gagal', 'Mohon isi alasan tidak terlaksana!', 'error');
                    return;
                }
            }

            const formData = new FormData();
            formData.append('nomor', nomor);
            formData.append('kategori', kategori);
            formData.append('jenis', jenis);
            formData.append('perihal', perihal);
            formData.append('tanggal', tanggal);
            formData.append('file', file);
            formData.append('disposisi', disposisi);
            formData.append('unit', unit);
            formData.append('tanggal_tindak', tanggal_tindak);
            formData.append('status', status);
            formData.append('alasan', alasan);

            showLoading();

            $.ajax({
                url: 'proses/tambah_surat.php',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    hideLoading();
                    if (response.trim() === 'berhasil') {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: 'Data surat berhasil ditambahkan.',
                            icon: 'success'
                        }).then(() => {
                            $("#tambahDataModal").modal("hide");
                            kosong_surat();
                            surat(); // Fungsi reload data
                        });
                    } else {
                        Swal.fire('Gagal', response, 'error');
                    }
                },
                error: function() {
                    hideLoading();
                    Swal.fire('Error', 'Gagal mengirim data ke server', 'error');
                }
            });
        }



        function hapus_data(id) {
            var id = id;
            Swal.fire({
                title: 'Yakin ingin menghapus data ini?',
                text: 'Data yang dihapus tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    showLoading();
                    $.post('proses/hapus_surat.php', {
                        id: id
                    }, function(response) {
                        if (response.trim() === 'berhasil') {
                            hideLoading()

                            Swal.fire('Terhapus!', 'Data berhasil dihapus.', 'success').then(() =>
                                surat());
                        } else {
                            Swal.fire('Gagal', response, 'error');
                            hideLoading()
                        }

                    });
                }
            });
        };

        function surat() {
            var data = {
                cari: $("#cari_surat").val(),
                kategori: $("#kategori").val()
            }
            $("#content").load("load/load/surat.php", data)
        }

        function kerjasama() {
            var cari = {
                cari: $("#cari").val() || '',
                tanggal: $("#ctanggal").val() || '',
                region: $("#cregion").val() || '',
                fakultas: $("#cfakultas").val() || '',
                ket: $("#ket").val() || '',
                jenis: $("#cjenis").val() || '',
                tahun: $("#tahun").val() || '',
                status: $("#status").val() || ''
            };

            console.log(cari); // Debug
            $.post('load/load/kerjasama.php', cari, function(res) {
                $("#kontent").html(res);
            });
        }

        function hapus_filter() {
            $("#cari").val('');
            $("#ctanggal").val('');
            $("#cregion").val('');
            $("#cjenis").val('');
            $("#cfakultas").val('');
            kerjasama();
        }


        function hapus(id) {
            var id = id;
            Swal.fire({
                title: 'Yakin ingin menghapus data ini?',
                text: 'Data yang dihapus tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    showLoading()
                    $.post('proses/hapus_kerjasama.php', {
                        id: id
                    }, function(response) {
                        if (response.trim() === 'berhasil') {
                            hideLoading();
                            Swal.fire('Terhapus!', 'Data berhasil dihapus.', 'success').then(() =>
                                kerjasama());
                        } else {
                            hideLoading()
                            Swal.fire('Gagal', response, 'error');
                        }
                    });
                }
            });
        };



        $(document).on('click', '.btn-edit', function() {
            const id = $(this).data('id');
            showLoading();

            $.ajax({
                url: 'proses/get_kerjasama.php',
                method: 'POST',
                data: {
                    id: id
                },
                success: function(data) {
                    hideLoading();

                    if (data.error) {
                        Swal.fire('Gagal', data.error, 'error');
                        return;
                    }

                    // Isi field modal edit
                    $('#editId').val(data.id);
                    $('#editRegion').val(data.region);
                    $('#editBidang').val(data.bidang);
                    $('#editNoKerjaSama').val(data.no_kerjasama);
                    $('#editJenisKerjaSama').val(data.jenis).trigger('change');
                    $('#editSubstansi').val(data.subtansi);
                    $('#editDasar').val(data.dasar);
                    $('#editPihak2').val(data.pihak_2);
                    $('#editAlamat').val(data.alamat);
                    $('#editPenanda1').val(data.penanda_1);
                    $('#editJabatan1').val(data.jabatan_1);
                    $('#editPenanda2').val(data.penanda_2);
                    $('#editJabatan2').val(data.jabatan_2);
                    $('#editTanggalTtd').val(data.tanggal_ttd);
                    $('#editTanggalAkhir').val(data.tanggal_berakhir);

                    // Unit/prodi
                    if (data.jenis === 'MOA') {
                        $('#editFakultas').val(data.unit);
                    } else if (data.jenis === 'IA') {
                        const unitExists = $('#editProdi option[value="' + data.unit + '"]').length > 0;
                        if (!unitExists) {
                            $('#editProdi').val('Lainnya');
                            $('#editProdiLainnya').val(data.unit);
                            $('#editProdiLainnyaGroup').removeClass('d-none');
                        } else {
                            $('#editProdi').val(data.unit);
                            $('#editProdiLainnyaGroup').addClass('d-none');
                        }
                    }

                    handleJenisEdit(data.jenis);
                    $('#modalEdit').modal('show');
                },
                error: function() {
                    hideLoading();
                    Swal.fire('Gagal', 'Gagal mengambil data dari server.', 'error');
                }
            });
        });

        // Handle jenis kerja sama saat diedit
        function handleJenisEdit(jenis) {
            $('#efakultasGroup, #eprodiGroup, #editProdiLainnyaGroup, #edasarKerjasama').addClass('d-none');
            $('#editFakultas, #editProdi').prop('disabled', false);

            if (jenis === 'MOA') {
                $('#efakultasGroup').removeClass('d-none');
                $('#edasarKerjasama').removeClass('d-none');
                $('#editProdi').prop('disabled', true);
            } else if (jenis === 'IA') {
                $('#eprodiGroup').removeClass('d-none');
                $('#edasarKerjasama').removeClass('d-none');
                $('#editFakultas').prop('disabled', true);
            }
        }

        $('#editJenisKerjaSama').on('change', function() {
            handleJenisEdit($(this).val());
        });

        $('#editProdi').on('change', function() {
            if ($(this).val() === 'Lainnya') {
                $('#editProdiLainnyaGroup').removeClass('d-none');
            } else {
                $('#editProdiLainnyaGroup').addClass('d-none');
                $('#editProdiLainnya').val('');
            }
        });

        // Submit form edit
        $('#formEditKerjasama').on('submit', function(e) {
            e.preventDefault();

            const jenis = $('#editJenisKerjaSama').val();
            let unit = '';
            let prodi = $('#editProdi').val();

            if (prodi === 'Lainnya') {
                prodi = $('#editProdiLainnya').val();
            }

            if (jenis === 'MOA') {
                unit = $('#editFakultas').val();
            } else if (jenis === 'IA') {
                unit = prodi;
            } else {
                unit = '-';
            }

            const dataEdit = {
                id: $('#editId').val(),
                region: $('#editRegion').val(),
                bidang: $('#editBidang').val(),
                no_kerjasama: $('#editNoKerjaSama').val(),
                jenis: jenis,
                subtansi: $('#editSubstansi').val(),
                tanggal_ttd: $('#editTanggalTtd').val(),
                tanggal_berakhir: $('#editTanggalAkhir').val(),
                unit: unit,

                dasar: $('#editDasar').val(),
                pihak_2: $('#editPihak2').val(),
                alamat: $('#editAlamat').val(),
                penanda_1: $('#editPenanda1').val(),
                jabatan_1: $('#editJabatan1').val(),
                penanda_2: $('#editPenanda2').val(),
                jabatan_2: $('#editJabatan2').val()
            };

            // Validasi

            if (!region || !bidang || !pihak_2 || !noKerjaSama || !substansi || !tanggal_ttd || !tanggalAkhir || !
                alamat || !penanda_1 || !jabatan_1 || !penanda_2 || !jabatan_2) {
                Swal.fire('Gagal!', 'Pastikan semua data sudah diisi!', 'error');
                return;
            }


            showLoading();

            $.ajax({
                url: 'proses/edit_kerjasama.php',
                method: 'POST',
                data: dataEdit,
                success: function(response) {
                    hideLoading();
                    try {
                        const res = typeof response === 'string' ? JSON.parse(response) : response;
                        if (res.success) {
                            Swal.fire('Berhasil!', 'Data kerja sama berhasil diedit.', 'success')
                                .then(() => {
                                    $('#modalEdit').modal('hide');
                                    kerjasama();
                                });
                        } else {
                            Swal.fire('Gagal', res.error || 'Tidak diketahui', 'error');
                        }
                    } catch (err) {
                        console.error('Respon tidak valid:', response);
                        Swal.fire('Error', 'Respon server tidak valid.', 'error');
                    }
                },
                error: function() {
                    hideLoading();
                    Swal.fire('Gagal', 'Terjadi kesalahan saat menyimpan.', 'error');
                }
            });
        });








        function tambah_kerjasama() {
            kosong(); // Reset form
            $('#kerjasama').modal('show');
        }

        // Saat jenis kerja sama diganti
        $('#jenisKerjaSama').on('change', function() {
            handleJenis($(this).val());
        });

        // Saat prodi dipilih
        $('#prodi').on('change', function() {
            if ($(this).val() === 'Lainnya') {
                $('#prodiLainnyaGroup').removeClass('d-none');
            } else {
                $('#prodiLainnyaGroup').addClass('d-none');
                $('#prodiLainnya').val('');
            }
        });

        // Fungsi handle jenis kerja sama
        function handleJenis(jenis) {
            $('#fakultas, #prodi').val('');
            $('#fakultasGroup, #prodiGroup, #dasar_kerjasama').addClass('d-none');
            $('#fakultas, #prodi, #dasar').prop('disabled', false);

            if (jenis === 'MOA') {
                $('#fakultasGroup').removeClass('d-none');
                $('#dasar_kerjasama').removeClass('d-none');
                $('#prodi').prop('disabled', true);
            } else if (jenis === 'IA') {
                $('#prodiGroup').removeClass('d-none');
                $('#dasar_kerjasama').removeClass('d-none');
                $('#fakultas').prop('disabled', true);
            }
        }

        // Kosongkan form
        function kosong() {
            $('#formTambahKerjasama')[0].reset();
            $('#fakultasGroup, #prodiGroup, #prodiLainnyaGroup, #dasar_kerjasama').addClass('d-none');
        }

        // Submit form
        $('#formTambahKerjasama').on('submit', function(e) {
            e.preventDefault();

            let region = $('#region').val();
            let bidang = $('#bidang').val();
            let noKerjaSama = $('#noKerjaSama').val();
            let substansi = $('#substansi').val();
            let tanggal_ttd = $('#tanggal_ttd').val();
            let tanggalAkhir = $('#tanggalAkhir').val();
            let pihak_2 = $('#pihak_2').val();
            let dasar = $('#dasar').val();
            let jenis = $('#jenisKerjaSama').val();
            let file = $('#customFileInput').val();

            let alamat = $('#alamat').val();
            let penanda_1 = $('#penanda_1').val();
            let jabatan_1 = $('#jabatan_1').val();
            let penanda_2 = $('#penanda_2').val();
            let jabatan_2 = $('#jabatan_2').val();

            const ttd = new Date(tanggal_ttd);
            const akhir = new Date(tanggalAkhir);

            if (!jenis) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Jenis Kerja Sama harus dipilih!'
                });
                return;
            }

            if (akhir < ttd) {
                Swal.fire({
                    icon: 'error',
                    title: 'Tanggal tidak valid',
                    text: 'Tanggal akhir tidak boleh sebelum tanggal tanda tangan!'
                });
                return;
            }

            if (!region || !bidang || !pihak_2 || !noKerjaSama || !substansi || !tanggal_ttd || !tanggalAkhir || !
                file || !alamat || !penanda_1 || !jabatan_1 || !penanda_2 || !jabatan_2) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Pastikan semua data telah diisi!'
                });
                return;
            }

            let unit = '';
            let prodi = $('#prodi').val();

            if (prodi === 'Lainnya') {
                prodi = $('#prodiLainnya').val();
            }

            if (jenis === 'MOA') {
                unit = $('#fakultas').val();
            } else if (jenis === 'IA') {
                unit = prodi;
            } else {
                unit = '-';
            }

            const formData = new FormData(this);
            formData.append('jenis', jenis);
            formData.append('unit', unit);
            formData.append('prodi', prodi);
            formData.append('dasar', dasar);
            formData.append('pihak_2', pihak_2);
            formData.append('alamat', alamat);
            formData.append('penanda_1', penanda_1);
            formData.append('jabatan_1', jabatan_1);
            formData.append('penanda_2', penanda_2);
            formData.append('jabatan_2', jabatan_2);

            showLoading();

            $.ajax({
                url: 'proses/tambah_kerjasama.php',
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(res) {
                    hideLoading();

                    if (res.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Data kerja sama berhasil ditambahkan!'
                        }).then(() => {
                            $('#kerjasama').modal('hide');
                            kosong();
                            kerjasama(); // reload data
                        });
                    } else {
                        Swal.fire('Gagal', res.error || 'Terjadi kesalahan saat menyimpan data',
                            'error');
                    }
                },
                error: function(xhr, status, error) {
                    hideLoading();
                    Swal.fire('Gagal', 'Terjadi kesalahan AJAX: ' + error, 'error');
                }
            });
        });
    </script>
    <!-- Chart.js -->
    <script>
        const pieCtx = document.getElementById('pieChart').getContext('2d');
        new Chart(pieCtx, {
            type: 'pie',
            data: {
                labels: ['MoU', 'MoA', 'IA', 'Lainnya'],
                datasets: [{
                    data: [85, 15, 0, 0],
                    backgroundColor: ['#f57c00', '#ffeb3b', '#00bcd4', '#f44336'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            boxWidth: 10,
                            padding: 2
                        }
                    }
                }
            }
        });

        const barCtx = document.getElementById('barChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov',
                    'Des'
                ],
                datasets: [{
                        label: 'Kategori A',
                        data: [30, 20, 10, 0, 0, 10, 0, 0, 0, 0, 0, 0],
                        backgroundColor: '#ffeb3b'
                    },
                    {
                        label: 'Kategori B',
                        data: [40, 30, 20, 0, 0, 30, 0, 0, 0, 0, 0, 0],
                        backgroundColor: '#ff9800'
                    },
                    {
                        label: 'Kategori C',
                        data: [20, 30, 10, 0, 0, 50, 0, 0, 0, 0, 0, 0],
                        backgroundColor: '#2196f3'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        stacked: false,
                    },
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>

</html>