<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-header fw-semibold" style="background-color: #0F7A66; color: white;">
            <i class="fa-solid fa-users"></i> Daftar User
        </div>
        <div class="table-responsive">
            <table class="table table-bordered shadow-sm rounded">
                <thead class="text-center" style="background-color: #0F7A66; color: white;">
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Level</th>
                        <th>Username</th>
                        <th style="width: 15%;">Aksi</th>
                    </tr>
                </thead>
                <tbody class="align-middle text-center" style="background-color: #FCFCFC;">
                    <?php
                    include("../../../koneksi.php");
                    $cari = isset($_POST['cari']) ? $_POST['cari'] : '';
                    $selek = $conn->query("SELECT * FROM users WHERE nama LIKE '%$cari%' OR username LIKE '%$cari%' ORDER BY id DESC");
                    $no = 1;

                    if ($selek->num_rows < 1) {
                        echo '<tr><td class="text-danger text-center" colspan="6">Data tidak ditemukan</td></tr>';
                    } else {
                        while ($row = $selek->fetch_array()) {
                            $par = "'" . $row['id'] . "','" . $row['username'] . "','" . $row['nama'] . "','" . $row['jabatan'] . "','" . $row['level'] . "'";
                            echo '
                <tr>
                    <td>' . $no++ . '</td>
                    <td>' . htmlspecialchars($row['nama']) . '</td>
                    <td>' . htmlspecialchars($row['jabatan']) . '</td>
                    <td>' . htmlspecialchars($row['level']) . '</td>
                    <td>' . htmlspecialchars($row['username']) . '</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <button class="btn btn-sm" style="background-color: #FFCD30; color: #1D1616;" title="Edit" onclick="edit(' . $par . ')">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <button class="btn btn-sm" style="background-color: #FF4E4E; color: white;" title="Hapus" onclick="hapus(' . $row['id'] . ')">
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