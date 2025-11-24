<?php
session_start();
include("../../koneksi.php");

$tahun = $_POST['tanggal'] ?? '';
$cari = $_POST['cari'] ?? '';
$tipe = $_SESSION['tipe'] ?? '';
$id = $_SESSION['id'] ?? '';
// echo $tahun;
$where = "(nama_lengkap LIKE '%$cari%' OR nim LIKE '%$cari%' OR nik LIKE '%$cari%')";

if (!empty($tahun)) {
    $where .= " AND YEAR(tanggal_lulus) = '" . intval($tahun) . "'";
}

if ($tipe == 'Dekan') {
    $where .= " AND fakultas LIKE '%$id%'";
}

$sql = "SELECT * FROM mahasiswa WHERE $where ORDER BY id";
$query = $conn->query($sql);



if ($query->num_rows < 1) {
    echo '<div class="text-center text-danger">Data tidak ditemukan.</div>';
} else {

    echo '<div class="table-responsive">';
    echo '<table class="table table-hover table-bordered">';
    echo '<thead class="table-light text-center align-middle">
            <tr>
               
                <th>NIK</th>
                <th>Nama Lengkap</th>
                <th>NIM</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Fakultas</th>
                <th>Program Studi</th>
                
                <th>Tanggal Lulus</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody class="text-center align-middle">';
    while ($row = $query->fetch_assoc()) {
        $status = $row['status'];
        echo '<tr>
            
            <td>' . htmlspecialchars($row['nik']) . '</td>
            <td>' . htmlspecialchars($row['nama_lengkap']) . '</td>
            <td>' . htmlspecialchars($row['nim']) . '</td>
            <td>' . htmlspecialchars($row['tempat_lahir']) . '</td>
            <td>' . htmlspecialchars($row['tanggal_lahir']) . '</td>
            <td>' . htmlspecialchars($row['fakultas']) . '</td>
            <td>' . htmlspecialchars($row['program_studi']) . '</td>
     
            <td>' . htmlspecialchars($row['tanggal_lulus']) . '</td>
            ';
        if ($status == 0) {
            echo '<td class="text-warning">Belum Cetak</td>';
        } else {
            echo '<td class="text-success">Sudah Cetak</td>';
        }

        echo '
            <td>';

        // Hanya Dekan yang bisa menghapus
        if ($tipe === 'Dekan') {
            echo '<div class="d-flex justify-content-center gap-2">
                    <button class="btn btn-sm btn-danger" onclick="hapus_ijazah(' . $row['id'] . ')">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                  </div>';
        } elseif ($id === 'Akademik') {
            echo '<div class="d-flex justify-content-center gap-2">
                    <button class="btn btn-sm btn-danger" onclick="hapus_ijazah(' . $row['id'] . ')">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                    <a class="btn btn-sm btn-primary" href="admin/print.php?id=' . $row['id'] . '" target="_blank"><i class="fa-solid fa-print"></i></a>
                  </div>
';
        }

        echo '</td></tr>';
    }
    echo '</tbody></table></div>';
}
