<?php
session_start();
if (isset($_SESSION['login']) && $_SESSION['login'] == false) {
    header("Location: login.php");
    exit();
}
include("../koneksi.php");
?>
<table id="tabelMahasiswa" class="min-w-full text-sm text-left border border-gray-200">
    <thead class="bg-blue-100 text-gray-700">
        <tr>
            <th class="px-4 py-3">NIK</th>
            <th class="px-4 py-3">Nama</th>
            <th class="px-4 py-3">NIM</th>
            <th class="px-4 py-3">Tempat Lahir</th>
            <th class="px-4 py-3">Tanggal Lahir</th>
            <th class="px-4 py-3">Fakultas</th>
            <th class="px-4 py-3">Prodi</th>

            <th class="px-4 py-3 text-center" colspan="">Aksi</th>
            <th class="px-4 py-3 text-center">Transkrip</th>
        </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200">
        <?php
        $fakultasnya = $_SESSION['id'];
        $cari = $_POST['cari'] ?? '';
        $fakultas = $_POST['fakultas'] ?? '';
        $prodi = $_POST['prodi'] ?? '';

        if ($_SESSION['tipe'] == 'Dekan') {
            $ambil = $conn->query("SELECT * FROM mahasiswa WHERE (nama_lengkap LIKE '%$cari%' OR nim LIKE '%$cari%' OR nik LIKE '%$cari%') AND (fakultas LIKE '%$fakultasnya%' AND program_studi LIKE '%$prodi%') ORDER BY id DESC");
        } else {
            $ambil = $conn->query("SELECT * FROM mahasiswa WHERE (nama_lengkap LIKE '%$cari%' OR nim LIKE '%$cari%' OR nik LIKE '%$cari%') AND (fakultas LIKE '%$fakultas%' AND program_studi LIKE '%$prodi%') ORDER BY id DESC");
        }

        if ($ambil->num_rows < 1) {
            echo '<tr><td colspan="9" class="text-center text-danger">Tidak ada data ditemukan.</td></tr>';
        } else {


            while ($zah = $ambil->fetch_array()) {

                echo '
                <tr class="hover:bg-gray-50 transition">
                <td class="px-4 py-3">' . $zah['nik'] . '</td>
                <td class="px-4 py-3">' . $zah['nama_lengkap'] . '</td>
                <td class="px-4 py-3">' . $zah['nim'] . '</td>
                <td class="px-4 py-3">' . $zah['tempat_lahir'] . '</td>
                <td class="px-4 py-3">' . $zah['tanggal_lahir'] . '</td>
                <td class="px-4 py-3">' . $zah['fakultas'] . '</td>
                <td class="px-4 py-3">' . $zah['program_studi'] . '</td>
      
              
                <td class="px-4 py-3 text-center ">
                ';
                if ($_SESSION['id'] == 'Akademik') {
                    // # code...
                    if ($zah['status'] == '1') {
                        echo '<a href="print.php?id=' . $zah['id'] . '" target="_blank"
                  class="btn btn-sm btn-success"><i class="fa-solid fa-print"></i></a>';
                    } else {
                        echo '<a href="print.php?id=' . $zah['id'] . '" target="_blank"
                    class="btn btn-sm btn-danger"><i class="fa-solid fa-print"></i></a>';
                    }
                }
                echo '
                <button onclick="hapus_ijazah(' . $zah['id'] . ')" class="btn btn-sm btn-danger mt-1"><i class="fa-solid fa-trash"></i></button>
                
                </td>';
                $nimnya = $zah['nim'];
                $t = $conn->query("SELECT * FROM transkip WHERE nim = '$nimnya'");
                if ($t->num_rows > 1) {
                    echo '
     <td class="px-4 py-3 text-center"><a href="lihat_data.php?nim=' . $zah['nim'] . '"
                class="text-blue-600 hover:underline text-sm">Lihat</a></td>
                </tr>
    ';
                } else {
                    echo '
     <td class="px-4 py-3 text-center"><a href="lihat_data.php?nim=' . $zah['nim'] . '"
                class="text-red-600 hover:underline text-sm">Lihat</a></td>
                </tr>
                ';
                }
            }
        }
        ?>
    </tbody>

</table>