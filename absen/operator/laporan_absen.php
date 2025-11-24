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
                              <a href="#"
                                    class="flex items-center gap-3 w-full bg-white text-green-600 py-2 px-4 rounded-md font-medium">
                                    <i class="fas fa-file"></i> Laporan
                              </a>
                        </li>
                        <li>
                              <a href="laporan_lembur.php"
                                    class="flex items-center gap-3 w-full hover:bg-green-500 py-2 px-4 rounded-md">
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
            <main class="flex-1 h-full overflow-y-auto p-5">
                  <h1 class="text-4xl font-bold">LAPORAN ABSENSI</h1>
                  <form method="get" id="filterForm" class="flex flex-wrap items-end gap-4 justify-end mb-4">

                        <!-- Search -->
                        <div>
                              <label for="search" class="block text-sm font-medium mb-1">Cari Pegawai</label>
                              <input type="text" id="search" name="search" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                                    placeholder="Nama Pegawai" class="form-control w-48 sm:w-56 border rounded px-3 py-2"
                                    onsubmit="this.form.submit()">
                        </div>

                        <!-- Homebase (Jabatan) -->
                        <div>
                              <label for="filterHomebase" class="block text-sm font-medium mb-1">Homebase</label>
                              <select name="homebase" id="filterHomebase"
                                    class="form-select w-48 sm:w-56 border rounded px-3 py-2" onchange="this.form.submit()">
                                    <option value="">Semua</option>
                                    <?php
                                    include_once '../../koneksi.php';
                                    // Fetch jabatan from divisi table
                                    $divisiRes = mysqli_query($conn, "SELECT nama FROM divisi ORDER BY nama ASC");
                                    $jabatanList = [];
                                    if ($divisiRes) {
                                          while ($row = mysqli_fetch_assoc($divisiRes)) {
                                                $jabatanList[] = $row['nama'];
                                          }
                                    }
                                    foreach ($jabatanList as $jabatanOpt) {
                                          $selected = (isset($_GET['homebase']) && $_GET['homebase'] == $jabatanOpt) ? 'selected' : '';
                                          echo '<option value="' . htmlspecialchars($jabatanOpt) . '" ' . $selected . '>' . htmlspecialchars($jabatanOpt) . '</option>';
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
                              <button type="button" id="downloadExcel" download class="btn btn-success px-4 py-2">
                                    Download Laporan
                              </button>
                        </div>

                        <script>
                              document.getElementById('downloadExcel').onclick = function() {
                                    const form = document.getElementById('filterForm'); // form filter
                                    const params = new URLSearchParams(new FormData(form));
                                    window.location = 'export_laporan.php?' + params.toString();
                              };
                        </script>

                  </form>



                  <div class="overflow-x-auto">
                        <table class="table table-hover align-middle text-center shadow-sm">
                              <thead class="table-success text-center align-middle">
                                    <tr>
                                          <th rowspan="2" class="py-2 px-3">No</th>
                                          <th rowspan="2" class="py-2 px-3">Nama</th>
                                          <th rowspan="2" class="py-2 px-3">Homebase</th>
                                          <th colspan="4" class="py-3 px-3">Minggu Pertama</th>
                                          <th colspan="4" class="py-3 px-3">Minggu Kedua</th>
                                          <th colspan="4" class="py-3 px-3">Minggu Ketiga</th>
                                          <th colspan="4" class="py-3 px-3">Minggu Keempat</th>
                                          <th colspan="3" class="py-3 px-3">Akumulasi</th>
                                          <th rowspan="2" class="py-3 px-4">Total Jam Kerja</th>
                                    </tr>
                                    <tr>
                                          <th>Tanggal</th>
                                          <th>Masuk</th>
                                          <th>Keluar</th>
                                          <th>Total</th>
                                          <th>Tanggal</th>
                                          <th>Masuk</th>
                                          <th>Keluar</th>
                                          <th>Total</th>
                                          <th>Tanggal</th>
                                          <th>Masuk</th>
                                          <th>Keluar</th>
                                          <th>Total</th>
                                          <th>Tanggal</th>
                                          <th>Masuk</th>
                                          <th>Keluar</th>
                                          <th>Total</th>
                                          <th>Hadir</th>
                                          <th>Izin</th>
                                          <th>Sakit</th>
                                    </tr>
                              </thead>
                              <tbody>
                                    <?php
                                    include_once '../../koneksi.php';
                                    $limit = 10;
                                    $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
                                    $offset = ($page - 1) * $limit;
                                    $filterHomebase = isset($_GET['homebase']) ? $_GET['homebase'] : '';
                                    $filterBulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('Y-m');
                                    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
                                    $whereUser = [];
                                    if ($filterHomebase) $whereUser[] = "jabatan='" . mysqli_real_escape_string($conn, $filterHomebase) . "'";
                                    if ($search) $whereUser[] = "nama LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'";
                                    $whereUserStr = $whereUser ? ('WHERE ' . implode(' AND ', $whereUser)) : '';
                                    // Hitung total data
                                    $qTotal = mysqli_query($conn, "SELECT COUNT(*) as total FROM users $whereUserStr");
                                    $totalData = mysqli_fetch_assoc($qTotal)['total'] ?? 0;
                                    $totalPage = max(1, ceil($totalData / $limit));
                                    $users = mysqli_query($conn, "SELECT * FROM users $whereUserStr ORDER BY nama ASC LIMIT $limit OFFSET $offset");
                                    $no = 1 + $offset;
                                    while ($user = mysqli_fetch_assoc($users)) {
                                          $user_id = $user['id'];
                                          $nama = htmlspecialchars($user['nama']);
                                          $jabatan = htmlspecialchars($user['jabatan']);
                                          // Ambil absensi bulan ini
                                          $absensi = [];
                                          $qAbsen = mysqli_query($conn, "SELECT * FROM absen_records WHERE user_id=$user_id AND DATE_FORMAT(tanggal, '%Y-%m')='$filterBulan' ORDER BY tanggal ASC");
                                          while ($row = mysqli_fetch_assoc($qAbsen)) {
                                                $absensi[$row['tanggal']] = $row;
                                          }
                                          // Bagi minggu
                                          $weeks = [[], [], [], []];
                                          foreach ($absensi as $tgl => $row) {
                                                $weekNum = (int)ceil((int)date('j', strtotime($tgl)) / 7) - 1;
                                                if ($weekNum < 0) $weekNum = 0;
                                                if ($weekNum > 3) $weekNum = 3;
                                                $weeks[$weekNum][] = $row;
                                          }
                                          // Hitung akumulasi
                                          $hadir = $izin = $sakit = $totalJam = 0;

                                          foreach ($absensi as $row) {
                                                $type = strtoupper($row['attendance_type']);

                                                if ($type === 'HADIR' || $type === 'MASUK') $hadir++;
                                                if ($type === 'IZIN')  $izin++;
                                                if ($type === 'SAKIT') $sakit++;

                                                // ---- Perbaikan di sini ----
                                                if ($type === 'DINAS DI LUAR') {
                                                      // paksa 8 jam untuk dinas luar
                                                      $totalJam += 8;
                                                      $hadir++;
                                                } elseif ($row['timestamp'] && $row['jam_pulang']) {
                                                      $t1 = strtotime($row['timestamp']);
                                                      $t2 = strtotime($row['jam_pulang']);
                                                      if ($t2 > $t1) {
                                                            $totalJam += ($t2 - $t1) / 3600;
                                                      }
                                                }
                                          }

                                          $rowspan = max(array_map('count', $weeks));
                                          if ($rowspan < 1) $rowspan = 1;
                                          for ($i = 0; $i < $rowspan; $i++) {
                                                echo '<tr>';
                                                if ($i == 0) {
                                                      echo '<td rowspan="' . $rowspan . '">' . sprintf('%02d', $no) . '</td>';
                                                      echo '<td rowspan="' . $rowspan . '">' . $nama . '</td>';
                                                      echo '<td rowspan="' . $rowspan . '">' . $jabatan . '</td>';
                                                }
                                                // Minggu 1-4
                                                for ($w = 0; $w < 4; $w++) {
                                                      if (isset($weeks[$w][$i])) {
                                                            $abs  = $weeks[$w][$i];
                                                            $tgl  = date('j-M', strtotime($abs['tanggal']));
                                                            $type = strtoupper($abs['attendance_type']);

                                                            // Teks yang akan ditampilkan di kolom Masuk & Keluar
                                                            if ($type == 'HADIR' || $type == 'MASUK') {
                                                                  $masuk  = $abs['timestamp'] ? date('H:i', strtotime($abs['timestamp'])) : '';
                                                                  $keluar = $abs['jam_pulang'] ? date('H:i', strtotime($abs['jam_pulang'])) : '';
                                                            } else {
                                                                  $masuk  = $type;
                                                                  $keluar = $type;
                                                            }

                                                            // === Tambahan: jika dinas luar, paksa 8 jam ===
                                                            if ($type === 'DINAS DI LUAR') {
                                                                  $jam = 8;
                                                            } else {
                                                                  $jam = ($abs['timestamp'] && $abs['jam_pulang'])
                                                                        ? round((strtotime($abs['jam_pulang']) - strtotime($abs['timestamp'])) / 3600, 2)
                                                                        : '';
                                                            }

                                                            echo '<td>' . $tgl . '</td><td>' . $masuk . '</td><td>' . $keluar . '</td><td>' . $jam . '</td>';
                                                      } else {
                                                            echo '<td></td><td></td><td></td><td></td>';
                                                      }
                                                }
                                                if ($i == 0) {
                                                      echo '<td rowspan="' . $rowspan . '">' . $hadir . '</td>';
                                                      echo '<td rowspan="' . $rowspan . '">' . $izin . '</td>';
                                                      echo '<td rowspan="' . $rowspan . '">' . $sakit . '</td>';
                                                      echo '<td rowspan="' . $rowspan . '">' . round($totalJam, 2) . ' jam</td>';
                                                }
                                                echo '</tr>';
                                          }
                                          $no++;
                                    }
                                    ?>
                              </tbody>
                        </table>
                  </div>
                  <!-- PAGINATION -->
                  <nav>
                        <ul class="pagination justify-content-center mt-4">
                              <?php
                              $queryStr = $_GET;
                              unset($queryStr['page']);
                              $getParam = http_build_query($queryStr);
                              $disablePrev = $page <= 1 ? 'disabled' : '';
                              $disableNext = $page >= $totalPage ? 'disabled' : '';
                              echo "<li class='page-item $disablePrev'><a class='page-link' href='?{$getParam}&page=" . ($page - 1) . "'>Previous</a></li>";
                              for ($i = 1; $i <= $totalPage; $i++) {
                                    $active = $i == $page ? 'active' : '';
                                    echo "<li class='page-item $active'><a class='page-link' href='?{$getParam}&page=$i'>$i</a></li>";
                              }
                              echo "<li class='page-item $disableNext'><a class='page-link' href='?{$getParam}&page=" . ($page + 1) . "'>Next</a></li>";
                              ?>
                        </ul>
                  </nav>
      </div>
      </main>
      </div>
</body>

</html>