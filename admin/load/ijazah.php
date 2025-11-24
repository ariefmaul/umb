<h2 class="mt-3 mb-2 fw-semibold text-success">📄 Halaman Ijazah</h2>
<hr class="mb-3">

<div class="row mb-3 g-2 align-items-center">
    <!-- Pencarian -->
    <div class="col-lg-3 col-md-6 d-flex align-items-center">
        <input type="text" class="form-control me-2" onkeyup="ijazah()" id="cari1"
            placeholder="🔍 Cari Nama Mahasiswa...">
        <select name="cari2" id="cari2" class="form-select" onchange="ijazah()">
            <option value="">Pilih Fakultas</option>
            <?php
            include('../koneksi.php');
            $coba = $conn->query("SELECT * FROM fakultas");
            while ($data = $coba->fetch_array()) {
                echo '<option value="' . $data['nama'] . '">' . $data['nama'] . '</option>';
            }
            ?>
        </select>
    </div>
    <div class="col-lg-2 col-md-6">
        <select name="" id="tanggal1" class="form-select" onchange="ijazah()">
            <option value="">Tanggal</option>
            <?php
            $tahun_query = mysqli_query($conn, "SELECT DISTINCT YEAR(tanggal_lulus) as tahun FROM mahasiswa ORDER BY tahun DESC");
            while ($row = mysqli_fetch_assoc($tahun_query)) {
                $selected = ($row['tahun'] == $year) ? 'selected' : '';
                echo "<option value='{$row['tahun']}' $selected>{$row['tahun']}</option>";
            }
            ?>
        </select>
    </div>
    <!-- Tombol Download Format -->
    <div class="col-lg-2 col-md-6">
        <a href="load/format.xlsx" download class="btn btn-success w-100">
            <i class="fa-solid fa-download"></i> Format Excel
        </a>
    </div>


    <!-- Form Import -->
    <div class="col-lg-5 col-md-12">
        <form method="POST" enctype="multipart/form-data" action="proses/import_ijazah.php"
            class="d-flex align-items-center">
            <label class="me-2 mb-0 fw-semibold">Import:</label>
            <input type="file" name="file" accept=".xls,.xlsx" class="form-control me-2" required>

            <button type="submit" name="import" class="btn  btn-primary">
                <i class="fa-solid fa-upload"></i>
            </button>
        </form>
    </div>
</div>
<?php
// Tombol Cetak Semua
$cek_belum_cetak = $conn->query("SELECT COUNT(*) as total FROM mahasiswa WHERE status = 0");
$total_belum = $cek_belum_cetak->fetch_assoc()['total'];

if ($total_belum > 0) {
    echo '<div class="text-end mt-3 col">
            <a href="print_semua.php" target="_blank" class="btn btn-success">
                <i class="fa-solid fa-print"></i> Cetak Semua Ijazah (' . $total_belum . ')
            </a>
        </div>';
} ?>

<!-- Konten Tabel Ijazah -->
<div id="konten_ijazah" class="mt-3"></div>