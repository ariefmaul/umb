<!DOCTYPE html>
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: index.php");
  exit;
}
include "koneksi.php";
?>

<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard</title>
  <link rel="shortcut icon" href="../assets/logo/umb_logo.png" type="image/x-icon">

  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" />
  <link rel="stylesheet" href="fontawesome/css/all.css" />
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Arial, sans-serif;
      background-color: #f8f9fa;
    }

    .header-bar {
      background-color: #d2f4d2;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 50px;
      z-index: 1030;
      display: flex;
      align-items: center;
      padding: 0 20px;
      border-bottom: 1px solid #ccc;
    }

    .toggle-btn {
      font-size: 22px;
      cursor: pointer;
      margin-right: 15px;
      color: #006d3c;
      background: none;
      border: none;
      outline: none;
    }

    .sidebar {
      width: 250px;
      background-color: #00A635;
      color: white;
      position: fixed;
      top: 50px;
      left: 0;
      bottom: 0;
      padding-top: 18px;
      transition: all 0.3s ease;
      z-index: 1020;
      overflow-y: auto;
    }

    .sidebar.hide {
      width: 0;
      overflow: hidden;
      padding: 0;
    }

    .sidebar .nav-link {
      color: white;
      padding: 10px 20px;
      display: flex;
      align-items: center;
      white-space: nowrap;
      transition: background 0.2s;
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

    .btn-logout {
      position: absolute;
      bottom: 12px;
      left: 12px;
      right: 12px;
      background-color: #ffc107;
      color: black;
      text-align: center;
      padding: 6px 0;
      border: none;
      border-radius: 5px;
      font-weight: 500;
      transition: background 0.2s;
    }

    .btn-logout:hover {
      background-color: #e0a800;
      color: #fff;
    }

    .sidebar h6 {
      text-align: center;
      font-size: 18px;
      margin-top: 5px;
    }

    .dashboard {
      margin-left: 250px;
      margin-top: 60px;
      padding: 30px 20px 20px 20px;
      width: calc(100% - 250px);
      transition: all 0.3s ease;
      min-height: 100vh;
      background: #f8f9fa;
    }

    .dashboard.full {
      margin-left: 0;
      width: 100%;
    }

    @media (max-width: 991.98px) {
      .sidebar {
        width: 200px;
      }

      .sidebar.hide {
        width: 0;
      }

      .dashboard {
        margin-left: 0;
        width: 100%;
        margin-top: 60px;
        padding: 20px 10px 10px 10px;
      }
    }

    /* Card & Chart Styling */
    .dashboard .card {
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
      border: none;
      background: #fff;
    }

    .dashboard .card .card-body {
      padding: 1.2rem 1rem;
    }

    .dashboard .card.text-center {
      min-height: 110px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .dashboard .card .fw-bold {
      letter-spacing: 0.5px;
    }

    .dashboard .card .fs-5 {
      font-size: 1.25rem !important;
    }

    .dashboard .card.mb-3 {
      margin-bottom: 1.2rem !important;
    }

    .dashboard .card .fa-2x {
      font-size: 2.2rem;
    }

    .dashboard .card.card-chart {
      background: #fcfcfc;
      border: 2px solid #e3e6f0;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
      margin-bottom: 1.5rem;
    }

    .dashboard .card.bg-success,
    .dashboard .card.bg-danger {
      color: #fff !important;
      border: none;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }

    .dashboard .card.bg-success {
      background: #28a745 !important;
    }

    .dashboard .card.bg-danger {
      background: #dc3545 !important;
    }

    .dashboard .card .fs-2 {
      font-size: 2.2rem !important;
    }
  </style>
</head>

<body>

  <!-- Header -->
  <header class="header-bar" id="headerBar">
    <button class="toggle-btn" id="toggleSidebar" aria-label="Toggle Sidebar">
      <i class="fa-solid fa-bars"></i>
    </button>
    <h5 class="fw-bold mb-0">Dashboard</h5>
  </header>

  <!-- Sidebar -->
  <nav class="sidebar" id="sidebar">
    <div class="sidebar-wrapper">
      <div class="logo-wrapper mb-4">
        <img src="image/logo.png" alt="Logo Universitas" class="img-fluid" />
      </div>
      <h6>UNIVERSITAS MAYASARI BAKTI</h6>
      <ul class="nav flex-column mt-3" id="sidebar-menu">
        <li class="nav-item">
          <a href="dashboard.php" class="nav-link active">
            <i class="fa-solid fa-gauge-high ms-2 me-2"></i> Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a href="pagu_anggaran.php" class="nav-link">
            <i class="fa-solid fa-coins ms-2 me-2"></i> Pagu Anggaran
          </a>
        </li>
        <li class="nav-item">
          <a href="pengajuan.php" class="nav-link">
            <i class="fa-solid fa-file-circle-plus ms-2 me-2"></i> Pengajuan Anggaran
          </a>
        </li>
        <li class="nav-item">
          <a href="pencairan.php" class="nav-link">
            <i class="fa-solid fa-money-check-dollar ms-2 me-2"></i> Pencairan Anggaran
          </a>
        </li>
        <li class="nav-item">
          <a href="pengeluaran.php" class="nav-link">
            <i class="fa-solid fa-arrow-up-right-dots ms-2 me-2"></i> Pengeluaran Anggaran
          </a>
        </li>
        <li class="nav-item">
          <a href="laporan.php" class="nav-link">
            <i class="fa-solid fa-file-invoice-dollar ms-2 me-2"></i> Laporan Anggaran
          </a>
        </li>
      </ul>
      <button type="button" class="btn btn-logout" onclick="window.location.href='logout.php'">

        <i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Keluar
      </button>
    </div>
  </nav>

  <!-- Konten Dashboard -->
  <main class="dashboard" id="dashboard">
    <div class="container-fluid">
      <div class="row">
        <!-- Kiri -->
        <div class="col-lg-8 mb-4">
          <h6 class="mb-4 fw-medium" style="font-size: 17px;">
            Selamat datang di dashboard E-Humas Financial Biro E-Humas
            <p class="mb-3"> Universitas Mayasari Bakti.</p>
          </h6>

          <!-- Filter Tahun -->
          <div class="mb-4" style="max-width: 100px;">
            <select class="form-select form-select-md" id="filterTahun">
              <option value="" disabled selected>Tahun</option>
              <option value="2025">2025</option>
              <option value="2024">2024</option>
            </select>
          </div>

          <!-- Grafik dalam Card -->
          <div class="card card-chart mb-4">
            <div class="card-body">
              <h6 class="text-center mb-3">Grafik Pengajuan Anggaran Per Bulan (Tahun Berjalan)</h6>
              <canvas id="anggaranChart" height="110"></canvas>
            </div>
          </div>

          <!-- 3 Card Anggaran -->
          <div class="row g-3">
            <div class="col-md-4">
              <div class="card text-center border-success">
                <div class="card-body py-4">
                  <div class="fw-bold" style="font-size: 16px;">Total Pagu Anggaran</div>
                  <div class="fs-6 fw-bold text-success">
                    <?php
                    $q = mysqli_query($conn, "SELECT SUM(total_anggaran) AS total FROM pagu_anggaran");
                    $d = mysqli_fetch_assoc($q);
                    echo "Rp. " . number_format($d['total'], 0, ',', '.');
                    ?>
                  </div>

                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card text-center border-danger">
                <div class="card-body py-4">
                  <div class="fw-bold" style="font-size: 16px;">Total Penggunaan Pagu Anggaran</div>
                  <div class="fs-6 fw-bold text-danger">
                    <?php
                    $q_pengeluaran = mysqli_query($conn, "SELECT SUM(jumlah) AS total_pengeluaran FROM pengeluaran_anggaran");
                    $d_pengeluaran = mysqli_fetch_assoc($q_pengeluaran);
                    $total_pengeluaran = $d_pengeluaran['total_pengeluaran'] ?? 0;
                    echo "Rp. " . number_format($total_pengeluaran, 0, ',', '.');
                    ?>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="card text-center border-primary">
                <div class="card-body py-4">
                  <div class="fw-bold" style="font-size: 16px;">Sisa Pagu</div>
                  <div class="fs-6 fw-bold text-primary">
                    <?php
                    $q_pagu = mysqli_query($conn, "SELECT SUM(total_anggaran) AS total_pagu FROM pagu_anggaran");
                    $d_pagu = mysqli_fetch_assoc($q_pagu);
                    $total_pagu = $d_pagu['total_pagu'] ?? 0;
                    $sisa_pagu = $total_pagu - $total_pengeluaran;
                    echo "Rp. " . number_format($sisa_pagu, 0, ',', '.');
                    ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Kanan -->
        <div class="col-lg-4 mb-4 mt-lg-5 d-flex flex-column gap-4 justify-content-center">
          <div class="card bg-success text-white text-center">
            <div class="card-body py-3">
              <div class="fw-bold" style="font-size: 18px;">Pengajuan Disetujui</div>
              <div class="fw-bold" style="font-size: 18px;">

                <?php
                $jml_setuju = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengajuan_anggaran WHERE status='Disetujui'"));
                echo $jml_setuju;
                ?>
              </div>

            </div>
          </div>
          <div class="card bg-danger text-white text-center">
            <div class="card-body py-3">
              <div class="fw-bold" style="font-size: 18px;">Pengajuan Ditolak</div>
              <div class="fw-bold" style="font-size: 18px;">
                <?php
                $jml_setuju = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengajuan_anggaran WHERE status='Ditolak'"));
                echo $jml_setuju;
                ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Chart -->
    <?php
    $bulan = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'];
    $pagu_data = [];
    $pengeluaran_data = [];
    $sisa_data = [];

    foreach ($bulan as $b) {
      $q1 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_anggaran) AS total FROM pagu_anggaran WHERE MONTH(CURDATE()) = '$b'"));
      $q2 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah) AS keluar FROM pengeluaran_anggaran WHERE MONTH(tanggal_pengeluaran) = '$b'"));

      $total = $q1['total'] ?: 0;
      $keluar = $q2['keluar'] ?: 0;
      $sisa = $total - $keluar;

      $pagu_data[] = $total;
      $pengeluaran_data[] = $keluar;
      $sisa_data[] = $sisa;
    }
    ?>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
      const ctx = document.getElementById('anggaranChart').getContext('2d');
      new Chart(ctx, {
        type: 'bar',
        data: {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
          datasets: [{
              label: 'Total Pagu Anggaran',
              data: [<?= implode(',', $pagu_data) ?>],
              backgroundColor: '#28a745'
            },
            {
              label: 'Total Pengeluaran Anggaran',
              data: [<?= implode(',', $pengeluaran_data) ?>],
              backgroundColor: '#dc3545'
            },
            {
              label: 'Sisa Pagu Anggaran',
              data: [<?= implode(',', $sisa_data) ?>],
              backgroundColor: '#007bff'
            }
          ]
        },
        options: {
          responsive: true,
          plugins: {
            legend: {
              display: true
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                callback: function(value) {
                  return 'Rp ' + value.toLocaleString();
                }
              },
              title: {
                display: true,
                text: 'Jumlah (Rp)'
              }
            },
            x: {
              title: {
                display: true,
                text: 'Bulan'
              }
            }
          }
        }
      });
    </script>
  </main>

  <!-- Script -->
  <script>
    const toggleBtn = document.getElementById('toggleSidebar');
    const sidebar = document.getElementById('sidebar');
    const dashboard = document.getElementById('dashboard');
    const headerBar = document.getElementById('headerBar');

    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('hide');
      dashboard.classList.toggle('full');
    });
  </script>

  <script src="jquery.js"></script>
  <script src="bootstrap/js/bootstrap.min.js"></script>
  <script src="fontawesome/js/all.js"></script>
</body>

</html>