<?php
include("koneksi.php");
session_start();
$id = $_SESSION['user_id'];
$id_absen = $_GET['id'];
$status = $_GET['status'];


$mas = $conn->query("SELECT * FROM absen_records WHERE id = $id_absen");
$absen = $mas->fetch_array();


?>
<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Detail Rekap</title>
      <link rel="icon" href="assets/cropped-LOGO-UNIVERSITAS-MAYASARI-BAKTI-png.png">
      <link rel="stylesheet" href="assets/css/bootstrap.min.css">
      <link rel="stylesheet" href="assets/fontawesome/css/all.min.css">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.0/dist/sweetalert2.min.css">
      <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
      <style>
            body {
                  font-family: 'Inter', sans-serif;
                  height: 100%;
            }

            .card {
                  max-width: 355px;
                  max-height: 100%;
                  margin: auto;
                  background-color: #F3F4F6;
                  margin-bottom: 70px;
            }

            .image {
                  background-color: #D9D9D9;
                  height: 215px;
                  width: 20rem;
                  border: 1px solid #ccc;
                  border-radius: 10px;
            }

            .image img {
                  height: 100%;
                  width: 100%;
                  object-fit: cover;
                  border-radius: 10px;
            }

            .footer {
                  position: fixed;
                  bottom: 0;
                  left: 50%;
                  transform: translateX(-50%);
                  /* geser ke kiri setengah lebarnya sendiri */
                  width: 290px;
                  height: 25px;
                  background-color: #1F2029;
                  display: flex;
                  justify-content: space-between;
                  /* kiri - tengah - kanan */
                  align-items: center;
                  padding: 28px;
                  box-shadow: 0 -1px 5px rgba(0, 0, 0, 0.2);
                  z-index: 100;
                  border-radius: 100px;
            }

            .footer-icon button {
                  background: none;
                  border: 2px solid transparent;
                  color: white;
                  font-size: 26px;
                  cursor: pointer;
                  transition: all 0.2s ease;
            }

            .footer-icon button:hover {
                  color: #4E9E74;
            }

            .footer-icon button.active-footer {
                  color: #00A635;
                  transform: scale(1.1);
            }
      </style>
</head>

