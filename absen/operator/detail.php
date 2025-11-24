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
    <title>Detail Absen</title>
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

    .card-section {
        /* bg-white shadow-md rounded-2xl p-6 mb-6; */
        padding: 1.5rem;
        background-color: white;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        border-radius: 1.5rem;
        margin-bottom: 1.5rem;

    }
    </style>
</head>

<body>
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="sidebar w-full md:w-[250px] h-screen flex flex-col items-center pt-6 flex-shrink-0 text-white">
            <img src="assets/cropped-LOGO-UNIVERSITAS-MAYASARI-BAKTI-png.png" class="w-[120px] mb-4" alt="Logo">
            <h1 class="text-sm font-bold text-center leading-tight mb-6">
                UNIVERSITAS<br>MAYASARI BAKTI
            </h1>
            <ul class="w-64 space-y-2 p-2">
                <li>
                    <a href="#"
                        class="flex items-center gap-3 w-full bg-white text-green-600 py-2 px-4 rounded-md font-medium">
                        <i class="fas fa-house"></i> Operator
                    </a>
                </li>
                <li>
                    <a href="laporan_absen.php"
                        class="flex items-center gap-3 w-full hover:bg-green-500 py-2 px-4 rounded-md transition">
                        <i class="fas fa-file"></i> Laporan
                    </a>
                </li>
                <li>
                    <a href="laporan_lembur.php"
                        class="flex items-center gap-3 w-full hover:bg-green-500 py-2 px-4 rounded-md transition">
                        <i class="fas fa-file"></i> Laporan Lembur
                    </a>
                </li>
            </ul>
            <button class="btn btn-warning w-52 py-2 mt-auto mb-6 font-semibold" onclick="location.href='logout.php'">
                <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
            </button>
        </aside>

        <!-- Main -->
        <main class="flex-1 h-full overflow-y-auto p-8">
            <?php
                  include_once '../koneksi.php';
                  $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
                  $q = mysqli_query($conn, "SELECT a.*, u.nama, u.jabatan FROM absen_records a 
                                      LEFT JOIN users u ON a.user_id=u.id 
                                      WHERE a.id=$id");
                  $row = mysqli_fetch_assoc($q);

                  function getDistance($lat1, $lon1, $lat2, $lon2)
                  {
                        $earthRadius = 6371000;
                        $dLat = deg2rad($lat2 - $lat1);
                        $dLon = deg2rad($lon2 - $lon1);
                        $a = sin($dLat / 2) * sin($dLat / 2) +
                              cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
                              sin($dLon / 2) * sin($dLon / 2);
                        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
                        return $earthRadius * $c;
                  }

                  function getAlamat($lat, $lng)
                  {
                        $kampusLat = -7.375183;
                        $kampusLon = 108.233723;
                        $jarak = getDistance($lat, $lng, $kampusLat, $kampusLon);

                        if ($jarak <= 50) {
                              return "Universitas Mayasari Bakti";
                        } else {
                              $url = "https://nominatim.openstreetmap.org/reverse?format=json&lat=$lat&lon=$lng";
                              $opts = ["http" => ["header" => "User-Agent: MyApp/1.0\r\n"]];
                              $context = stream_context_create($opts);
                              $response = @file_get_contents($url, false, $context);
                              $data = json_decode($response, true);
                              return !empty($data['display_name']) ? $data['display_name'] : $lat . "," . $lng;
                        }
                  }
                  ?>

            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800">
                    <?= $row ? htmlspecialchars($row['nama']) : '-' ?>
                </h1>
                <h2 class="text-lg text-gray-600">
                    Sebagai <?= $row ? htmlspecialchars($row['jabatan']) : '-' ?>
                </h2>
            </div>

            <!-- Card Detail Absen -->
            <div class="card-section">
                <h3 class="text-2xl font-semibold text-gray-700 mb-6 border-b pb-3">Detail Absen</h3>
                <div class="flex flex-col md:flex-row gap-8">
                    <!-- Foto -->
                    <div class="w-full md:w-1/3 flex justify-center">
                        <div class="w-52 h-52 bg-gray-200 rounded-xl overflow-hidden shadow">
                            <?php if ($row && !empty($row['selfie_path'])): ?>
                            <img src="<?= '../' . htmlspecialchars($row['selfie_path']); ?>" alt="Foto Pegawai"
                                class="w-full h-full object-cover">
                            <?php else: ?>
                            <img src="assets/logo/user.png" alt="Foto Pegawai" class="w-full h-full object-cover">
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Detail Info -->
                    <div class="w-full md:w-2/3 grid grid-cols-1 gap-3 text-gray-700">
                        <div><span class="font-semibold">Tanggal:</span>
                            <?= $row ? htmlspecialchars($row['tanggal']) : '-' ?></div>
                        <div><span class="font-semibold">Status:</span>
                            <?= $row ? htmlspecialchars($row['attendance_type']) : '-' ?></div>
                        <div><span class="font-semibold">Jam Masuk:</span>
                            <?= $row && $row['timestamp'] ? date('H:i:s', strtotime($row['timestamp'])) : '-' ?>
                        </div>
                        <div><span class="font-semibold">Jam Pulang:</span>
                            <?= $row && $row['jam_pulang'] ? date('H:i:s', strtotime($row['jam_pulang'])) : '-' ?>
                        </div>
                        <div><span class="font-semibold">Lokasi:</span>
                            <?= $row ? htmlspecialchars(getAlamat($row['latitude'], $row['longitude'])) : '-' ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kondisi Khusus -->
            <?php if ($row && $row['attendance_type'] == 'Dinas Di Luar'): ?>
            <div class="card-section">
                <div>
                    <span class="font-semibold">Keterangan:</span>
                    <?= htmlspecialchars($row['deskripsi_tugas']); ?>
                </div>
                <div>
                    <span class="font-semibold">Surat Tugas:</span>
                    <a href="<?= '../' . htmlspecialchars($row['surat_dinas_path']); ?>" target="_blank"
                        class="text-blue-600 hover:underline">Lihat Surat Dinas</a>
                </div>
            </div>
            <?php endif; ?>
            <?php if ($row && $row['jam_kerja'] == 'Diluar Jam Kerja'): ?>
            <div class="card-section">
                <span class="font-semibold">Keterangan:</span>
                <?= htmlspecialchars($row['deskripsi_tugas']); ?>
            </div>
            <?php endif; ?>

            <?php if ($row['attendance_type'] == 'Izin'): ?>
            <div class="card-section">
                <div><span class="font-semibold">Izin Kepada:</span>
                    <?= htmlspecialchars($row['izin_kepada']); ?></div>
                <div><span class="font-semibold">Alasan Izin:</span>
                    <?= htmlspecialchars($row['alasan_izin']); ?></div>
            </div>
            <?php endif; ?>

            <?php if ($row['attendance_type'] == 'Sakit'): ?>
            <div class="card-section">
                <span class="font-semibold">Surat Sakit:</span>
                <?php if (!empty($row['surat_sakit_path'])): ?>
                <div><a href="<?= '../' . htmlspecialchars($row['surat_sakit_path']); ?>" target="_blank"
                        class="text-blue-600 hover:underline">Lihat Surat Sakit</a></div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if ($row && !empty($row['lampiran'])): ?>
            <div class="card-section">
                <span class="font-semibold">Lampiran Dokumen:</span>
                <a href="<?= '../../' . htmlspecialchars($row['lampiran']); ?>" target="_blank"
                    class="ml-2 inline-block bg-blue-600 text-white text-sm px-3 py-1 rounded-md shadow hover:bg-blue-700">
                    Lihat Lampiran
                </a>
            </div>
            <?php endif; ?>

            <!-- Tombol Kembali -->
            <div class="flex justify-end">
                <button class="btn btn-danger px-5 py-2" onclick="window.history.back()">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </button>
            </div>
        </main>
    </div>
</body>

</html>