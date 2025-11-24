<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-header fw-semibold" style="background-color: #0F7A66; color: white;">
            📘 Daftar Fakultas
        </div>
        <div class="table-responsive">
            <table class="table table-bordered shadow-sm rounded">
                <thead class="text-center" style="background-color: #0F7A66; color: white;">
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th>Fakultas</th>
                        <th>Dekan</th>
                        <th style="width: 15%;">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-center align-middle">
                    <?php
                    include("../../../koneksi.php");
                    $cari = isset($_POST['cari']) ? $_POST['cari'] : '';
                    $selek = $conn->query("SELECT f.id_dekan, f.id_fakultas AS id, f.id_fakultas, f.nama, f.nomor, f.terakreditasi, d.nama AS dekan FROM fakultas f INNER JOIN pegawai d ON f.id_dekan = d.id_pegawai WHERE f.nama LIKE '%$cari%' ORDER BY f.id_fakultas DESC");
                    $no = 1;

                    if ($selek->num_rows < 1) {
                        echo '<tr><td class="text-danger text-center" colspan="4">Data tidak ditemukan</td></tr>';
                    } else {
                        while ($row = $selek->fetch_array()) {
                            $id = $row['id'];
                            $par = "'" . $row['id'] . "','" . $row['nama'] . "','" . $row['id_dekan'] . "'";
                            echo '
                <tr>
                    <td>' . $no++ . '</td>
                    <td>' . htmlspecialchars($row['nama']) . '</td>
                    <td>' . htmlspecialchars($row['dekan']) . '</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <button class="btn btn-sm" style="background-color: #FFCD30; color: #1D1616;" onclick="edit_fakultas(' . $par . ')" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <button class="btn btn-sm" style="background-color: #FF4E4E; color: white;" onclick="hapus_fakultas(' . $par . ')" title="Hapus">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>';
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>