<body data-page="rekap">
      <div class="card rounded-4 mt-3">
            <a href="rekap_absen.php">
                  <button class="position-absolute ms-3 mt-3 fs-2" style="background: none; border: none;"><i
                              class="fa-solid fa-arrow-left"></i></button>
            </a>
            <?php
            $tanggal = date("d-m-Y", strtotime($absen['tanggal']));
            if ($status == 'masuk') {
                  $waktu = date("H:i:s", strtotime($absen['timestamp']));
                  echo '
                  <div class="pt-4 mb-4">
                        <h3 class="fw-semibold text-center">Detail Absen Masuk</h3>
                  </div>
       <div class="d-flex justify-content-center">
                  <div class="image">
                        <img id="preview" src="' . $absen['selfie_path'] . '" alt="Preview Foto" style=" width: 100%;">
                  </div>
            </div>
            <p class="text-center">Pukul: <strong>' . $waktu . '</strong></p>
            ';
                  $get = $conn->query("SELECT * FROM pengaturan_absen WHERE id = 1");
                  $pengaturan = $get->fetch_array();
                  if ($waktu <= $pengaturan['batas_masuk']) {
                        echo '
                <p class="text-center text-success mb-4">Masuk Tepat Waktu</p>
                
                ';
                  } else {
                        echo '
                <p class="text-center text-danger mb-4">Terlambat</p>
                
                ';
                  }
                  echo '
            <div class="ms-4">
                  <small class="fw-regular">Tanggal:</small>
                  <p class="fw-semibold">' . $tanggal . '</p>
            </div>
            ';

                  if ($absen['attendance_type'] == 'Dinas Di Luar') {
                        echo ' <div class="ms-4">
                  <small class="fw-regular">Jenis Tugas:</small>
                  <p class="fw-semibold">Dinas didalam</p>
            </div>';
                  }


                  if ($absen['jam_kerja'] != null) {
                        echo '
                   <div class="ms-4">
                  <small class="fw-regular">Jam Kerja:</small>
                  <p class="fw-semibold">' . $absen['jam_kerja'] . '</p>
            </div>
                  ';
                  }


                  if ($absen['deskripsi_tugas'] != null) {
                        echo '
      <div class="ms-4">
                  <small class="fw-regular">Deskripsi:</small>
                  <p class="fw-semibold">' . $absen['deskripsi_tugas'] . '</p>
            </div>
      ';
                  }

                  function getDistance($lat1, $lon1, $lat2, $lon2)
                  {
                        $earthRadius = 6371000; // meter
                        $dLat = deg2rad($lat2 - $lat1);
                        $dLon = deg2rad($lon2 - $lon1);

                        $a = sin($dLat / 2) * sin($dLat / 2) +
                              cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
                              sin($dLon / 2) * sin($dLon / 2);
                        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
                        return $earthRadius * $c;
                  }

                  // Titik Universitas Mayasari Bakti (contoh koordinat, bisa cek di Google Maps/OSM)
                  $kampusLat = -7.375183;
                  $kampusLon = 108.233723;

                  $latitude = $absen['latitude'];
                  $longitude = $absen['longitude'];

                  $jarak = getDistance($latitude, $longitude, $kampusLat, $kampusLon);

                  if ($jarak <= 50) { // radius 50 meter
                        $alamat = "Universitas Mayasari Bakti";
                  } else {

                        function getAddress($lat, $lon)
                        {
                              $url = "https://nominatim.openstreetmap.org/reverse?format=json&lat=$lat&lon=$lon";

                              $opts = [
                                    "http" => [
                                          "header" => "User-Agent: MyApp/1.0\r\n" // wajib ada biar tidak diblokir
                                    ]
                              ];
                              $context = stream_context_create($opts);
                              $json = file_get_contents($url, false, $context);
                              $data = json_decode($json, true);

                              return $data['display_name'] ?? "$lat, $lon";
                        }

                        // Contoh penggunaan
                        $latitude = $absen['latitude'];
                        $longitude = $absen['longitude'];
                        $alamat = getAddress($latitude, $longitude);
                  }

                  echo '
<div class="ms-4">
      <small class="fw-regular">Lokasi:</small>
      <p class="fw-semibold">' . $alamat . '</p>
</div>';


                  if ($absen['nomor_surat'] != null) {
                        echo '
             <div class="ms-4">
                  <small class="fw-regular">Nomor Surat:</small>
                  <p class="fw-semibold">' . $absen['nomor_surat'] . '</p>
            </div>
            ';
                  }
                  if ($absen['izin_kepada'] != null) {
                        echo '
            <div class="ms-4">
                  <small class="fw-regular">Izin Kepada:</small>
                  <p class="fw-semibold">' . $absen['izin_kepada'] . '</p>
            </div>
            ';
                  }
                  if ($absen['alasan_izin'] != null) {
                        echo '
                <div class="ms-4">
                  <small class="fw-regular">Alasan Izin:</small>
                  <p class="fw-semibold">' . $absen['alasan_izin'] . '</p>
            </div>
            ';
                  }
            } else {
                  $waktu = date("H:i:s", strtotime($absen['jam_pulang']));
                  echo '
                  <div class="pt-4 mb-4">
                        <h3 class="fw-semibold text-center">Detail Absen Pulang</h3>
                  </div>
                   <div class="d-flex justify-content-center">
                  <div class="image">
                        <img id="preview" src="' . $absen['foto_pulang'] . '" alt="Preview Foto" style="width: 100%;">
                  </div>
            </div>
            <p class="text-center mb-4">Pukul: <strong>' . $waktu . '</strong></p>
            <div class="ms-4">
                  <small class="fw-regular">Tanggal:</small>
                  <p class="fw-semibold">' . $tanggal . '</p>
            </div>
       ';
                  if ($absen['alasan_pulang'] != null) {
                        echo '
 <div class="ms-4">
                  <small class="fw-regular">Alasan Pulang:</small>
                  <p class="fw-semibold">' . $absen['alasan_pulang'] . '</p>
            </div>
 ';
                  }


                  echo '
            
            <div class="ms-4">
                  <small class="fw-regular">Lokasi:</small>
                  <p class="fw-semibold">' . $absen['lang_pulang'] . ', ' . $absen['long_pulang'] . '</p>
            </div>
                  ';
            }

            ?>
      </div>

      <div class="footer col">
            <div class="footer-icon">
                  <button id="btnHome"><i class="fa-solid fa-house"></i></button>
            </div>
            <div class="footer-icon">
                  <button id="btnRekap"><i class="fa-solid fa-rectangle-list"></i></button>
            </div>
            <div class="footer-icon">
                  <button id="btnProfile"><i class="fa-solid fa-circle-user"></i></button>
            </div>
      </div>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
      <script src="assets/fontawesome/js/all.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
      <script>
            // Script untuk mengaktifkan tombol footer
            $(document).ready(function() {
                  // Navigasi tombol footer
                  $('#btnHome').click(() => window.location.href = 'absen.php');
                  $('#btnRekap').click(() => window.location.href = 'rekap_absen.php');
                  $('#btnProfile').click(() => window.location.href = 'profile.php');

                  // Deteksi halaman aktif
                  const currentPage = $('body').data('page');
                  if (currentPage === 'absen') $('#btnHome').addClass('active-footer');
                  if (currentPage === 'rekap') $('#btnRekap').addClass('active-footer');
                  if (currentPage === 'profile') $('#btnProfile').addClass('active-footer');
            });
      </script>
</body>

</html>
<!-- <div class="container py-4" style="max-width: 400px;">
<h4 class="fw-semibold text-center mb-4">📋 Detail Absensi</h4>

<div class="card border-0 shadow-sm rounded-4 p-3">

<div class="rounded-3 mb-3" style="height: 180px; background-color: #E5E7EB; display: flex; align-items: center; justify-content: center;">
<span class="text-muted">Foto Lokasi / Selfie</span>
</div>

<p class="text-center text-muted mb-4">Pukul: <strong>15.30</strong></p>

<div class="mb-2">
<small class="text-muted">Tanggal</small>
<p class="fw-medium mb-2">1 Juli 2025</p>

<small class="text-muted">Jenis Tugas</small>
<p class="fw-medium mb-2"><span class="badge bg-success">Dinas di Luar</span></p>

<small class="text-muted">Jam Kerja</small>
<p class="fw-medium mb-2 text-danger">Saat Jam Luar</p>

<small class="text-muted">Deskripsi</small>
<p class="fw-medium mb-2">Sosialisasi</p>

<small class="text-muted">Waktu Manual</small>
<p class="fw-medium mb-2">12.30 PM</p>

<small class="text-muted">Lokasi</small>
<p class="fw-medium mb-2">0298.8239.23923</p>

<small class="text-muted">Nomor Surat</small>
<p class="fw-medium mb-2">0128328903</p>
</div>
</div>

<button class="btn btn-outline-danger w-100 rounded-3 mt-4">
<i class="fa-solid fa-arrow-left me-1"></i> Kembali
</button>
</div> -->