<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] == false) {
    header("Location: login.php");
    exit();
}
include("../koneksi.php");
?>
<table id="tabelMahasiswa" class="min-w-full text-sm text-left border border-gray-200">
    <thead class="bg-blue-100 text-gray-700">
        <tr>
            <th class="px-4 py-3">NIM</th>
            <th class="px-4 py-3">Nama</th>
            <th class="px-4 py-3">Prodi</th>
            <th class="px-4 py-3">Status FKPI</th>
            <th class="px-4 py-3 text-center">Aksi</th>
        </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200">
        <?php
        $fakultasnya = $_SESSION['id'];
        $cari = $_POST['cari'] ?? '';
        $fakultas = $_POST['fakultas'] ?? '';
        $prodi = $_POST['prodi'] ?? '';

        if ($_SESSION['tipe'] == 'Dekan') {
            $ambil = $conn->query("
                SELECT m.* 
                FROM mahasiswa m
                WHERE (m.nama_lengkap LIKE '%$cari%' OR m.nim LIKE '%$cari%' OR m.nik LIKE '%$cari%')
                  AND (m.fakultas LIKE '%$fakultasnya%' AND m.program_studi LIKE '%$prodi%')
                ORDER BY m.id DESC
            ");
        } else {
            $ambil = $conn->query("
                SELECT m.* 
                FROM mahasiswa m
                WHERE (m.nama_lengkap LIKE '%$cari%' OR m.nim LIKE '%$cari%' OR m.nik LIKE '%$cari%')
                  AND (m.fakultas LIKE '%$fakultas%' AND m.program_studi LIKE '%$prodi%')
                ORDER BY m.id DESC
            ");
        }

        if ($ambil->num_rows < 1) {
            echo '<tr><td colspan="5" class="text-center text-danger">Tidak ada data ditemukan.</td></tr>';
        } else {
            while ($zah = $ambil->fetch_array()) {
                // cek apakah mahasiswa ini sudah punya SKPI
                $cek_skpi = $conn->query("SELECT * FROM skpi WHERE mahasiswa_id = " . $zah['id']);
                $status_fkpi = ($cek_skpi->num_rows > 0) ? "<span class='text-green-600 font-semibold'>Sudah</span>" : "<span class='text-red-600 font-semibold'>Belum</span>";

                echo '
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3">' . $zah['id'] . '</td>
                    <td class="px-4 py-3">' . $zah['nama_lengkap'] . '</td>
                    <td class="px-4 py-3">' . $zah['program_studi'] . '</td>
                    <td class="px-4 py-3">' . $status_fkpi . '</td>
                    <td class="px-4 py-3 text-center">
                ';

                if ($_SESSION['id'] == 'Akademik') {
                    if ($cek_skpi->num_rows > 0) {
                        $skpi_row = $cek_skpi->fetch_assoc();
                        echo '
                            <a href="detail_skpi.php?id=' . $skpi_row['id'] . '" 
                               class="btn btn-sm btn-info"><i class="fa-solid fa-eye"></i> Lihat</a>
                            <a href="print_skpi.php?id=' . $zah['id'] . '" target="_blank"
                               class="btn btn-sm btn-success mt-1"><i class="fa-solid fa-print"></i> Cetak</a>
                            <button onclick="hapus_skpi(' . $skpi_row['id'] . ')" 
                               class="btn btn-sm btn-danger mt-1"><i class="fa-solid fa-trash"></i></button>
                        ';
                    } else {
                        echo '
                            <a href="buat_skpi.php?mahasiswa_id=' . $zah['id'] . '" 
                               class="btn btn-sm btn-primary"><i class="fa-solid fa-plus"></i> Buat</a>
                        ';
                    }
                }

                echo '</td></tr>';
            }
        }
        ?>
    </tbody>
</table>