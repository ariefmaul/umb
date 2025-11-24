<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-header fw-semibold" style="background-color: #0F7A66; color: white;">
            📘 Daftar Divisi
        </div>
        <div class="table-responsive">
            <table class="table table-bordered shadow-sm rounded">
                <thead class="text-center" style="background-color: #0F7A66; color: white;">
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th>Divisi</th>
                        <th style="width: 20%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include("../../../koneksi.php");
                    $cari = isset($_POST['cari']) ? $_POST['cari'] : '';
                    $sql = "SELECT * FROM divisi WHERE nama LIKE '%$cari%'";
                    $query = mysqli_query($conn, $sql);
                    $no = 1;
                    while ($row = $query->fetch_array()) {
                        $par = "'" . $row['id_divisi'] . "','" . $row['nama'] . "'";
                        echo '
                    <tr>
                        <td>' . $no++ . '</td>
                        <td class="text-start ps-3">' . htmlspecialchars($row['nama']) . '</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-sm" style="background-color: #FFCD30;" onclick="edit_divisi(' . $par . ')" title="Edit">
                                    <i class="fa-solid fa-pen text-dark"></i>
                                </button>
                                <button class="btn btn-sm" style="background-color: #FF4E4E; color: white;" onclick="hapus_divisi(' . $par . ')" title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    ';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>