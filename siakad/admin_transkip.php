<?php
include('../koneksi.php');
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit();
}
// Cek apakah yang login adalah Akademik atau Dekan
if (
    !(
        (isset($_SESSION['id']) && $_SESSION['id'] === 'Akademik') ||
        (isset($_SESSION['tipe']) && $_SESSION['tipe'] === 'Dekan')
    )
) {
    // Kalau bukan Akademik dan bukan Dekan → tendang
    header("Location: logout.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Transkrip</title>
    <link rel="shortcut icon" href="../assets/logo/umb_logo.png" type="image/x-icon">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/font/css/all.min.css">
    <style>
        .modal-bg {
            background-color: rgba(0, 0, 0, 0.5);
        }

        @media print {

            button,
            select,
            input,
            .text-sm a,
            .status-print,
            .text-sm button {
                display: none !important;
            }

            aside,
            #logoutModal,
            #modalKonfirmasi {
                display: none !important;
            }

            body {
                margin: 0;
                padding: 0;
                background: white;
            }
        }

        .modal-bg {
            background-color: rgba(0, 0, 0, 0.5);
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
    </style>
    <!-- PHP untuk animasi delay -->
    <?php for ($i = 1; $i <= 18; $i++): ?>
        <style>
            #jumping-text .jump:nth-child(<?= $i ?>) {
                animation-delay: <?= ($i - 1) * 0.08 ?>s;
            }
        </style>
    <?php endfor; ?>
    </style>
    <script>
        function openLogoutModal() {
            document.getElementById("logoutModal").classList.remove("hidden");
        }

        function closeLogoutModal() {
            document.getElementById("logoutModal").classList.add("hidden");
        }

        function confirmLogout() {
            window.location.href = "logout.php";
        }
    </script>

</head>

<body class="bg-gray-100 min-h-screen">
    <div id="loading-overlay"
        style="display:none; position:fixed;z-index:9999;top:0;left:0;width:100vw;height:100vh;background:rgba(0, 113, 166, 0.85);display:flex;flex-direction:column;align-items:center;justify-content:center;">
        <img src="../assets/logo/umb_logo.png" alt="" width="110" class="mb-3">
        <div id="jumping-text"
            style="font-size:38px;font-weight:bold;color:white;letter-spacing:2px;display:flex;gap:2px;">
            <span class="jump">T</span><span class="jump">u</span><span class="jump">n</span><span class="jump">g</span>
            <span class="jump">g</span><span class="jump">u</span><span style="width:10px;"></span>
            <span class="jump">S</span><span class="jump">e</span><span class="jump">b</span><span class="jump">e</span>
            <span class="jump">n</span><span class="jump">t</span><span class="jump">a</span><span class="jump">r</span>
            <span class="jump">.</span><span class="jump">.</span>
        </div>
    </div>
    <div class="flex">
        <!-- SIDEBAR -->
        <aside class="w-[200px] bg-white shadow-lg h-screen p-4 flex flex-col justify-between fixed top-0 left-0 z-20">

            <div>
                <div class="" style="display: flex; justify-content:center;">

                    <img src="../assets//logo/umb_logo.png" alt="" class="w-20 h-20 mb-4">
                </div>
                <h2 class="text-xl font-bold mb-6 text-blue-700">SIAKAD</h2>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li><a href="index.php"
                            class="flex items-center px-3 py-2 rounded-lg hover:bg-blue-50 hover:text-blue-600">📊 <span
                                class="ml-2">Dashboard</span></a></li>
                    <li><a href="#"
                            class="flex items-center px-3 py-2 rounded-lg bg-blue-50 text-blue-600 font-semibold">📝
                            <span class="ml-2">Ijazah & Transkrip</span></a></li>

                    <button onclick="openLogoutModal()"
                        class="w-full text-left flex items-center px-3 py-2 rounded-lg text-red-600 hover:bg-red-50">
                        🚪 <span class="ml-2">Logout</span>
                </ul>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 p-6">
            <main class="flex-1 p-6 ml-[180px]">

                <h1 class="text-2xl font-bold mb-6">Ijazah dan Transkip</h1>

                <!-- TOMBOL UTAMA -->
                <div class="flex flex-wrap gap-2 mb-4 items-center">
                    <a href="format.xlsx" download
                        class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded">
                        <i class="fa-solid fa-download"></i> Download Format
                    </a>

                    <form action="proses/import_ijazah.php" method="post" enctype="multipart/form-data"
                        class="flex items-center gap-2">
                        <input type="file" id="tmp_name" name="file" accept=".xlsx"
                            class="text-sm px-4 py-[0.45rem] form-control border rounded" />

                        <button name="import" type="submit"
                            class="flex items-center btn col bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded">
                            <i class="fa-solid fa-upload"></i>
                        </button>
                    </form>

                    <?php
                    // Tombol Cetak Ijazah
                    $cek_belum_cetak = $conn->query("SELECT COUNT(*) as total FROM mahasiswa WHERE status IS NULL");
                    $total_belum = $cek_belum_cetak->fetch_assoc()['total'];
                    // echo $total_belum;
                    if ($_SESSION['id'] == "Akademik") {

                        if ($total_belum > 0) {
                            echo '<a href="print_semua.php" target="_blank"
            class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm px-4 py-2 rounded">
            <i class="fa-solid fa-print"></i> Ijazah (' . $total_belum . ')
        </a>';
                        }

                        // Tombol Cetak Transkip
                        $cek_belum_cetak = $conn->query("
    SELECT COUNT(DISTINCT m.nim) AS total
    FROM mahasiswa m
    INNER JOIN transkip t ON t.nim = m.nim
    WHERE m.status_transkip IS NULL
");

                        $total_belum = $cek_belum_cetak->fetch_assoc()['total'];

                        //                     if ($total_belum > 0) {
                        //                         echo '<a href="print_semua_transkip.php" target="_blank"
                        // class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded">
                        // <i class="fa-solid fa-print"></i> Transkip (' . $total_belum . ')
                        // </a>';
                        //                     }
                    }
                    ?>
                </div>


                <!-- FILTER & SEARCH -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <input id="cari1" onkeyup="ijazah()" type="text" placeholder="Cari nama atau NIM..."
                        class="border p-2 rounded text-sm" />
                    <?php
                    if ($_SESSION['id'] == "Akademik") {
                        echo '
                             <select id="cari2" onchange="ijazah()" class="border p-2 rounded text-sm">
                        <option value="">Semua Fakultas</option>
                        ';
                        $cari = $conn->query("SELECT * FROM fakultas");
                        while ($data = $cari->fetch_array()) {
                            echo '<option value="' . $data['nama'] . '">' . $data['nama'] . '</option>';
                        }
                        echo '
                    </select>
                    ';
                    }
                    if ($_SESSION['id'] == "Akademik") {
                        echo '
                         <select id="cari3" onchange="ijazah()" class="border p-2 rounded text-sm">
                        <option value="">Semua Prodi</option>
                        ';
                        $cari = $conn->query("SELECT * FROM prodi");
                        while ($data = $cari->fetch_array()) {
                            echo '<option value="' . $data['nama'] . '">' . $data['nama'] . '</option>';
                        }
                        echo '
                    </select>
                        ';
                    } else {
                        $fakultas = $_SESSION['id'];
                        echo '
                         <select id="cari3" onchange="ijazah()" class="border p-2 rounded text-sm">
                        <option value="">Semua Prodi</option>
                        ';
                        $cari = $conn->query("SELECT * FROM prodi WHERE fakultas = '$fakultas'");
                        while ($data = $cari->fetch_array()) {
                            echo '<option value="' . $data['nama'] . '">' . $data['nama'] . '</option>';
                        }
                        echo '
                    </select>';
                    }
                    ?>

                </div>


                <!-- TABEL -->
                <div class="overflow-x-auto bg-white rounded-xl shadow">
                    <div id="isi"></div>
                </div>
            </main>
    </div>

    <!-- MODAL KONFIRMASI -->
    <div id="modalKonfirmasi" class="hidden fixed inset-0 z-50 flex items-center justify-center modal-bg">
        <div class="bg-white w-full max-w-md p-6 rounded-xl shadow-xl text-center space-y-4">
            <h2 class="text-xl font-bold text-gray-800">Konfirmasi Hapus</h2>
            <p class="text-sm text-gray-600">Apakah kamu yakin ingin menghapus data ini? Tindakan ini tidak bisa
                dibatalkan.</p>
            <div class="flex justify-center gap-4 mt-4">
                <button onclick="tutupModal()"
                    class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300 text-sm">Batal</button>
                <button onclick="hapusBaris()"
                    class="px-4 py-2 rounded bg-red-600 hover:bg-red-700 text-white text-sm">Ya, Hapus</button>
            </div>
        </div>
    </div>
    <!-- MODAL LOGOUT -->
    <div id="logoutModal" class="fixed inset-0 bg-black/40 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-sm p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-2">Konfirmasi Logout</h2>
            <p class="text-sm text-gray-600 mb-6">Apakah kamu yakin ingin keluar dari akun ini?</p>
            <div class="flex justify-end space-x-3">
                <button onclick="closeLogoutModal()"
                    class="px-4 py-2 text-sm rounded bg-gray-100 hover:bg-gray-200">Batal</button>
                <button onclick="confirmLogout()"
                    class="px-4 py-2 text-sm rounded bg-red-600 text-white hover:bg-red-700">Ya, Logout</button>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
        integrity="sha384-7qAoOXltbVP82dhxHAUje59V5r2YsVfBafyUDxEdApLPmcdhBPg1DKg1ERo0BZlK" crossorigin="anonymous">
    </script>
    <script src="../assets/font/js/all.min.js"></script>
    <script src="../assets/js/jquery.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.onload = () => {

            ijazah();
        }

        function loading() {
            $("#loading-overlay").show();

        }

        function hide_loading() {
            $("#loading-overlay").hide();

        }

        function ijazah() {
            var data = {
                cari: $("#cari1").val(),
                fakultas: $("#cari2").val(),
                prodi: $("#cari3").val()
            }

            $("#isi").load("isi.php", data, function() {
                hide_loading();
            });
        }

        function hapus_ijazah(id) {
            var data = {
                id: id
            };
            Swal.fire({
                title: "Apakah Anda yakin?",
                text: "Data ini akan dihapus secara permanen!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Ya, hapus!",
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: "proses/hapus_ijazah.php",
                        data: data,
                        success: function(response) {
                            if (response === 'success') {
                                Swal.fire("Berhasil!", "Data berhasil dihapus.", "success").then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire("Gagal!", "Terjadi kesalahan saat menghapus data.", "error");
                            }
                        }
                    });
                }
            });
        }
    </script>
</body>

</html>