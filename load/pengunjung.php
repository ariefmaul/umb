<?php include("koneksi.php"); ?>

<div class="container">
    <h2 class="mb-4">Data Pengunjung Perpustakaan</h2>

    <div class="row mb-3">
        <div class="col-md-3">
            <label for="searchInput" class="form-label">Cari Nama / NIM / NIPT</label>
            <input type="text" id="searchInput" class="form-control" placeholder="Ketik untuk mencari...">
        </div>
        <div class="col-md-3">
            <label for="filterStatus" class="form-label">Filter Status Pinjaman</label>
            <select id="filterStatus" class="form-select">
                <option value="">Semua</option>
                <option value="pinjam">Dipinjam</option>
                <option value="kembali">Dikembalikan</option>
            </select>
        </div>
        <div class="col-md-3">
            <label for="filterTujuan" class="form-label">Filter Tujuan</label>
            <select id="filterTujuan" class="form-select">
                <option value="">Semua</option>
                <option value="baca">Baca</option>
                <option value="pinjam">Pinjam</option>
                <option value="mengembalikan">Mengembalikan</option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <a href="load/export_pengunjung.php" class="btn btn-outline-success w-100">
                <i class="fa fa-download"></i> Unduh Excel
            </a>
        </div>
    </div>

    <?php
    $query = "
    SELECT 
        k.id AS kunjungan_id,
        k.nama,
        k.nim,
        k.nomor,
        k.prodi,
        k.status,
        k.tujuan,
        k.tanggal AS tanggal_kunjungan,

        p.buku,
        p.tanggal_pinjam,
        p.tanggal_kembali,
        p.status_pinjam

    FROM kunjungan k
    LEFT JOIN peminjaman p ON k.nim = p.nim AND DATE(k.tanggal) = DATE(p.tanggal_pinjam)
    ORDER BY k.tanggal DESC
";

    $result = $conn->query($query);
    ?>

    <div class="table-responsive">
        <table id="tabelPengunjung" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIM/NIPT</th>
                    <th>No HP</th>
                    <th>Prodi</th>
                    <th>Status</th>
                    <th>Tujuan</th>
                    <th>Buku</th>
                    <th>Tgl Kunjungan</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status Pinjam</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                while ($row = $result->fetch_assoc()): ?>
                    <tr data-status="<?= $row['status_pinjam'] ?>" data-tujuan="<?= strtolower($row['tujuan']) ?>">
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['nim']) ?></td>
                        <td><?= htmlspecialchars($row['nomor']) ?></td>
                        <td><?= htmlspecialchars($row['prodi']) ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                        <td><?= ucfirst(htmlspecialchars($row['tujuan'])) ?></td>
                        <td><?= $row['buku'] ?? '-' ?></td>
                        <td><?= $row['tanggal_kunjungan'] ?? '-' ?></td>
                        <td><?= $row['tanggal_pinjam'] ?? '-' ?></td>
                        <td><?= $row['tanggal_kembali'] ?? '-' ?></td>
                        <td><?= $row['status_pinjam'] ?? '-' ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- JS Filter -->
<script>
    const searchInput = document.getElementById('searchInput');
    const filterStatus = document.getElementById('filterStatus');
    const filterTujuan = document.getElementById('filterTujuan');
    const rows = document.querySelectorAll('#tabelPengunjung tbody tr');

    searchInput.addEventListener('keyup', filterTable);
    filterStatus.addEventListener('change', filterTable);
    filterTujuan.addEventListener('change', filterTable);

    function filterTable() {
        const searchValue = searchInput.value.toLowerCase();
        const selectedStatus = filterStatus.value;
        const selectedTujuan = filterTujuan.value;

        rows.forEach(row => {
            const nama = row.cells[1].textContent.toLowerCase();
            const nim = row.cells[2].textContent.toLowerCase();
            const rowStatus = row.getAttribute('data-status') || '';
            const rowTujuan = row.getAttribute('data-tujuan') || '';

            const cocokCari = nama.includes(searchValue) || nim.includes(searchValue);
            const cocokStatus = !selectedStatus || rowStatus === selectedStatus;
            const cocokTujuan = !selectedTujuan || rowTujuan === selectedTujuan;

            row.style.display = (cocokCari && cocokStatus && cocokTujuan) ? '' : 'none';
        });
    }
</script>