<?php
session_start();
$id = $_SESSION['user_id'];
include("koneksi.php");

?>
<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Rekap Absen</title>
      <link rel="icon" href="assets/cropped-LOGO-UNIVERSITAS-MAYASARI-BAKTI-png.png">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.0/dist/sweetalert2.min.css">
      <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">

      <style>
            body {
                  font-family: 'Inter', sans-serif;
                  background-color: #F3F4F6;
            }

            .container {
                  width: 100%;
                  height: 100%;
                  margin: auto;
                  background-color: #F3F4F6;
                  padding: 0;
                  padding-bottom: 40px;
                  /* Biar tombol nggak kehalang footer */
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

            .rekap-card {
                  width: 362px;
                  height: 110px;
            }

            .rekap-filter {
                  display: flex;
                  justify-content: center;
                  background: #F3F4F6;
                  border-radius: 8px;
                  padding: 5px;
                  margin-bottom: 10px;
            }

            .tab-btn {
                  flex: 1;
                  background: transparent;
                  border: none;
                  padding: 8px;
                  font-size: 14px;
                  cursor: pointer;
                  color: #555;
                  border-radius: 6px;
                  transition: 0.2s;
            }

            .tab-btn.active {
                  background: #ffffff;
                  color: #000;
                  font-weight: bold;
                  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            }

            .draft-badge {
                  background-color: #17a2b8;
                  color: white;
                  padding: 3px 8px;
                  border-radius: 12px;
                  font-size: 11px;
                  font-weight: bold;
                  margin-left: 5px;
            }

            .rekap-card.draft {
                  background-color: #E3F2FD;
                  border-color: #17a2b8;
                  opacity: 0.8;
            }

            .rekap-card.draft .card-text {
                  color: #6c757d;
            }
      </style>
</head>

<body data-page="rekap">
      <div class="container">
            <div class="pt-4 mb-5">
                  <h3 class="fw-semibold text-center">Rekap Absensi</h4>
            </div>
            <div class="rekap-filter">
                  <button class="tab-btn active" id="tabMasuk">Absen Masuk</button>
                  <button class="tab-btn" id="tabPulang">Absen Pulang</button>

            </div>
            <!-- Rekap absen masuk  -->
            <div class="rekap-list" id="listMasuk">
                  <?php
                  $ambil_absen = $conn->query("SELECT * FROM absen_records WHERE user_id = '$id'  ORDER BY tanggal DESC");
                  while ($absen = $ambil_absen->fetch_array()) {

                        $tanggal = date("d-m-y", strtotime($absen['tanggal']));
                        if ($absen['attendance_type'] == 'Masuk' || $absen['attendance_type'] == 'Dinas Di Luar') {
                              echo '
                        <div class="rekap-card d-flex mx-auto rounded-2 mb-4 border border-success"
                style="width: 362px; padding: 11px; background-color: #E8FDF4; position: relative;">

                <div class="image rounded-3 me-2 d-flex align-items-center justify-content-center"
                    style="width: 85px; height: 85px; background-color: #FFFFFF;">
                    <img src="' . $absen['selfie_path'] . '" alt="" class="rounded-3"
                        style="width: 100%; height: 100%; object-fit: cover;">
                </div>

                <div class="card-body p-0" style="font-size: 14px;">
                    <p class="card-text m-0">Tanggal: <strong>' . $tanggal . '</strong></p>
                    <p class="card-text m-0">Jenis Tugas: <strong> ' . $absen['location_status'] . '</strong></p>
                    <br>
                    <span class="text-success"> Masuk</span>
                </div>

                <div class="real-time" style="position: absolute; top: 12px; right: 12px; font-size: 13px;">
                    <i class="fa-regular fa-clock"></i> ';
                              $waktu = date("H:i:s", strtotime($absen['timestamp']));
                              echo $waktu . ' 
                </div>

                <div class="button-recap" style="position: absolute; bottom: 12px; right: 12px;">
                    <a href="detail_rekap.php?id=' . $absen['id'] . '&&status=masuk">
                        <button class="btn btn-outline-success btn-sm px-2">
                            <i class="fa-solid fa-circle-info"></i> Detail Absen
                        </button>
                    </a>
                </div>
            </div>
                        ';
                        } else {
                              echo '
                               <div class="rekap-card d-flex mx-auto rounded-2 mb-4 border border-primary"
                style="width: 362px; padding: 11px; background-color: #E3F2FD; position: relative;">

                <div class="image rounded-3 me-2 d-flex align-items-center justify-content-center"
                    style="width: 85px; height: 85px; background-color: #FFFFFF;">
                    <img src="' . $absen['selfie_path'] . '" alt="" class="rounded-3" style="width: 100%; height: 100%; object-fit: cover;">
                </div>

                <div class="card-body p-0" style="font-size: 14px;">
                    <p class="card-text m-0">Tanggal: <strong>' . $tanggal . '</strong></p>
                    <br><br>
                    <span class="text-primary">' . $absen['attendance_type'] . '</span>
                </div>

                <div class="real-time" style="position: absolute; top: 12px; right: 12px; font-size: 13px;">
                          <i class="fa-regular fa-clock"></i> ';
                              $waktu = date("H:i:s", strtotime($absen['timestamp']));
                              echo $waktu . ' 
                </div>

                <div class="button-recap" style="position: absolute; bottom: 12px; right: 12px;">
                      <a href="detail_rekap.php?id=' . $absen['id'] . '&&status=pulang">
                        <button class="btn btn-outline-success btn-sm px-2">
                            <i class="fa-solid fa-circle-info"></i> Detail Absen
                        </button>
                    </a>
                </div>
            </div>
                              ';
                        }
                  }
                  ?>



            </div>

            <!-- Rekap absen pulang -->
            <div class="rekap-list" id="listPulang">
                  <?php
                  $pulang = $conn->query("SELECT * FROM absen_records WHERE jam_pulang !='' AND user_id = '$id' ORDER BY timestamp DESC ");
                  while ($pul = $pulang->fetch_array()) {
                        $tanggal = date('d-m-y', strtotime($pul['tanggal']));
                        $waktu = date("H:i:s", strtotime($pul['jam_pulang']));

                        echo '
                        <div class="rekap-card d-flex mx-auto rounded-2 mb-4 border border-success"
                        style="width: 362px; padding: 11px; background-color: #E8FDF4; position: relative;">

                        <div class="image rounded-3 me-2 d-flex align-items-center justify-content-center"
                              style="width: 85px; height: 85px; background-color: #FFFFFF;">
                              <img src="' . $pul['foto_pulang'] . '" alt="" class="rounded-3"
                                    style="width: 100%; height: 100%; object-fit: cover;">
                        </div>

                        <div class="card-body p-0" style="font-size: 14px;">
                              <p class="card-text m-0">Tanggal: <strong>' . $tanggal . '</strong></p>
                        <br><br>
                    <span class="text-success">Pulang</span>
                         
                        </div>

                        <div class="real-time" style="position: absolute; top: 12px; right: 12px; font-size: 13px;">
                              <i class="fa-regular fa-clock"></i> ' . $waktu . '
                        </div>

                        <div class="button-recap" style="position: absolute; bottom: 12px; right: 12px;">
                               <a href="detail_rekap.php?id=' . $pul['id'] . '&&status=pulang">
                        <button class="btn btn-outline-success btn-sm px-2">
                            <i class="fa-solid fa-circle-info"></i> Detail Absen
                        </button>
                    </a>
                        </div>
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
                        document.getElementById('listPulang').classList.add('d-none');
                  });

                  document.getElementById('tabMasuk').addEventListener('click', function() {
                        document.getElementById('listMasuk').classList.remove('d-none');
                        document.getElementById('listPulang').classList.add('d-none');
                        this.classList.add('active');
                        document.getElementById('tabPulang').classList.remove('active');
                  });

                  document.getElementById('tabPulang').addEventListener('click', function() {
                        document.getElementById('listPulang').classList.remove('d-none');
                        document.getElementById('listMasuk').classList.add('d-none');
                        this.classList.add('active');
                        document.getElementById('tabMasuk').classList.remove('active');
                  });
            </script>
</body>

</html>