<?php
include_once 'koneksi.php';
// session_start();

$id = $_SESSION['id'];
$whereClause = ($id === 'Sekretaris') ? "1" : "id_upload='$id'";
$year = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

function getCount($query)
{
    global $conn;
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row ? (int)$row['total'] : 0;
}

$total_kerjasama = getCount("SELECT COUNT(*) as total FROM documents WHERE $whereClause AND YEAR(tanggal_ttd)='$year'");
$total_mou = getCount("SELECT COUNT(*) as total FROM documents WHERE jenis='MOU' AND $whereClause AND YEAR(tanggal_ttd)='$year'");
$total_moa = getCount("SELECT COUNT(*) as total FROM documents WHERE jenis='MOA' AND $whereClause AND YEAR(tanggal_ttd)='$year'");
$total_ia  = getCount("SELECT COUNT(*) as total FROM documents WHERE jenis='IA'  AND $whereClause AND YEAR(tanggal_ttd)='$year'");

$bar_labels = [];
$bar_data_mou = [];
$bar_data_moa = [];
$bar_data_ia = [];

for ($m = 1; $m <= 12; $m++) {
    $bulan = str_pad($m, 2, '0', STR_PAD_LEFT);
    $bar_labels[] = date('M', mktime(0, 0, 0, $m, 1));
    $bar_data_mou[] = getCount("SELECT COUNT(*) as total FROM documents WHERE YEAR(tanggal_ttd)='$year' AND MONTH(tanggal_ttd)='$bulan' AND jenis='MOU' AND $whereClause");
    $bar_data_moa[] = getCount("SELECT COUNT(*) as total FROM documents WHERE YEAR(tanggal_ttd)='$year' AND MONTH(tanggal_ttd)='$bulan' AND jenis='MOA' AND $whereClause");
    $bar_data_ia[]  = getCount("SELECT COUNT(*) as total FROM documents WHERE YEAR(tanggal_ttd)='$year' AND MONTH(tanggal_ttd)='$bulan' AND jenis='IA'  AND $whereClause");
}

