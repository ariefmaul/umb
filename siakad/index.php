<?php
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
include '../koneksi.php';
// Query$belum_print_ijazah = mysqli_query($conn, 
$belum_print_ijazah = mysqli_query(
  $conn,
  "SELECT COUNT(*) AS status_ijazah FROM mahasiswa WHERE status IS NULL"
);

$sudah_print_ijazah = mysqli_query(
  $conn,
  "SELECT COUNT(*) AS status_ijazah_sudah FROM mahasiswa WHERE status = 1"
);

$total_ijazah_query = mysqli_query(
  $conn,
  "SELECT COUNT(*) AS total FROM mahasiswa"
);

$belum_print_transkrip = mysqli_query(
  $conn,
  "SELECT COUNT(*) AS status_transkrip FROM mahasiswa WHERE status_transkip IS NULL"
);

$sudah_print_transkrip = mysqli_query(
  $conn,
  "SELECT COUNT(*) AS status_transkrip_sudah FROM mahasiswa WHERE status_transkip = 1"
);


// Ambil data dari query
$ijazah = $belum_print_ijazah->fetch_assoc();           // status = 0
$sudah_ijazah = $sudah_print_ijazah->fetch_assoc();     // status = 1

$transkrip = $belum_print_transkrip->fetch_assoc();     // status_transkip = 0
$sudah_transkrip = $sudah_print_transkrip->fetch_assoc(); // status_transkip = 1

$total = $total_ijazah_query->fetch_assoc(); // total mahasiswa

// Ambil nilai
$ijazah_belum = (int)$ijazah['status_ijazah'];
$ijazah_selesai = (int)$sudah_ijazah['status_ijazah_sudah'];

$transkrip_belum = (int)$transkrip['status_transkrip'];
$transkrip_selesai = (int)$sudah_transkrip['status_transkrip_sudah'];

$total_mahasiswa = (int)$total['total'];

// Hitung total dokumen dan progress
$total_dokumen = $total_mahasiswa * 2;
$total_selesai = $ijazah_selesai + $transkrip_selesai;
if ($total_dokumen != 0 and $total_selesai != 0) {

  $presentase = ($total_selesai / $total_dokumen) * 100;
  # code...
} else {
  $presentase = 0;
}

// Cetak hasil
// echo round($presentase, 2) . "% selesai";




?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard Transkrip & Ijazah</title>
    <link rel="shortcut icon" href="../assets/logo/umb_logo.png" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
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

