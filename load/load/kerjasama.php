<?php session_start(); ?>
<div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
    <table class="table table-bordered table-striped table-hover align-middle text-center">
        <thead class="table-success text-center align-middle">
            <tr>
                <th>No</th>
                <th>File</th>
                <th>Region</th>
                <th>Bidang</th>
                <th>No. Kerja Sama</th>
                <th>Jenis</th>
                <th>Unit Kerja Sama</th>
                <th>Substansi</th>
                <th>Dasar Kerja Sama</th>
                <th>Pihak Ke-2</th>
                <th>Alamat</th>
                <th>Penanda Tangan 1</th>
                <th>Jabatan 1</th>
                <th>Penanda Tangan 2</th>
                <th>Jabatan 2</th>
                <th>Tanggal TTD</th>
                <th>Tanggal Berakhir</th>
                <?php if ($_SESSION['id'] === 'Sekretaris') echo '<th>Divisi</th>
                <th>LAPKERMA</th>
                '; ?>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include_once '../../koneksi.php';

            $id = $_SESSION['id'] ?? '';
            $no = 1;

            $cari     = $_POST['cari'] ?? '';
            $region   = $_POST['region'] ?? '';
            $jenis    = $_POST['jenis'] ?? ($_GET['ket'] ?? '');
            $fakultas = $_POST['fakultas'] ?? '';
            $tanggal  = $_POST['tanggal'] ?? '';
            $ket      = $_GET['ket'] ?? '';
            $tahun    = $_POST['tahun'] ?? '';
            $status    = $_POST['status'] ?? '';

            $sql = "SELECT * FROM documents";
            $where = [];

            if (!empty($cari)) {
                $cari = mysqli_real_escape_string($conn, $cari);
                $where[] = "(filename LIKE '%$cari%' OR no_kerjasama LIKE '%$cari%' OR unit LIKE '%$cari%' OR pihak_2 LIKE '%$cari%')";
            }
            if (!empty($region)) $where[] = "region = '" . mysqli_real_escape_string($conn, $region) . "'";
            if (!empty($jenis)) $where[] = "jenis = '" . mysqli_real_escape_string($conn, $jenis) . "'";
            if (!empty($fakultas)) $where[] = "bidang = '" . mysqli_real_escape_string($conn, $fakultas) . "'";
            if (!empty($tanggal)) $where[] = "DATE(tanggal_ttd) = '" . mysqli_real_escape_string($conn, $tanggal) . "'";
            if (!empty($ket)) $where[] = "subtansi LIKE '%" . mysqli_real_escape_string($conn, $ket) . "%'";
            if (!empty($tahun)) $where[] = "YEAR(tanggal_ttd) = '" . intval($tahun) . "'";
            if (!empty($status)) $where[] = "status = '" . $status . "'";

            if (!empty($where)) {
                $sql .= " WHERE " . implode(" AND ", $where);
            }

            $sql .= " ORDER BY tanggal_ttd DESC";
            $query = mysqli_query($conn, $sql);

            if (!$query || mysqli_num_rows($query) < 1) {
                echo '<tr><td colspan="20" class="text-danger text-center">Tidak ada data ditemukan</td></tr>';
            } else {
                while ($row = mysqli_fetch_assoc($query)) {
                    echo '<tr class="text-center align-middle">';
                    echo '<td>' . $no++ . '</td>';
                    echo '<td>
                            <a href="uploads/' . rawurlencode($row['filename']) . '" target="_blank" class="text-decoration-none d-flex align-items-center justify-content-center gap-2">
                                <i class="fa-regular fa-file-pdf text-danger fa-lg"></i>
                                <span style="max-width: 160px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">' . htmlspecialchars($row['filename']) . '</span>
                            </a>
                          </td>';
                    echo '<td>' . htmlspecialchars($row['region']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['bidang']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['no_kerjasama']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['jenis']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['unit']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['subtansi']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['dasar']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['pihak_2']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['alamat']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['penanda_1']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['jabatan_1']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['penanda_2']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['jabatan_2']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['tanggal_ttd']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['tanggal_berakhir']) . '</td>';
                    if ($id === 'Sekretaris') {
                        echo '<td>' . htmlspecialchars($row['id_upload']) . '</td>';
                        if ($row['status'] == 0) {
                            echo '<td><button class="btn btn-sm btn-danger" onclick="lapkerma(' . $row['id'] . ')">Belum</button></td>';
                        } else {
                            echo '<td><button disabled class="btn btn-sm btn-success">Terupload</button></td>';
                        }
                    }


                    // Tombol Aksi
                    echo '<td><div class="d-flex justify-content-center gap-1">';
                    echo '<a href="load/download.php?file=' . urlencode($row['filename']) . '" class="btn btn-sm btn-primary"><i class="fa fa-download"></i></a>';
                    if ($row['id_upload'] === $id || $id === 'Sekretaris') {
                        echo '<button class="btn btn-sm btn-warning btn-edit" data-id="' . $row['id'] . '"><i class="fa fa-edit"></i></button>';
                        echo '<a href="#" onclick="hapus(' . $row['id'] . ')" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></a>';
                    } else {
                        echo '<span class="text-muted small">Hanya lihat</span>';
                    }
                    echo '</div></td></tr>';
                }
            }
            ?>
        </tbody>
    </table>
</div>

<?php
// Membuat query string untuk tombol unduh Excel
$params = http_build_query([
    'cari' => $cari,
    'region' => $region,
    'jenis' => $jenis,
    'fakultas' => $fakultas,
    'tanggal' => $tanggal,
    'ket' => $ket,
    'tahun' => $tahun
]);
?>
<div class="d-flex justify-content-end">
    <a href="load/export.php?<?= $params ?>" class="btn btn-outline-success">
        <i class="fa-solid fa-file-excel me-1"></i> Unduh Excel
    </a>
</div>