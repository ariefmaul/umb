<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
      header("location: index.php");
      exit();
}
if (isset($_SESSION['jabatan']) && $_SESSION['jabatan'] !== 'SDM') {
      header("location: logout.php");
      exit();
}

include_once '../koneksi.php';

// Tangani update status honor sebelum ada output HTML
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['set_honor_id'], $_POST['set_honor'])) {
      $id = intval($_POST['set_honor_id']);
      $status = ($_POST['set_honor'] === 'acc') ? 'acc' : 'tidak';
      mysqli_query($conn, "UPDATE absen_records SET honor_status='$status' WHERE id=$id");

      // Redirect agar form tidak resubmit ketika refresh
      header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '?' . $_SERVER['QUERY_STRING']);
      exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Laporan</title>
      <link rel="icon" href="assets/cropped-LOGO-UNIVERSITAS-MAYASARI-BAKTI-png.png">
      <link rel="stylesheet" href="assets/css/bootstrap.min.css">
      <link rel="stylesheet" href="assets/js/bootstrap.min.js">
      <link rel="stylesheet" href="assets/fontawesome/css/all.min.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
      <link rel="stylesheet" href="https://fonts.cdnfonts.com/css/inter">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css"
            integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.0/dist/sweetalert2.min.css">
      <!-- Font Awesome 6.5.0 Free - lengkap regular + solid -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
      <script src="https://cdn.tailwindcss.com"></script>
      <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
      <style>
            body {
                  font-family: 'Inter', sans-serif;
                  background: #f9fafb;
            }

            .sidebar {
                  background: #00A635;
            }


            .btn-status-approve {
                  background-color: #F0F0F0;
                  color: #198754;

                  padding: 6px 8px;
                  border-radius: 5px;
                  cursor: pointer;
                  transition: 0.2s ease;
            }

            .btn-status-approve.active {
                  background-color: #198754;
                  color: black;
            }

            .btn-status-rejected {
                  background-color: #F0F0F0;
                  color: #dc3545;
                  padding: 6px 8px;
                  border-radius: 5px;
                  cursor: pointer;
                  transition: 0.2s ease;
            }
      </style>
</head>

