<?php include("koneksi.php"); ?>

<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<div class="container mt-4">
    <h3>Manajemen Buku</h3>

    <!-- Form Tambah Buku -->
    <form id="formTambahBuku" class="row g-3">
        <div class="col-md-2">
            <input type="text" name="kode_buku" class="form-control" placeholder="Kode Buku" required>
        </div>
        <div class="col-md-2">
            <input type="text" name="judul" class="form-control" placeholder="Judul" required>
        </div>
        <div class="col-md-2">
            <input type="text" name="penulis" class="form-control" placeholder="Penulis" required>
        </div>
        <div class="col-md-2">
            <input type="text" name="penerbit" class="form-control" placeholder="Penerbit">
        </div>
        <div class="col-md-1">
            <input type="number" name="tahun" class="form-control" placeholder="Tahun">
        </div>
        <div class="col-md-1">
            <input type="number" name="stok" class="form-control" placeholder="Stok" required>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Tambah</button>
        </div>
    </form>

    <!-- Form Import Excel dan Export -->
    <form class="row g-2 mt-3" id="formImportExcel" enctype="multipart/form-data">
        <div class="col-md-3">
            <input type="file" name="file_excel" class="form-control" accept=".xlsx" required>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-success w-100">Import Excel</button>
        </div>
        <div class="col-md-3">
            <a href="load/format_buku.xlsx" class="btn btn-outline-secondary w-100" download>
                <i class="fa fa-download"></i> Download Format
            </a>
        </div>
        <div class="col-md-2">
            <a href="export/export_buku.php" class="btn btn-info w-100">
                <i class="fa fa-file-excel"></i> Unduh Data
            </a>
        </div>
    </form>

    <!-- Tabel Buku -->
    <div class="table-responsive mt-4">
        <table class="table table-bordered text-center">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $buku = $conn->query("SELECT * FROM buku ORDER BY id DESC");
                while ($row = $buku->fetch_assoc()):
                ?>
                <tr data-id="<?= $row['id'] ?>">
                    <td><input type="text" class="form-control kode_buku" value="<?= $row['kode_buku'] ?>"></td>
                    <td><input type="text" class="form-control judul" value="<?= $row['judul'] ?>"></td>
                    <td><input type="text" class="form-control penulis" value="<?= $row['penulis'] ?>"></td>
                    <td><input type="text" class="form-control penerbit" value="<?= $row['penerbit'] ?>"></td>
                    <td><input type="number" class="form-control tahun" value="<?= $row['tahun'] ?>"></td>
                    <td><input type="number" class="form-control stok" value="<?= $row['stok'] ?>"></td>
                    <td>
                        <button class="btn btn-warning btn-sm btn-update">Update</button>
                        <button class="btn btn-danger btn-sm btn-hapus">Hapus</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
$(function() {
    $('#formTambahBuku').on('submit', function(e) {
        e.preventDefault();
        $.post('proses/buku.php', $(this).serialize() + '&aksi=tambah', function(res) {
            Swal.fire('Sukses', 'Buku berhasil ditambahkan', 'success').then(() => location
                .reload());
        });
    });

    $('#formImportExcel').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        formData.append('aksi', 'import');
        $.ajax({
            url: 'proses/buku.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function() {
                Swal.fire('Berhasil', 'Import selesai', 'success').then(() => location
                    .reload());
            }
        });
    });

    $('.btn-update').on('click', function() {
        const row = $(this).closest('tr');
        const data = {
            aksi: 'update',
            id: row.data('id'),
            kode_buku: row.find('.kode_buku').val(),
            judul: row.find('.judul').val(),
            penulis: row.find('.penulis').val(),
            penerbit: row.find('.penerbit').val(),
            tahun: row.find('.tahun').val(),
            stok: row.find('.stok').val()
        };
        $.post('proses/buku.php', data, function() {
            Swal.fire('Berhasil', 'Data buku diperbarui', 'success');
        });
    });

    $('.btn-hapus').on('click', function() {
        const row = $(this).closest('tr');
        const id = row.data('id');
        Swal.fire({
            title: 'Yakin ingin hapus?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Hapus'
        }).then(result => {
            if (result.isConfirmed) {
                $.post('proses/buku.php', {
                    aksi: 'hapus',
                    id
                }, function() {
                    Swal.fire('Dihapus', 'Data buku dihapus', 'success').then(() =>
                        location.reload());
                });
            }
        });
    });
});
</script>