<body class="bg-gray-100 text-gray-800">

    <div class="flex min-h-screen">

        <!-- SIDEBAR -->
        <aside class="w-[200px] bg-white shadow-lg h-screen p-4 flex flex-col justify-between fixed top-0 left-0 z-20">
            <div>
                <div class="" style="display: flex; justify-content:center;">

                    <img src="../assets//logo/umb_logo.png" alt="" class="w-20 h-20 mb-4">
                </div>
                <h2 class="text-xl font-bold text-blue-700 mb-6">SIAKAD</h2>
                <!-- <p class="mb-6 text-blue-700 text-m">Sistem Informasi Akademik</p> -->
                <ul class="space-y-2 text-sm text-gray-700">
                    <li><a href="#"
                            class="flex items-center px-3 py-2 rounded-lg bg-blue-50 text-blue-600 font-semibold">📊
                            <span class="ml-2">Dashboard</span></a></li>
                    <li><a href="admin_transkip.php"
                            class="flex items-center px-3 py-2 rounded-lg hover:bg-blue-50 hover:text-blue-600">📝 <span
                                class="ml-2">Ijazah & Transkip</span></a></li>

                    <button onclick="openLogoutModal()"
                        class="w-full text-left flex items-center px-3 py-2 rounded-lg text-red-600 hover:bg-red-50">
                        🚪 <span class="ml-2">Logout</span>
                    </button>
                </ul>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 p-6 ml-[200px]">
            <h1 class="text-2xl font-bold mb-4">Dashboard Transkrip Nilai & Ijazah</h1>

            <!-- Info Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-xl shadow p-4">
                    <h2 class="text-sm text-gray-500">Ijazah Belum di Print</h2>
                    <p class="text-2xl font-semibold"><?php echo $ijazah['status_ijazah']; ?></p>
                </div>
                <div class="bg-white rounded-xl shadow p-4">
                    <h2 class="text-sm text-gray-500">Transkrip Belum di Print</h2>
                    <p class="text-2xl font-semibold"><?php echo $transkrip['status_transkrip']; ?></p>
                </div>
                <div class="bg-white rounded-xl shadow p-4">
                    <h2 class="text-sm text-gray-500">Total Data</h2>
                    <p class="text-2xl font-semibold"><?php echo $total['total']; ?></p>
                </div>
                <div class="bg-white rounded-xl shadow p-4">
                    <h2 class="text-sm text-gray-500">Progress Data</h2>
                    <div class="w-full bg-gray-200 h-3 rounded-full mt-2">
                        <div class="bg-green-500 h-3 rounded-full" style="width: <?php echo $presentase; ?>%;"></div>
                    </div>
                    <p class="text-sm mt-1 text-gray-600"><?php echo $presentase; ?>% selesai</p>
                </div>
            </div>

            <!-- Ringkasan Transkrip & Ijazah -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Transkrip yang Belum di Print -->
                <div class="bg-white p-4 rounded-xl shadow">
                    <h2 class="text-lg font-semibold mb-3">Transkrip Lama yang Belum di Print</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-blue-100 text-gray-700">
                                <tr>
                                    <th class="px-4 py-2 text-left">Nama</th>
                                    <th class="px-4 py-2 text-left">NIM</th>
                                    <th class="px-4 py-2 text-left">Tanggal Lulus</th>
                                    <th class="px-4 py-2 text-left">Prodi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                $transkip = $conn->query("SELECT * FROM mahasiswa WHERE status_transkip IS NULL ORDER BY id ASC LIMIT 5");
                if ($transkip->num_rows < 1) {
                  echo '<tr><td colspan="4" class="text-center text-red-500">Tidak ada data transkip yang belum di print.</td></tr>';
                } else {
                  # code...
                  while ($row = $transkip->fetch_assoc()) {
                    echo '
                                <tr class="border-b">
                                <td class="px-4 py-2">' . $row['nama_lengkap'] . '</td>
                                <td class="px-4 py-2">' . $row['nim'] . '</td>
                                <td class="px-4 py-2">' . $row['tanggal_lulus'] . '</td>
                                <td class="px-4 py-2">' . $row['program_studi'] . '</td
                                </tr>
                                ';
                  }
                }
                ?>

                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Rekap Ijazah yang Belum di Print -->
                <div class="bg-white p-4 rounded-xl shadow">
                    <h2 class="text-lg font-semibold mb-3">Ijazah Lama yang Belum di Print</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-blue-100 text-gray-700">
                                <tr>
                                    <th class="px-4 py-2 text-left">Nama</th>
                                    <th class="px-4 py-2 text-left">NIM</th>
                                    <th class="px-4 py-2 text-left">No. Ijazah</th>
                                    <th class="px-4 py-2 text-left">Prodi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                $ijazah = $conn->query("SELECT * FROM mahasiswa WHERE status IS NULL ORDER BY id ASC LIMIT 5");
                if ($ijazah->num_rows < 1) {
                  echo '<tr><td colspan="4" class="text-center text-red-500">Tidak ada data Ijazah yang belum di print.</td></tr>';
                } else {
                  # code...

                  while ($row = $ijazah->fetch_assoc()) {
                    echo '
                                <tr class="border-b">
                                <td class="px-4 py-2">' . $row['nama_lengkap'] . '</td>
                                <td class="px-4 py-2">' . $row['nim'] . '</td>
                                <td class="px-4 py-2">' . $row['nomor_ijazah_nasional'] . '</td>
                                <td class="px-4 py-2">' . $row['program_studi'] . '</td>
                                </tr>
                                ';
                  }
                }
                ?>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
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

</body>

</html>