<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
if ($_SESSION['tipe'] !== 'Admin') {
    header("Location: ../login.php");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>UMB Admin</title>
    <link rel="shortcut icon" href="../assets/logo/umb_logo.png" type="image/x-icon">
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/font/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- jQuery (wajib) + Select2 JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <style>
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
            flex: 1;
            display: flex;
            flex-direction: row;
        }

        #main_content {
            flex: 1;
            padding-bottom: 30px;
            margin-left: 250px;
            transition: margin-left 0.3s ease;
        }

        body.sidebar-collapsed #main_content {
            margin-left: 60px;
        }

        .sidebar {
            width: 250px;
            background-color: #00A635;
            color: white;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1040;
            transition: all 0.3s ease;
            overflow-y: auto;
        }

        .sidebar.collapsed {
            width: 60px;
        }

        .sidebar .nav-link {
            color: white;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            white-space: nowrap;
        }

        .sidebar .nav-link span {
            display: inline;
        }

        .sidebar.collapsed .nav-link span,
        .sidebar.collapsed h6,
        .sidebar.collapsed .logo-wrapper {
            display: none !important;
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
            position: relative;
            bottom: 12px;
            left: 12px;
            background-color: #ffc107;
            color: black;
            text-align: center;
            padding: 6px 0;
            border: none;
            border-radius: 5px;
            margin-top: 20px;
            width: calc(100% - 24px);
        }

        .sidebar h6 {
            text-align: center;
            font-size: 18px;
            margin-top: 5px;
        }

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

        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            #main_content {
                margin-left: 50px !important;
            }

            #sidebarToggle {
                display: flex;
            }

            footer {
                margin-left: 0 !important;
            }
        }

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
    <button id="sidebarToggle"><i class="fas fa-bars"></i></button>

    <div id="overlay"></div>

    <div id="loading-overlay"
        style="display:none; position:fixed;z-index:9999;top:0;left:0;width:100vw;height:100vh;background:rgba(0,166,53,0.85);display:flex;flex-direction:column;align-items:center;justify-content:center;">
        <img src="../assets/logo/umb_logo.png" alt="" width="110" class="mb-3">
        <div id="jumping-text"
            style="font-size:38px;font-weight:bold;color:white;letter-spacing:2px;display:flex;gap:2px;">
            <span class="jump">T</span><span class="jump">u</span><span class="jump">n</span><span
                class="jump">g</span><span class="jump">g</span><span class="jump">u</span>
            <span style="width:10px;"></span>
            <span class="jump">S</span><span class="jump">e</span><span class="jump">b</span><span
                class="jump">e</span><span class="jump">n</span><span class="jump">t</span><span
                class="jump">a</span><span class="jump">r</span><span class="jump">.</span><span class="jump">.</span>
        </div>
    </div>

    <div id="page-wrapper">
        <div class="sidebar" id="sidebar">
            <div class="sidebar-wrapper">
                <div class="logo-wrapper mb-4">
                    <img src="../assets/logo/umb_logo.png" alt="Logo Universitas" class="img-fluid" />
                </div>
                <h6>UNIVERSITAS MAYASARI BAKTI</h6>
                <ul class="nav flex-column mt-3" id="sidebar-menu">
                    <a href="index.php?page=dashboard"
                        class="nav-link text-white <?php if (isset($_GET['page']) && $_GET['page'] == 'dashboard') echo 'active'; ?>">
                        <i class="fa-solid fa-gauge me-3"></i><span>Dashboard</span>
                    </a>
                    <a href="index.php?page=user"
                        class="nav-link text-white <?php if (isset($_GET['page']) && $_GET['page'] == 'user') echo 'active'; ?>">
                        <i class="fa-solid fa-users me-3"></i><span>Users</span>
                    </a>
                    <a href="index.php?page=divisi"
                        class="nav-link text-white <?php if (isset($_GET['page']) && $_GET['page'] == 'divisi') echo 'active'; ?>">
                        <i class="fa-solid fa-address-book me-3"></i><span>Divisi</span>
                    </a>
                    <a href="index.php?page=dosen"
                        class="nav-link text-white <?php if (isset($_GET['page']) && $_GET['page'] == 'dosen') echo 'active'; ?>">
                        <i class="fa-solid fa-person-chalkboard me-3"></i><span>Daftar Dosen</span>
                    </a>
                    <a href="index.php?page=fakultas"
                        class="nav-link text-white <?php if (isset($_GET['page']) && $_GET['page'] == 'fakultas') echo 'active'; ?>">
                        <i class="fa-solid fa-building-user me-3"></i><span>Daftar Fakultas</span>
                    </a>
                    <a href="index.php?page=prodi"
                        class="nav-link text-white <?php if (isset($_GET['page']) && $_GET['page'] == 'prodi') echo 'active'; ?>">
                        <i class="fa-solid fa-book-open me-3"></i><span>Daftar Prodi</span>
                    </a>
                    <a href="index.php?page=pengaturan"
                        class="nav-link text-white <?php if (isset($_GET['page']) && $_GET['page'] == 'pengaturan') echo 'active'; ?>">
                        <i class="fas fa-cogs me-3"></i><span>Pengaturan</span>
                    </a>
                </ul>
                <a href="../logout.php" class="btn btn-keluar">
                    <i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Keluar
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div id="main_content" class="container mt-2" style="margin-left:250px;">
            <?php include("load/" . $_GET['page'] . ".php"); ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center mt-5" style="margin-left: 250px;">
        <small>&copy; <?= date('Y') ?> UNIVERSITAS MAYASARI BAKTI. All rights reserved.</small><br>
        <small class="text-muted">Dibuat oleh siswa PKL dari SMKN 2 Tasikmalaya</small>
    </footer>
    <div id="aksi" class="d-none"></div>

    <!-- Scripts -->
    <script src="../assets/js/bootstrap.min.js"></script>
    <script src="../assets/js/jquery.js"></script>
    <script src="../assets/font/js/all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const overlay = document.getElementById('overlay');

        sidebarToggle.addEventListener('click', () => {
            if (window.innerWidth <= 1024) {
                sidebar.classList.toggle('show');
                overlay.style.display = sidebar.classList.contains('show') ? 'block' : 'none';
            } else {
                sidebar.classList.toggle('collapsed');
                document.body.classList.toggle('sidebar-collapsed');
            }
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.remove('show');
            overlay.style.display = 'none';
        });



        window.onload = () => {
            fakultas();
            user();
            prodi();
            dosen();
            ijazah();
            hideLoading();
            divisi();
            $('#jabatan').select2({
                placeholder: "Pilih Jabatan",
                allowClear: true
            });
        }

        function showLoading() {
            $("#loading-overlay").show();

        }

        function divisi() {
            $("#konten_divisi").load("load/lod/divisi.php")
        }

        function tambah_divisi() {
            $("#tambah_divisi").modal("show")
        }

        function hideLoading() {
            $("#loading-overlay").hide();
        }

        function edit_divisi(id, nama) {
            $("#nama_divisi").val(nama);
            $("#divisi_id").val(id);
            $("#tambah_divisi").modal("show");
            $("#save").addClass("d-none");
            $("#edit").removeClass("d-none");
        }

        function update_divisi() {
            var data = {
                id: $("#divisi_id").val(),
                nama: $("#nama_divisi").val()
            }
            showLoading()
            $("#aksi").load("proses/edit_divisi.php", data, function(hasil) {
                // alert(hasil);
                hideLoading();
                $("#tambah_divisi").modal("hide");
                divisi();
                Swal.fire({
                    title: "Sukses!",
                    text: "Data berhasil disimpan",
                    icon: "success"
                })

            })
        }

        function hapus_divisi(id) {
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
                    $.post("proses/hapus_divisi.php", {
                        id: id
                    }, function(res) {
                        if (res === "success") {
                            hideLoading()
                            swalWithBootstrapButtons.fire(
                                "Terhapus!",
                                "Akun telah terhapus!",
                                "success"
                            ).then(() => {
                                divisi(); // Refresh tabel
                            });
                        } else {
                            divisi(); // 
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

        function simpan_divisi() {
            let coba = $("#nama_divisi").val().trim()
            if (!coba) {
                Swal.fire({
                    title: "Gagal!",
                    text: "Pastikan semua data terisi",
                    icon: "error"
                })
            } else {
                var data = {
                    nama: $("#nama_divisi").val()
                }
                showLoading()
                $("#aksi").load("proses/tambah_divisi.php", data, function(hasil) {
                    // alert(hasil)
                    if (hasil == "sukses") {
                        hideLoading();
                        $("#tambah_divisi").modal("hide");
                        $("#nama_divisi").val("");
                        divisi();
                        Swal.fire({
                            title: "Sukses!",
                            text: "Data berhasil disimpan",
                            icon: "success"
                        })
                    }
                })
            }

        }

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
                tahun: $("#tanggal1").val()
            }
            $("#konten_ijazah").load("load/lod/ijazah.php", data)
        }

        function dosen() {
            var cair = {
                cari: $("#cari").val()
            }
            $("#konten_dosen").load("load/lod/dosen.php", cair)
        }

        function update_dosen() {
            var data = {
                nama: $("#nama").val(),
                nipt: $("#nipt").val(),
                id: $("#dosen_id").val()
            }
            let nama = $("#nama").val();
            let nipt = $("#nipt").val();


            if (!nama || !nipt) {
                Swal.fire({
                    title: "Gagal!",
                    text: "Pastikan semua data terisi",
                    icon: "error"
                })
            } else {
                showLoading()
                $("#aksi").load("proses/edit_dosen.php", data, function(hasil) {
                    // alert(hasil);
                    if (hasil == "success") {
                        hideLoading()
                        Swal.fire({
                            title: "Sukses!",
                            text: "Data berhasil disimpan",
                            icon: "success"
                        });
                        dosen();
                        kosong1();
                        $("#tambah_dosen").modal("hide");
                    } else {
                        hideLoading()
                        Swal.fire({
                            title: "Gagal!",
                            text: "Data gagal disimpan",
                            icon: "error"
                        });
                    }
                })
            }
        }

        function edit_dosen(id, nama, nipt) {
            $("#tambah_dosen").modal("show");
            $("#save").addClass("d-none");
            $("#edit").removeClass("d-none");

            // Isi form dengan data lama
            $("#nama").val(nama);
            $("#nipt").val(nipt);
            // Simpan ID user yang diedit ke hidden input (kalau perlu)
            $("#dosen_id").val(id); // pastikan kamu punya input hidden dengan id="user_id"

        }

        function tambah_dosen() {
            $("#tambah_dosen").modal("show");
            $("#edit").addClass("d-none");
            $("#save").removeClass("d-none");
        }

        function simpan_dosen() {
            let nama = $("#nama").val();
            let nipt = $("#nipt").val();


            if (!nama || !nipt) {
                Swal.fire({
                    title: "Gagal!",
                    text: "Pastikan semua data terisi",
                    icon: "error"
                }).then(() => {
                    if (!nama) $("#nama").addClass("border border-danger");
                    if (!nipt) $("#nipt").addClass("border border-danger");

                });
            } else {
                let data = {
                    nama: nama,
                    nipt: nipt
                };
                showLoading()
                $("#aksi").load("proses/tambah_dosen.php", data, function(hasil) {
                    // alert(hasil);
                    if (hasil == "berhasil") {
                        hideLoading()
                        Swal.fire({
                            title: "Sukses!",
                            text: "Data berhasil disimpan",
                            icon: "success"
                        }).then(() => kosong1(), dosen(), $("#tambah_dosen").modal("hide"));
                    };
                })
            }
        }

        function hapus_dosen(id) {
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
                    showLoading()
                    $.post("proses/hapus_dosen.php", {
                        id: id
                    }, function(res) {
                        if (res === "success") {
                            hideLoading()
                            swalWithBootstrapButtons.fire(
                                "Terhapus!",
                                "Akun telah terhapus!",
                                "success"
                            ).then(() => {
                                dosen(); // Refresh tabel
                            });
                        } else {
                            hideLoading()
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

        function update_prodi() {
            var data = {
                nama: $("#nama").val(),
                fakultas: $("#fakultas").val(),
                akreditasi: $("#akreditasi").val(),
                nomor: $("#nomor").val(),
                jenis: $("#jenis").val(),
                gelar: $("#gelar").val(),
                keterangan: $("#keterangan").val(),
                id: $("#prodi_id").val()
            }
            let nama = $("#nama").val();
            let fakultas = $("#fakultas").val();
            let akreditasi = $("#akreditasi").val();
            let nomor = $("#nomor").val();
            let jenis = $("#jenis").val();
            let gelar = $("#gelar").val();
            let keterangan = $("#keterangan").val();


            if (!nama || !fakultas || !akreditasi || !nomor || !jenis || !gelar || !keterangan) {
                Swal.fire({
                    title: "Gagal!",
                    text: "Pastikan semua data terisi",
                    icon: "error"
                })
            } else {
                showLoading()
                $("#aksi").load("proses/edit_prodi.php", data, function(hasil) {
                    // alert(hasil);
                    if (hasil == "success") {
                        hideLoading()
                        Swal.fire({
                            title: "Sukses!",
                            text: "Data berhasil disimpan",
                            icon: "success"
                        });
                        prodi();
                        kosong1();
                        $("#tambah_prodi").modal("hide");
                    } else {
                        hideLoading()
                        Swal.fire({
                            title: "Gagal!",
                            text: "Data gagal disimpan",
                            icon: "error"
                        });
                    }
                })
            }
        }

        function edit_prodi(id, nama, fakultas, akreditasi, nomor, jenis, gelar, keterangan) {
            $("#tambah_prodi").modal("show");
            $("#save").addClass("d-none");
            $("#edit").removeClass("d-none");

            // Isi form dengan data lama
            $("#nama").val(nama);
            $("#fakultas").val(fakultas);
            $("#akreditasi").val(akreditasi);
            $("#nomor").val(nomor);
            $("#jenis").val(jenis);
            $("#gelar").val(gelar);
            $("#keterangan").val(keterangan);
            // Simpan ID user yang diedit ke hidden input (kalau perlu)
            $("#prodi_id").val(id); // pastikan kamu punya input hidden dengan id="user_id"

        }

        function hapus_prodi(id) {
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
                    showLoading()
                    $.post("proses/hapus_prodi.php", {
                        id: id
                    }, function(res) {
                        if (res === "success") {
                            hideLoading();
                            swalWithBootstrapButtons.fire(
                                "Terhapus!",
                                "Akun telah terhapus!",
                                "success"
                            ).then(() => {
                                prodi(); // Refresh tabel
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

        function tambah_prodi() {
            $("#tambah_prodi").modal("show");
            $("#edit").addClass("d-none");
            $("#save").removeClass("d-none");
        }

        function simpan_prodi() {
            // alert("coba")
            let nama = $("#nama").val();
            let fakultas = $("#fakultas").val();
            let jenis = $("#jenis").val();
            let akreditasi = $("#akreditasi").val();
            let nomor = $("#nomor").val();
            let gelar = $("#gelar").val();
            let keterangan = $("#keterangan").val();


            if (!nama || !fakultas || !jenis || !akreditasi || !nomor || !gelar || !keterangan) {
                Swal.fire({
                    title: "Gagal!",
                    text: "Pastikan semua data terisi",
                    icon: "error"
                }).then(() => {
                    if (!nama) $("#nama").addClass("border border-danger");
                    if (!fakultas) $("#fakultas").addClass("border border-danger");
                    if (!jenis) $("#jenis").addClass("border border-danger");
                    if (!akreditasi) $("#akreditasi").addClass("border border-danger");
                    if (!nomor) $("#nomor").addClass("border border-danger");
                    if (!gelar) $("#gelar").addClass("border border-danger");
                    if (!keterangan) $("#keterangan").addClass("border border-danger");

                });
            } else {
                let data = {
                    nama: nama,
                    fakultas: fakultas,
                    akreditasi: akreditasi,
                    jenis: jenis,
                    nomor: nomor,
                    gelar: gelar,
                    keterangan: keterangan
                };
                showLoading();
                $.post("proses/tambah_prodi.php", data, function(hasil) {
                    // alert(hasil);
                    if (hasil.trim() === "berhasil") {
                        hideLoading();
                        Swal.fire({
                            title: "Sukses!",
                            text: "Data berhasil disimpan",
                            icon: "success"
                        }).then(() => {
                            kosong1();
                            prodi();
                            $("#tambah_prodi").modal("hide");
                        });
                    } else {
                        hideLoading();
                        Swal.fire("Gagal", hasil, "error");
                    }
                });

            }
        }

        function update_fakultas() {
            var data = {
                nama: $("#nama").val(),
                kepala: $("#kepala").val(),
                id: $("#user_id").val()
            }
            let nama = $("#nama").val();

            let kepala = $("#kepala").val();


            if (!nama || !kepala) {
                Swal.fire({
                    title: "Gagal!",
                    text: "Pastikan semua data terisi",
                    icon: "error"
                })
            } else {
                showLoading()
                $("#aksi").load("proses/edit_fakultas.php", data, function(hasil) {
                    // alert(hasil);
                    if (hasil == "success") {
                        hideLoading()
                        Swal.fire({
                            title: "Sukses!",
                            text: "Data berhasil disimpan",
                            icon: "success"
                        });
                        fakultas()
                        $("#tambah_fakultas").modal("hide")
                    } else {
                        hideLoading()
                        Swal.fire({
                            title: "Gagal!",
                            text: "Data gagal disimpan",
                            icon: "error"
                        });
                    }
                })
            }
        }

        function edit_fakultas(id, nama, dekan) {
            $("#tambah_fakultas").modal("show");
            $("#save").addClass("d-none");
            $("#edit").removeClass("d-none");

            // Isi form dengan data lama
            $("#nama").val(nama);
            // ✅ ini yang benar
            $("#kepala").val(dekan);

            // Simpan ID user yang diedit ke hidden input (kalau perlu)
            $("#user_id").val(id); // pastikan kamu punya input hidden dengan id="user_id"

        }

        function hapus_fakultas(id) {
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
                    showLoading()
                    $.post("proses/hapus_fakultas.php", {
                        id: id
                    }, function(res) {
                        if (res === "success") {
                            hideLoading();
                            swalWithBootstrapButtons.fire(
                                "Terhapus!",
                                "Akun telah terhapus!",
                                "success"
                            ).then(() => {
                                fakultas(); // Refresh tabel
                            });
                        } else {
                            hideLoading()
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

        function tambah_fakultas() {
            $("#tambah_fakultas").modal("show");
            $("#edit").addClass("d-none");
            $("#save").removeClass("d-none");
        }

        function simpan_fakultas() {
            let nama = $("#nama").val();
            let kepala = $("#kepala").val();


            if (!nama || !kepala) {
                Swal.fire({
                    title: "Gagal!",
                    text: "Pastikan semua data terisi",
                    icon: "error"
                }).then(() => {
                    if (!nama) $("#nama").addClass("border border-danger");
                    if (!kepala) $("#kepala").addClass("border border-danger");
                    if (!akreditasi) $("#akreditasi").addClass("border border-danger");
                    if (!nomor) $("#nomor").addClass("border border-danger");
                });
            } else {
                let data = {
                    nama: nama,
                    kepala: kepala

                };
                showLoading();
                $("#aksi").load("proses/tambah_fakultas.php", data, function(hasil) {
                    // alert(hasil);
                    if (hasil == "berhasil") {
                        Swal.fire({
                            title: "Sukses!",
                            text: "Data berhasil disimpan",
                            icon: "success"
                        }).then(() => kosong(), fakultas(), $("#tambah_fakultas").modal("hide"));
                        hideLoading();
                    };
                })
            }
        }

        // Hapus border merah saat user mulai isi
        $("#nama, #kepala, #akreditasi, #nomor, #fakultas").on("input change", function() {
            $(this).removeClass("border border-danger");
        });


        function user() {
            var cari = {
                cari: $("#cari").val()
            }
            $("#kontent").load("load/lod/user.php", cari)
        }

        function fakultas() {
            var cair = {
                cari: $("#cari1").val()
            }
            $("#konten_fakultas").load("load/lod/fakultas.php", cair)
            // alert("halo")
        }

        function prodi() {
            var cair = {
                cari: $("#cari1").val()
            }
            $("#konten_prodi").load("load/lod/prodi.php", cair)
            // alert("halo")
        }

        function hapus(id) {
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
                    showLoading()
                    $.post("proses/hapus_user.php", {
                        id: id
                    }, function(res) {
                        if (res === "success") {
                            hideLoading()
                            swalWithBootstrapButtons.fire(
                                "Terhapus!",
                                "Akun telah terhapus!",
                                "success"
                            ).then(() => {
                                user(); // Refresh tabel
                            });
                        } else {
                            hideLoading()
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

        function edit(id, username, nama, jabatan, level) {
            $("#tambah_user").modal("show");
            $("#save").addClass("d-none");
            $("#edit").removeClass("d-none");

            // Isi form dengan data lama
            $("#nama").val(nama);
            $("#jabatan").val(jabatan);
            $("#level").val(level); // ✅ ini yang benar
            $("#username").val(username);
            $("#password").val("");

            // Simpan ID user yang diedit ke hidden input (kalau perlu)
            $("#user_id").val(id); // pastikan kamu punya input hidden dengan id="user_id"

        }

        function simpan_perubahan() {
            var data = {
                nama: $("#nama").val(),
                jabatan: $("#jabatan").val(),
                level: $("#level").val(),
                username: $("#username").val(),
                password: $("#password").val(),
                id: $("#user_id").val()
            }
            let nama = $("#nama").val();
            let jabatan = $("#jabatan").val();
            let level = $("#level").val();
            let username = $("#username").val();
            let password = $("#password").val();
            if (!nama || !jabatan || !level || !username) {
                Swal.fire({
                    title: "Gagal!",
                    text: "Pastikan semua data terisi",
                    icon: "error"
                }).then(() => data())
            } else {
                showLoading()
                $("#aksi").load("proses/edit_user.php", data, function(hasil) {
                    // alert(hasil);
                    if (hasil == "success") {
                        hideLoading()
                        Swal.fire({
                            title: "Sukses!",
                            text: "Data berhasil disimpan",
                            icon: "success"
                        });
                        user()
                        $("#tambah_user").modal("hide")
                    } else {
                        hideLoading();
                        Swal.fire({
                            title: "Gagal!",
                            text: "Data gagal disimpan",
                            icon: "error"
                        });
                    }
                })
            }
        }

        function tambah_user() {
            $("#tambah_user").modal("show");
            $("#edit").addClass("d-none");
            $("#save").removeClass("d-none");
            $("#nama").val("");
            $("#jabatan").val("");
            $("#level").val("");
            $("#username").val("");
            $("#password").val("");
        }



        function data() {
            $("#nama").val("");
            $("#jabatan").val("");
            $("#level").val("");
            $("#username").val("");
            $("#password").val("");
        }

        function kosong() {
            $("#nama").val("");
            $("#kepala").val("");
            $("#akreditasi").val("");
            $("#nomor").val("");

        }

        function kosong1() {
            $("#nama").val("");
            $("#fakultas").val("");
            $("#nipt").val("");
            $("#jenis").val("");
            $("#gelar").val("");
            $("#keterangan").val("");
            $("#akreditasi").val("");
            $("#nomor").val("");


        }

        function simpan() {
            var data = {
                nama: $("#nama").val(),
                jabatan: $("#jabatan").val(),
                level: $("#level").val(),
                username: $("#username").val(),
                password: $("#password").val()
            }
            let nama = $("#nama").val();
            let jabatan = $("#jabatan").val();
            let level = $("#level").val();
            let username = $("#username").val();
            let password = $("#password").val();
            if (!nama || !jabatan || !level || !username || !password) {
                Swal.fire({
                    title: "Gagal!",
                    text: "Pastikan semua data terisi",
                    icon: "error"
                }).then(() => data())
            } else {

                $("#aksi").load("proses/tambah_user.php", data, function(hasil) {
                    // alert(hasil);
                    showLoading()
                    if (hasil == "berhasil") {
                        hideLoading()
                        Swal.fire({
                            title: "Sukses!",
                            text: "Data berhasil disimpan",
                            icon: "success"
                        });
                        user()
                        $("#tambah_user").modal("hide")
                    } else {
                        hideLoading()
                        Swal.fire({
                            title: "Gagal!",
                            text: "Data gagal disimpan",
                            icon: "error"
                        });
                    }
                })
            }
        }

        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }

        function show(id) {
            const password = document.getElementById("password-" + id);
            const bintang = document.getElementById("bintang-" + id);
            const icon = document.getElementById("icon-" + id);

            if (icon.classList.contains("fa-eye-slash")) {
                password.classList.remove("d-none");
                bintang.classList.add("d-none");
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            } else {
                password.classList.add("d-none");
                bintang.classList.remove("d-none");
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            }
        }
    </script>
    <!-- Footer -->

</body>

</html>