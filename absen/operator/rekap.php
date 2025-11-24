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

// Include koneksi database
include_once '../../koneksi.php'; // path sesuai lokasi file koneksi

// Ambil parameter GET dengan default
$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
$bulan   = isset($_GET['bulan']) ? $_GET['bulan'] : date('Y-m');

// Pastikan $user_id valid
if ($user_id <= 0) {
    die("User tidak valid.");
}

// Pagination
$limit  = 10;
$page   = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

// Pastikan koneksi berhasil
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Ambil data user
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id"));
$nama = $user ? htmlspecialchars($user['nama']) : '-';
$jabatan = $user ? htmlspecialchars($user['jabatan']) : '-';

// Where clause
$where = "user_id=$user_id";
if ($bulan) {
    $bln = mysqli_real_escape_string($conn, $bulan);
    $where .= " AND DATE_FORMAT(tanggal, '%Y-%m')='$bln'";
}

// Hitung total data & total page
$qTotal = mysqli_query($conn, "SELECT COUNT(*) as total FROM absen_records WHERE $where");
$totalData = mysqli_fetch_assoc($qTotal)['total'] ?? 0;
$totalPage = max(1, ceil($totalData / $limit));

// Query data absensi
$q = mysqli_query($conn, "SELECT * FROM absen_records WHERE $where ORDER BY tanggal DESC LIMIT $limit OFFSET $offset");
if (!$q) die("Query absensi gagal: " . mysqli_error($conn));

// Inisialisasi nomor
$no = 1 + $offset;

// Warna status
$colorMap = [
    'MASUK' => 'text-success fw-bold',
    'DINAS DI LUAR' => 'text-success fw-bold',
    'HADIR' => 'text-success fw-bold',
    'IZIN' => 'text-primary fw-bold',
    'SAKIT' => 'text-warning fw-bold',
    'TERLAMBAT' => 'text-danger fw-bold',
    'ALPA' => 'text-danger fw-bold'
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap</title>
    <link rel="icon" href="assets/cropped-LOGO-UNIVERSITAS-MAYASARI-BAKTI-png.png">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.cdnfonts.com/css/inter">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f9fafb;
        }

        .sidebar {
            background: #00A635;
        }

        .stat-card {
            min-width: 100px;
        }
    </style>
</head>

