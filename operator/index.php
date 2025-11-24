<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>UMB - Dashboard</title>
    <link rel="shortcut icon" href="../assets/logo/umb_logo.png" type="image/x-icon">
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/font/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
    body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
    }

    .sidebar {
        width: 300px;
        background-color: #007f3e;
        color: white;
        position: fixed;
        top: 0;
        bottom: 0;
        padding-top: 20px;
    }

    .sidebar .nav-link {
        color: white;
        padding: 10px 20px;
        display: flex;
        align-items: center;
    }

    .sidebar .nav-link:hover {
        background-color: #005f2e;
        text-decoration: none;
    }

    .sidebar .nav-link i {
        margin-right: 10px;
    }

    .sidebar .logout {
        position: absolute;
        bottom: 0;
        width: 100%;
        background-color: #ffc107;
        color: black;
        text-align: center;
        padding: 12px 0;
    }

    .main {
        margin-left: 300px;
        padding: 30px;
    }

    .card-placeholder {
        background-color: #ddd;
        border-radius: 10px;
        height: 120px;
        margin-bottom: 20px;
    }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <?php
    include("sidebar.php");
    ?>

    <!-- Main -->

    <div class="main">
        <h3>Dashboard</h3>
        <div class="row">
            <div class="col-12 col-md-6 mx-auto">
                <div class="row ">
                    <div class="card shadow-sm" style="border-radius:16px;">
                        <div class="card-body p-4">
                            <h4 class="text-center mb-4">Jumlah Kerjasama</h4>
                            <div style="max-width:100px; min-width:200px;margin:0 auto;">
                                <canvas id="chartJenisKerjasama" height="220"></canvas>
                            </div>
                            <div class="mt-4 text-center text-muted" style="font-size: 0.95em;">

                                <span
                                    style="display:inline-block;width:16px;height:16px;background:rgba(54,162,235,0.7);border-radius:3px;margin-right:4px;"></span>
                                MOU
                                <span
                                    style="display:inline-block;width:16px;height:16px;background:rgba(255,206,86,0.7);border-radius:3px;margin:0 4px 0 12px;"></span>
                                MOA
                                <span
                                    style="display:inline-block;width:16px;height:16px;background:rgba(75,192,192,0.7);border-radius:3px;margin:0 4px 0 12px;"></span>
                                IA
                                <span
                                    style="display:inline-block;width:16px;height:16px;background:rgba(255,99,132,0.7);border-radius:3px;margin:0 4px 0 12px;"></span>
                                Lainnya
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 d-none d-md-block">
                <div class="card shadow-sm" style="border-radius:16px;">
                    <div class="card-body p-4">
                        <h4 class="text-center mb-4">Jumlah Kerjasama per Bulan (Tahun Berjalan)</h4>
                        <div style="max-width:500px;min-width:200px;margin:0 auto;">
                            <canvas id="chartKerjasamaBulan" width="520"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <?php
        include '../koneksi.php';
        // Query jumlah jenis kerja sama dari tabel documents dan categories
        $dataJenis = mysqli_query($conn, "SELECT c.name as jenis, COUNT(d.id) as jumlah FROM categories c LEFT JOIN documents d ON d.category_id = c.id GROUP BY c.id, c.name");
        $jenisArr = [];
        $jumlahArr = [];
        while ($row = mysqli_fetch_assoc($dataJenis)) {
            $jenisArr[] = $row['jenis'];
            $jumlahArr[] = $row['jumlah'];
        }
        // Query jumlah dokumen per bulan untuk tahun berjalan
        $tahun = date('Y');
        $dataBulan = mysqli_query($conn, "SELECT MONTH(uploaded_at) as bulan, COUNT(*) as jumlah FROM documents WHERE YEAR(uploaded_at) = '$tahun' GROUP BY bulan ORDER BY bulan");
        $bulanArr = array_fill(1, 12, 0);
        while ($row = mysqli_fetch_assoc($dataBulan)) {
            $bulanArr[(int)$row['bulan']] = (int)$row['jumlah'];
        }
        $namaBulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $labelBulan = array_values($namaBulan);
        $dataBulanFinal = array_values($bulanArr);
        ?>
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <script>
        // PIE CHART BIASA (TANPA 3D)
        const ctx = document.getElementById('chartJenisKerjasama').getContext('2d');
        const chartJenis = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: <?php echo json_encode($jenisArr); ?>,
                datasets: [{
                    label: 'Jumlah',
                    data: <?php echo json_encode($jumlahArr); ?>,
                    backgroundColor: [
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(255, 99, 132, 0.7)'
                    ],
                    borderColor: [
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(255, 99, 132, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: false
                    }
                }
            }
        });

        // BAR CHART BIASA
        const ctxBulan = document.getElementById('chartKerjasamaBulan').getContext('2d');
        const chartBulan = new Chart(ctxBulan, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($labelBulan); ?>,
                datasets: [{
                    label: 'Jumlah',
                    data: <?php echo json_encode($dataBulanFinal); ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Jumlah'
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

        <div class="row mb-4 mt-2">
            <div class="col-md-3 mb-3">
                <div class="card text-center shadow-sm" style="border-radius:12px;">
                    <div class="card-body">
                        <div class="mb-2"><i class="fa fa-folder fa-2x text-success"></i></div>
                        <h5 class="mb-0">Total Kerjasama</h5>
                        <h2 class="fw-bold" style="color:#007f3e;">
                            <?php
                            $total = mysqli_query($conn, "SELECT COUNT(*) as total FROM documents");
                            $row = mysqli_fetch_assoc($total);
                            echo $row['total'];
                            ?>
                        </h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center shadow-sm" style="border-radius:12px;">
                    <div class="card-body">
                        <div class="mb-2"><i class="fa fa-file-signature fa-2x text-primary"></i></div>
                        <h5 class="mb-0">Total MoU</h5>
                        <h2 class="fw-bold" style="color:#3682e3;">
                            <?php
                            $mou = mysqli_query($conn, "SELECT COUNT(*) as total FROM documents d JOIN categories c ON d.category_id=c.id WHERE c.name='MOU'");
                            $row = mysqli_fetch_assoc($mou);
                            echo $row['total'];
                            ?>
                        </h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center shadow-sm" style="border-radius:12px;">
                    <div class="card-body">
                        <div class="mb-2"><i class="fa fa-file-contract fa-2x text-warning"></i></div>
                        <h5 class="mb-0">Total MoA</h5>
                        <h2 class="fw-bold" style="color:#ffc107;">
                            <?php
                            $moa = mysqli_query($conn, "SELECT COUNT(*) as total FROM documents d JOIN categories c ON d.category_id=c.id WHERE c.name='MOA'");
                            $row = mysqli_fetch_assoc($moa);
                            echo $row['total'];
                            ?>
                        </h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center shadow-sm" style="border-radius:12px;">
                    <div class="card-body">
                        <div class="mb-2"><i class="fa fa-exclamation-triangle fa-2x text-danger"></i></div>
                        <h5 class="mb-0">Akan Berakhir 30 Hari</h5>
                        <h2 class="fw-bold" style="color:#e74c3c;">
                            <?php
                            $exp = mysqli_query($conn, "SELECT COUNT(*) as total FROM documents WHERE DATE(uploaded_at) >= CURDATE() AND DATE(uploaded_at) <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)");
                            $row = mysqli_fetch_assoc($exp);
                            echo $row['total'];
                            ?>
                        </h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm" style="border-radius:16px;">
                    <div class="card-body p-4">
                        <h4 class="text-center mb-4">Kerjasama Terbaru</h4>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Judul</th>
                                        <th>Mitra</th>
                                        <th>Tanggal</th>
                                        <th>Jenis</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $terbaru = mysqli_query($conn, "SELECT d.title, d.uploaded_at, c.name as jenis FROM documents d LEFT JOIN categories c ON d.category_id=c.id ORDER BY d.uploaded_at DESC LIMIT 5");
                                    while ($row = mysqli_fetch_assoc($terbaru)) {
                                        echo '<tr>';
                                        echo '<td>' . htmlspecialchars($row['title']) . '</td>';
                                        echo '<td>-</td>';
                                        echo '<td>' . date('d-m-Y', strtotime($row['uploaded_at'])) . '</td>';
                                        echo '<td>' . $row['jenis'] . '</td>';
                                        echo '</tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm" style="border-radius:16px;">
                    <div class="card-body p-4">
                        <h4 class="text-center mb-4">Kerjasama Akan Berakhir</h4>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Judul</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $akanHabis = mysqli_query($conn, "SELECT title, uploaded_at FROM documents WHERE DATE(uploaded_at) >= CURDATE() AND DATE(uploaded_at) <= DATE_ADD(CURDATE(), INTERVAL 30 DAY) ORDER BY uploaded_at ASC LIMIT 5");
                                    while ($row = mysqli_fetch_assoc($akanHabis)) {
                                        echo '<tr>';
                                        echo '<td>' . htmlspecialchars($row['title']) . '</td>';
                                        echo '<td>' . date('d-m-Y', strtotime($row['uploaded_at'])) . '</td>';
                                        echo '</tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="alert alert-info mb-4">
            <b>Tips:</b> Gunakan menu <a href="laporan.php">Laporan</a> untuk download data kerjasama sesuai filter yang
            diinginkan. Jika ada kendala, hubungi admin.
        </div>
        <div class="mb-4">
            <a href="arsip_kerjasama.php" class="btn btn-success me-2"><i class="fa fa-upload"></i> Upload Dokumen
                Baru</a>
            <a href="laporan.php" class="btn btn-primary"><i class="fa fa-file-alt"></i> Laporan</a>
        </div>
        <!-- ...existing code... -->
    </div>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script src="../assets/js/jquery.js"></script>
    <script src="../assets/font/js/all.min.js"></script>
</body>

</html>