if ($id === 'Perpus') {
    $kunjungan_labels = [];
    $kunjungan_baca = [];
    $kunjungan_pinjam = [];
    $kunjungan_kembali = [];

    for ($m = 1; $m <= 12; $m++) {
        $bulan = str_pad($m, 2, '0', STR_PAD_LEFT);
        $kunjungan_labels[] = date('M', mktime(0, 0, 0, $m, 1));
        $kunjungan_baca[] = getCount("SELECT COUNT(*) as total FROM kunjungan WHERE YEAR(tanggal)='$year' AND MONTH(tanggal)='$bulan' AND tujuan='Baca'");
        $kunjungan_pinjam[] = getCount("SELECT COUNT(*) as total FROM kunjungan WHERE YEAR(tanggal)='$year' AND MONTH(tanggal)='$bulan' AND tujuan='Meminjam'");
        $kunjungan_kembali[] = getCount("SELECT COUNT(*) as total FROM kunjungan WHERE YEAR(tanggal)='$year' AND MONTH(tanggal)='$bulan' AND tujuan='Mengembalikan'");
    }

    // Buku Terbaru
    $buku_terbaru = [];
    $query_buku = mysqli_query($conn, "SELECT judul, penulis, tahun, stok, penerbit FROM buku ORDER BY id DESC LIMIT 3");
    while ($row = mysqli_fetch_assoc($query_buku)) {
        $buku_terbaru[] = $row;
    }
} else {
    $prodi_labels = [];
    $prodi_data = [];
    $prodi_query = mysqli_query($conn, "
        SELECT d.unit, COUNT(*) as total
        FROM documents d
        INNER JOIN prodi p ON d.unit = p.nama
        WHERE d.jenis = 'IA' AND YEAR(d.tanggal_ttd) = '$year'
        GROUP BY d.unit
        ORDER BY total DESC
        LIMIT 10
    ");
    while ($row = mysqli_fetch_assoc($prodi_query)) {
        $prodi_labels[] = $row['unit'];
        $prodi_data[] = (int)$row['total'];
    }
}
?>

<main class="py-3">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h2 class="fw-bold">Dashboard</h2>
            <form method="GET" action="index.php" class="d-flex align-items-center gap-2 mb-3">
                <input type="hidden" name="page" value="dashboard">
                <label for="filterTahun" class="form-label mb-0">Filter Tahun:</label>
                <select class="form-select form-select-sm" style="width: auto;" id="filterTahun" name="tahun"
                    onchange="this.form.submit()">
                    <option disabled <?= !isset($_GET['tahun']) ? 'selected' : '' ?>>Tahun</option>
                    <?php
                    $tahun_query = mysqli_query($conn, "SELECT DISTINCT YEAR(tanggal_ttd) as tahun FROM documents ORDER BY tahun DESC");
                    while ($row = mysqli_fetch_assoc($tahun_query)) {
                        $selected = ($row['tahun'] == $year) ? 'selected' : '';
                        echo "<option value='{$row['tahun']}' $selected>{$row['tahun']}</option>";
                    }
                    ?>
                </select>
            </form>
        </div>

        <div class="alert alert-info">Selamat datang <strong><?= $_SESSION['nama'] ?></strong> di <strong>E-Arsip
                Universitas Mayasari Bakti</strong></div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <h5 class="card-title text-center mb-3">Distribusi Jenis Kerja Sama (<?= $year ?>)</h5>
                        <div style="width: 250px; height: 250px; margin: auto;">
                            <canvas id="pieChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <?php if ($_SESSION['id'] === 'Perpus'): ?>
                            <h5 class="card-title text-center mb-3">Jumlah Kunjungan Per Bulan (<?= $year ?>)</h5>
                            <canvas id="kunjunganChart"></canvas>

                        <?php else: ?>
                            <h5 class="card-title text-center mb-3">Jumlah Kerja Sama per Prodi (<?= $year ?>)</h5>
                            <canvas id="prodiChart"></canvas>

                        <?php endif; ?>

                    </div>
                </div>
                <?php if ($id === 'Perpus'): ?>
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Buku Terbaru</h5>
                            <table class="table table-bordered table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Judul</th>
                                        <th>Penulis</th>
                                        <th>Tahun</th>
                                        <th>Penerbit</th>
                                        <th>Stok</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($buku_terbaru as $row): ?>
                                        <tr>
                                            <td><?= $row['judul'] ?></td>
                                            <td><?= $row['penulis'] ?></td>
                                            <td><?= $row['tahun'] ?></td>
                                            <td><?= $row['penerbit'] ?></td>
                                            <td><?= $row['stok'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-6 d-flex flex-column gap-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Jumlah Kerja Sama per Bulan (<?= $year ?>)</h5>
                        <canvas id="barChart"></canvas>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Kerja Sama Terbaru</h5>
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Judul</th>
                                    <th>Unit</th>
                                    <th>Tanggal</th>
                                    <th>Jenis</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $latest = mysqli_query($conn, "SELECT filename, unit, tanggal_ttd, jenis FROM documents WHERE $whereClause ORDER BY tanggal_ttd DESC LIMIT 3");
                                while ($row = mysqli_fetch_assoc($latest)) {
                                    echo "<tr><td>{$row['filename']}</td><td>{$row['unit']}</td><td>{$row['tanggal_ttd']}</td><td>{$row['jenis']}</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Kerja Sama Akan Berakhir</h5>
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Judul</th>
                                    <th>Tanggal Berakhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $ending = mysqli_query($conn, "SELECT filename, tanggal_berakhir FROM documents WHERE tanggal_berakhir >= CURDATE() AND $whereClause ORDER BY tanggal_berakhir ASC LIMIT 3");
                                while ($row = mysqli_fetch_assoc($ending)) {
                                    echo "<tr><td>{$row['filename']}</td><td>{$row['tanggal_berakhir']}</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    const barLabels = <?= json_encode($bar_labels) ?>;
    const barDataMou = <?= json_encode($bar_data_mou) ?>;
    const barDataMoa = <?= json_encode($bar_data_moa) ?>;
    const barDataIa = <?= json_encode($bar_data_ia) ?>;

    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: barLabels,
            datasets: [{
                    label: 'MoU',
                    data: barDataMou,
                    backgroundColor: '#ffc107'
                },
                {
                    label: 'MoA',
                    data: barDataMoa,
                    backgroundColor: '#17a2b8'
                },
                {
                    label: 'IA',
                    data: barDataIa,
                    backgroundColor: '#007bff'
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    new Chart(document.getElementById('pieChart'), {
        type: 'pie',
        data: {
            labels: ['MoU', 'MoA', 'IA'],
            datasets: [{
                data: [<?= $total_mou ?>, <?= $total_moa ?>, <?= $total_ia ?>],
                backgroundColor: ['#ffc107', '#17a2b8', '#007bff'],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.parsed;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percent = ((value / total) * 100).toFixed(1);
                            return `${context.label}: ${value} (${percent}%)`;
                        }
                    }
                },
                legend: {
                    display: false
                }
            }
        }
    });

    <?php if ($_SESSION['id'] === 'Perpus'): ?>
        const kunjunganLabels = <?= json_encode($kunjungan_labels) ?>;
        const dataBaca = <?= json_encode($kunjungan_baca) ?>;
        const dataPinjam = <?= json_encode($kunjungan_pinjam) ?>;
        const dataKembali = <?= json_encode($kunjungan_kembali) ?>;

        new Chart(document.getElementById('kunjunganChart'), {
            type: 'bar',
            data: {
                labels: kunjunganLabels,
                datasets: [{
                        label: 'Baca',
                        data: dataBaca,
                        backgroundColor: '#007bff'
                    },
                    {
                        label: 'Pinjam',
                        data: dataPinjam,
                        backgroundColor: '#ffc107'
                    },
                    {
                        label: 'Kembali',
                        data: dataKembali,
                        backgroundColor: '#28a745'
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    <?php else: ?>
        const prodiLabels = <?= json_encode($prodi_labels) ?>;
        const prodiData = <?= json_encode($prodi_data) ?>;
        const prodiColors = ['#0F7A66', '#00A635', '#FFCD30', '#F68632', '#1D1616', '#007bff', '#6610f2', '#20c997',
            '#e83e8c', '#fd7e14'
        ];

        new Chart(document.getElementById('prodiChart'), {
            type: 'bar',
            data: {
                labels: prodiLabels,
                datasets: [{
                    label: 'Jumlah Kerja Sama',
                    data: prodiData,
                    backgroundColor: prodiColors.slice(0, prodiData.length)
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    <?php endif; ?>
</script>
</body>

</html>