<body>
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="sidebar w-full md:w-[250px] h-screen flex flex-col items-center pt-4 flex-shrink-0 text-white">
            <img src="assets/cropped-LOGO-UNIVERSITAS-MAYASARI-BAKTI-png.png" class="w-[130px] mb-3" alt="Logo">
            <h1 class="text-sm font-bold text-center leading-tight mb-4">UNIVERSITAS<br>MAYASARI BAKTI</h1>
            <ul class="w-64 space-y-2 p-2">
                <li>
                    <a href="#"
                        class="flex items-center gap-3 w-full bg-white text-green-600 py-2 px-4 rounded-md font-medium">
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

        <!-- Main -->
        <main class="flex-1 h-full overflow-y-auto p-8">
            <h1 class='text-3xl font-bold text-gray-800'><?= $nama ?></h1>
            <h2 class='text-xl text-gray-600 mb-4'>Sebagai <?= $jabatan ?></h2>

            <!-- Filter Bulan -->
            <form method="get" class="mb-4 flex items-center gap-3">
                <input type="hidden" name="user_id" value="<?= $user_id; ?>">
                <label for="filtertanggal">Filter Bulan</label>
                <input type="month" name="bulan" id="filtertanggal" class="form-control w-48" value="<?= $bulan; ?>"
                    onchange="this.form.submit()">
            </form>

            <!-- Table -->
            <table class="table table-bordered text-center align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Total Jam</th>
                        <th>Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($q)):
                        $stat = strtoupper($row['attendance_type']);
                        $jamMasuk = $row['timestamp'] ? date('H:i:s', strtotime($row['timestamp'])) : '-';
                        $jamKeluar = $row['jam_pulang'] ? date('H:i:s', strtotime($row['jam_pulang'])) : '-';
                        $totalJam = '';
                        if ($stat === 'DINAS DI LUAR') {
                            $totalJam = '08:00';
                        } elseif ($row['timestamp'] && $row['jam_pulang']) {
                            $diff = strtotime($row['jam_pulang']) - strtotime($row['timestamp']);
                            if ($diff > 0) {
                                $hours = floor($diff / 3600);
                                $minutes = floor(($diff % 3600) / 60);
                                // echo $hours;
                                // echo $minutes;
                                $total = $hours + $minutes;
                                // echo $total;
                                if ($total > 8) {
                                    $hours = 8;
                                    $minutes = 0;
                                }

                                $totalJam = sprintf('%02d:%02d', $hours, $minutes);
                            }
                        }

                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="<?= $colorMap[$stat] ?? '' ?>"><?= $stat ?></td>
                            <td><?= htmlspecialchars($row['tanggal']) ?></td>
                            <td><?= $jamMasuk ?></td>
                            <td><?= $jamKeluar ?></td>
                            <td><?= $totalJam ?></td>
                            <td><a href='detail.php?id=<?= $row['id'] ?>' class='btn btn-sm btn-primary'>Selengkapnya</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <nav>
                <ul class="pagination justify-content-center mt-4">
                    <?php
                    $queryStr = http_build_query(array_filter(['user_id' => $user_id, 'bulan' => $bulan]));
                    $getParam = $queryStr ? $queryStr . '&' : '';
                    $disablePrev = $page <= 1 ? 'disabled' : '';
                    $disableNext = $page >= $totalPage ? 'disabled' : '';
                    ?>
                    <li class='page-item <?= $disablePrev ?>'><a class='page-link'
                            href='?<?= $getParam ?>page=<?= $page - 1 ?>'>Previous</a></li>
                    <?php for ($i = 1; $i <= $totalPage; $i++):
                        $active = $i == $page ? 'active' : '';
                    ?>
                        <li class='page-item <?= $active ?>'><a class='page-link'
                                href='?<?= $getParam ?>page=<?= $i ?>'><?= $i ?></a></li>
                    <?php endfor; ?>
                    <li class='page-item <?= $disableNext ?>'><a class='page-link'
                            href='?<?= $getParam ?>page=<?= $page + 1 ?>'>Next</a></li>
                </ul>
            </nav>

            <!-- Statistik -->
            <div class="flex flex-wrap items-center justify-between mt-6 gap-4">
                <div class="flex gap-4">
                    <?php
                    $groups = [
                        'Hadir' => ['MASUK', 'DINAS DI LUAR'],
                        'Izin' => ['IZIN'],
                        'Sakit' => ['SAKIT'],
                        'Alpa' => ['ALPA']
                    ];
                    $colors = ['Hadir' => 'green', 'Izin' => 'blue', 'Sakit' => 'yellow', 'Alpa' => 'red'];

                    foreach ($groups as $label => $types):
                        $inTypes = "'" . implode("','", $types) . "'";
                        $whereStat = "user_id=$user_id AND attendance_type IN ($inTypes)";
                        if ($bulan) $whereStat .= " AND DATE_FORMAT(tanggal, '%Y-%m')='$bulan'";
                        $count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM absen_records WHERE $whereStat"))['jml'] ?? 0;
                    ?>
                        <div
                            class='stat-card bg-<?= $colors[$label] ?>-100 text-<?= $colors[$label] ?>-700 rounded-lg px-4 py-2 text-center shadow'>
                            <div class='text-2xl font-semibold'><?= $count ?></div>
                            <div><?= $label ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <a href="operator_absen.php" class="btn btn-danger px-5">Kembali</a>
            </div>
        </main>
    </div>
</body>

</html>