<div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-light text-center">
            <tr>
                <th>No</th>
                <th>File</th>
                <th>Nomor Surat</th>
                <th>Tanggal</th>
                <th>Jenis Surat</th>
                <th>Kategori</th>
                <th>Perihal</th>
                <th>Disposisi</th>
                <th>Unit Tindak</th>
                <th>Tanggal Tindak Lanjut</th>
                <th>Status</th>
                <th>Alasan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            session_start();
            $id = $_SESSION['id'];
            include("../../koneksi.php");

            $cari = $_POST['cari'] ?? '';
            $kategori = $_POST['kategori'] ?? '';

            $sql = "SELECT * FROM surat";
            $where = [];

            if ($id !== 'Sekretaris') {
                $where[] = "id_upload = '$id'";
            }

            if (!empty($cari)) {
                $where[] = "(filename LIKE '%$cari%' OR nomor LIKE '%$cari%')";
            }

            if (!empty($kategori)) {
                $where[] = "ketegori LIKE '%$kategori%'";
            }

            if (!empty($where)) {
                $sql .= " WHERE " . implode(" AND ", $where);
            }

            $sql .= " ORDER BY tanggal DESC";

            $coba = $conn->query($sql);

            if ($coba->num_rows < 1) {
                echo '<tr><td colspan="13" class="text-danger text-center">Data Tidak ditemukan</td></tr>';
            }

            $no = 1;
            while ($data = $coba->fetch_array()) {
                echo '
                <tr>
                    <td class="text-center">' . $no++ . '</td>';
                echo '<td>';
                echo '<a href="uploads/' . rawurlencode($data['filename']) . '" target="_blank" class="text-decoration-none d-flex align-items-center justify-content-center gap-2" title="Klik untuk membuka">';
                echo '<i class="fa-regular fa-file-pdf text-danger fa-lg"></i>';
                echo '<span style="max-width: 160px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">' . htmlspecialchars($data['filename']) . '</span>';
                echo '</a>';
                echo '</td>';
                echo '                    <td>' . htmlspecialchars($data['nomor']) . '</td>
                    <td>' . htmlspecialchars($data['tanggal']) . '</td>
                    <td>' . htmlspecialchars($data['jenis']) . '</td>';

                // Kategori ikon
                if ($data['ketegori'] == 'Keluar') {
                    echo '<td><i class="text-success fa-solid fa-paper-plane me-1"></i> Surat ' . htmlspecialchars($data['ketegori']) . '</td>';
                } else {
                    echo '<td><i class="fas fa-envelope-open-text text-success me-1"></i> Surat ' . htmlspecialchars($data['ketegori']) . '</td>';
                }

                echo '
                    <td>' . htmlspecialchars($data['prihal']) . '</td>
                    <td>' . htmlspecialchars($data['disposisi']) . '</td>
                    <td>' . htmlspecialchars($data['unit']) . '</td>
                    <td>' . htmlspecialchars($data['tanggal_tindak']) . '</td>
                    <td>' . htmlspecialchars($data['status']) . '</td>
                    <td>' . htmlspecialchars($data['alasan']) . '</td>
                    <td class="text-center">
                        <a href="load/download.php?file=' . urlencode($data['filename']) . '" class="btn btn-sm btn-primary me-1" title="Download"><i class="fa-solid fa-download"></i></a>
                        <button class="btn btn-sm btn-danger" onclick="hapus_data(' . $data['id'] . ')" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                    </td>
                </tr>';
            }
            ?>
        </tbody>
    </table>
</div>