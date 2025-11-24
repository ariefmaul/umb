<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-header fw-semibold" style="background-color: #0F7A66; color: white;">
            📘 Daftar Program Studi
        </div>
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead style="background-color: #FFF8F6;" class="text-center align-middle">
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th>Prodi</th>
                        <th>Fakultas</th>
                        <th>Akreditasi</th>
                        <th>No Akreditasi</th>
                        <th>Jenis Gelar</th>
                        <th>Gelar</th>
                        <th>Keterangan Gelar</th>
                        <th style="width: 12%;">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-center align-middle" style="background-color: #FCFCFC;">
                    <?php
                    include("../../../koneksi.php");
                    $cari = isset($_POST['cari']) ? $_POST['cari'] : '';
                    $sql = "SELECT * FROM prodi WHERE nama LIKE '%$cari%'";
                    $query = mysqli_query($conn, $sql);
                    $no = 1;
                    while ($row = $query->fetch_array()) {
                        $par = "'" . $row['id_prodi'] . "','" . $row['nama'] . "','" . $row['fakultas'] . "','" . $row['akreditasi'] . "','" . $row['nomor'] . "','" . $row['jenis'] . "','" . $row['gelar'] . "','" . $row['keterangan'] . "'";
                        echo '
                        <tr>
                            <td>' . $no++ . '</td>
                            <td>' . htmlspecialchars($row['nama']) . '</td>
                            <td>' . htmlspecialchars($row['fakultas']) . '</td>
                            <td>' . htmlspecialchars($row['akreditasi']) . '</td>
                            <td>' . htmlspecialchars($row['nomor']) . '</td>
                            <td>' . htmlspecialchars($row['jenis']) . '</td>
                            <td>' . htmlspecialchars($row['gelar']) . '</td>
                            <td>' . htmlspecialchars($row['keterangan']) . '</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn btn-sm" style="background-color: #FFCD30; color: #1D1616;" onclick="edit_prodi(' . $par . ')" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <button class="btn btn-sm" style="background-color: #FF4E4E; color: white;" onclick="hapus_prodi(' . $par . ')" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>