<body>
      <div class="flex h-screen overflow-hidden">
            <aside class="sidebar w-full md:w-[250px] h-screen flex flex-col items-center pt-4 flex-shrink-0 text-white">
                  <img src="assets/cropped-LOGO-UNIVERSITAS-MAYASARI-BAKTI-png.png" class="w-[130px] mb-3" alt="Logo">
                  <h1 class="text-sm font-bold text-center leading-tight mb-4">
                        UNIVERSITAS<br>MAYASARI BAKTI
                  </h1>
                  <ul class="w-64 space-y-2  p-2">
                        <li>
                              <a href="operator_absen.php"
                                    class="flex items-center gap-3 w-full hover:bg-green-500 py-2 px-4 rounded-md">
                                    <i class="fas fa-house"></i> Operator
                              </a>
                        </li>
                        <li>
                              <a href="laporan_absen.php"
                                    class="flex items-center gap-3 w-full hover:bg-green-500 py-2 px-4 rounded-md">
                                    <i class="fas fa-file"></i> Laporan
                              </a>
                        </li>
                        <li>
                              <a href="#"
                                    class="flex items-center gap-3 w-full bg-white text-green-600 py-2 px-4 rounded-md font-medium">
                                    <i class="fas fa-file"></i> Laporan Lembur
                              </a>
                        </li>
                        <li class="flex justify-center">
                              <a href="settings.php"
                                    class="flex items-center gap-3 w-full hover:bg-green-500 py-2 px-4 rounded-md">
                                    <i class="fa-solid fa-gear text-lg"></i>
                                    <span class="whitespace-nowrap">Pengaturan</span>
                              </a>
                        </li>
                  </ul>
                  <button class="btn btn-warning w-52 py-2 mt-auto mb-6 font-semibold" onclick="location.href='logout.php'">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                  </button>
            </aside>
            <main class="flex-1 h-full overflow-y-auto p-5 transition-all duration-300 ease-in-out">
                  <h1 class="text-4xl font-bold">LAPORAN LEMBUR</h1>
                  <form method="get" id="filterForm" class="flex flex-wrap items-end gap-4 justify-end mb-4">
                        <!-- Search -->
                        <div>
                              <label for="search" class="block text-sm font-medium mb-1">Cari Pegawai</label>
                              <input type="text" id="search" name="search" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                                    placeholder="Nama Pegawai" class="form-control w-48 sm:w-56 border rounded px-3 py-2"
                                    onsubmit="document.getElementById('filterForm').submit()">
                              <!-- langsung submit saat ngetik -->
                        </div>

                        <!-- Homebase (Jabatan) -->
                        <div>
                              <label for="filterHomebase" class="block text-sm font-medium mb-1">Homebase</label>
                              <select name="homebase" id="filterHomebase"
                                    class="form-select w-48 sm:w-56 border rounded px-3 py-2" onchange="this.form.submit()">
                                    <option value="">Semua</option>
                                    <?php
                                    include_once '../koneksi.php';
                                    $divisiRes = mysqli_query($conn, "SELECT nama FROM divisi ORDER BY nama ASC");
                                    if ($divisiRes) {
                                          while ($row = mysqli_fetch_assoc($divisiRes)) {
                                                $selected = (isset($_GET['homebase']) && $_GET['homebase'] == $row['nama']) ? 'selected' : '';
                                                echo '<option value="' . htmlspecialchars($row['nama']) . '" ' . $selected . '>' . htmlspecialchars($row['nama']) . '</option>';
                                          }
                                    }
                                    ?>
                              </select>
                        </div>

                        <!-- Bulan -->
                        <div>
                              <label for="filtertanggal" class="block text-sm font-medium mb-1">Bulan & Tahun</label>
                              <input type="month" name="bulan" id="filtertanggal"
                                    value="<?= htmlspecialchars($_GET['bulan'] ?? date('Y-m')) ?>"
                                    class="form-control w-48 sm:w-56 border rounded px-3 py-2" onchange="this.form.submit()">
                        </div>

                        <!-- Download Button Only -->
                        <div class="flex gap-2 mt-4 sm:mt-0">
                              <button type="button" id="downloadExcel" class="btn btn-success px-4 py-2">
                                    Download Laporan
                              </button>
                        </div>
                  </form>

                  <script>
                        document.getElementById('downloadExcel').onclick = function() {
                              const form = document.getElementById('filterForm');
                              const params = new URLSearchParams(new FormData(form));
                              // arahkan langsung ke file export
                              window.location = 'export_lembur.php?' + params.toString();
                        };
                  </script>


                  <div class="overflow-x overflow-y-auto">
                        <table class="table table-hover align-middle text-center shadow-sm">
                              <thead class="table-success text-center align-middle">
                                    <tr>
                                          <th class="py-2 px-3">No</th>
                                          <th class="py-2 px-3">Nama</th>
                                          <th class="py-2 px-3">Homebase</th>
                                          <th class="py-2 px-3">Tanggal</th>
                                          <th class="py-2 px-3">Jam Masuk</th>
                                          <th class="py-2 px-3">Jam Keluar</th>
                                          <th class="py-2 px-3">Total Jam Kerja</th>
                                          <th class="py-2 px-3">Status Honor</th>
                                          <th class="py-2 px-3">Total Jam Lembur</th>
                                    </tr>
                              </thead>
                              <tbody class="text-sm">
                                    <?php
                                    include_once '../koneksi.php';

                                    $filterHomebase = $_GET['homebase'] ?? '';
                                    $filterBulan    = $_GET['bulan'] ?? date('Y-m');
                                    $search         = trim($_GET['search'] ?? '');

                                    $where = ["a.jam_kerja = 'Di Luar Jam Kerja'"];

                                    // filter homebase
                                    if ($filterHomebase !== '') {
                                          $where[] = "u.jabatan = '" . mysqli_real_escape_string($conn, $filterHomebase) . "'";
                                    }

                                    // filter bulan
                                    if ($filterBulan !== '') {
                                          $where[] = "DATE_FORMAT(a.tanggal, '%Y-%m') = '" . mysqli_real_escape_string($conn, $filterBulan) . "'";
                                    }

                                    // filter search
                                    if ($search !== '') {
                                          $where[] = "u.nama LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'";
                                    }

                                    // gabungkan semua kondisi
                                    $whereSql = implode(" AND ", $where);

                                    // query final
                                    $sql = "SELECT a.*, u.nama, u.jabatan 
        FROM absen_records a 
        JOIN users u ON a.user_id = u.id 
        WHERE $whereSql
        ORDER BY u.nama ASC, a.tanggal ASC";

                                    $result = mysqli_query($conn, $sql);
                                    $no = 1;
                                    while ($row = mysqli_fetch_assoc($result)) {
                                          $durasi = ($row['timestamp'] && $row['jam_pulang'])
                                                ? round((strtotime($row['jam_pulang']) - strtotime($row['timestamp'])) / 3600, 2)
                                                : 0;
                                          $honor_status = $row['honor_status'] ?? null;
                                          $accActive = $honor_status === 'acc' ? 'active' : '';
                                          $tidakActive = $honor_status === 'tidak' ? 'active' : '';

                                          echo "<tr>
                <td>" . sprintf('%02d', $no) . "</td>
                <td>" . htmlspecialchars($row['nama']) . "</td>
                <td>" . htmlspecialchars($row['jabatan']) . "</td>
                <td>" . date('d-m-Y', strtotime($row['tanggal'])) . "</td>
                <td>" . ($row['timestamp'] ? date('H:i', strtotime($row['timestamp'])) : '-') . "</td>
                <td>" . ($row['jam_pulang'] ? date('H:i', strtotime($row['jam_pulang'])) : '-') . "</td>
                <td>$durasi Jam</td>
                <td>
                    <div class='d-flex justify-content-center gap-2'>
                        <form method='post'>
                            <input type='hidden' name='set_honor_id' value='{$row['id']}'>
                            <button type='submit' name='set_honor' value='acc' class='btn btn-sm btn-outline-success $accActive'>
                                Acc <i class='fas fa-check'></i>
                            </button>
                        </form>
                        <form method='post'>
                            <input type='hidden' name='set_honor_id' value='{$row['id']}'>
                            <button type='submit' name='set_honor' value='tidak' class='btn btn-sm btn-outline-danger $tidakActive'>
                                Tidak <i class='fas fa-times'></i>
                            </button>
                        </form>
                    </div>
                </td>
                <td>" . ($honor_status === 'acc' ? "$durasi Jam" : "-") . "</td>
            </tr>";
                                          $no++;
                                    }
                                    ?>
                              </tbody>
                        </table>

                  </div>
            </main>
      </div>
</body>

</html>