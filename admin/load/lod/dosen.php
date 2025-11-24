<div class="card shadow-sm border-0 mt-4">
    <div class="card-header fw-semibold" style="background-color: #0F7A66; color: white;">
        📋 Daftar Dosen
    </div>
    <div class="table-responsive">
        <table class="table table-bordered mb-0">
            <thead class="text-center align-middle" style="background-color: #FFF8F6;">
                <tr>
                    <th style="width: 5%;">No</th>
                    <th>Nama Lengkap</th>
                    <th>NIPT</th>
                    <th style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-center align-middle" style="background-color: #FCFCFC;">
                <?php
                include("../../../koneksi.php");
                $cari = isset($_POST['cari']) ? $_POST['cari'] : '';
                $selek = $conn->query("SELECT * FROM pegawai WHERE nama LIKE '%$cari%' ORDER BY nama ASC");
                $no = 1;
                if ($selek->num_rows < 1) {
                    echo '<tr><td class="text-danger text-center" colspan="4">Data tidak ditemukan</td></tr>';
                } else {
                    while ($row = $selek->fetch_array()) {
                        $id = $row['id_pegawai'];
                        $par = "'" . $row['id_pegawai'] . "','" . $row['nama'] . "','" . $row['nomor'] . "'";
                        echo '
                            <tr>
                                <td>' . $no++ . '</td>
                                <td>' . htmlspecialchars($row['nama']) . '</td>
                                <td>' . htmlspecialchars($row['nomor']) . '</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-sm" style="background-color: #FFCD30; color: #1D1616;" title="Edit" onclick="edit_dosen(' . $par . ')">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <button class="btn btn-sm" style="background-color: #FF4E4E; color: white;" title="Hapus" onclick="hapus_dosen(' . $par . ')">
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