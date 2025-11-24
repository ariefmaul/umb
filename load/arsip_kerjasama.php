<link href="https://fonts.googleapis.com/css2?family=Istok+Web&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.0/dist/sweetalert2.min.css">

<style>
    .upload-btn {
        padding: 12px;
        background-color: #00A635;
        color: white;
        font-size: 16px;
        border-radius: 10px;
        cursor: pointer;
        border: none;
        width: 200px;
        position: relative;
    }

    .upload-btn:hover {
        background-color: #0F7A66;
    }

    .icon-btn-upload {
        padding-right: 10px;
    }

    .filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        padding-top: 10px;
        margin-top: 20px;
    }

    .filter-button {
        padding: 8px 15px;
        background-color: #FCFCFC;
        box-sizing: 1px #1D1616;
        border-radius: 10px;
        cursor: pointer;
        font-size: 14px;
        transition: all 0.3s;
    }

    .filter-button.active {
        border: none;
    }

    .filter-button:hover {
        background-color: #e0e0e0;
    }

    .filter-button.active {
        background-color: #e0e0e0;
        font-weight: 500;
    }

    .date-filter {
        display: inline-block;
        cursor: pointer;
        padding: 6px 12px;
        border: 2px solid #1D1616;
        border-radius: 6px;
        background-color: white;
        color: #333;
        transition: all 0.3s;
        height: 40px;
        /* Samakan dengan tombol lainnya */
    }

    .date-filter:hover {
        background-color: #e0e0e0;
    }

    .date-filter input[type="date"] {
        border: none;
        background: transparent;
        outline: none;
        color: inherit;
        width: 100%;
        height: 100%;
        font-size: 14px;
        padding: 0;
        margin: 0;
        appearance: none;
        /* Hilangkan gaya bawaan browser */
    }



    table {
        width: 100%;
        border-collapse: collapse;
        font-family: sans-serif;
        font-size: 14px;
        margin-top: 28px auto;
    }

    th,
    td {
        border: 1px solid #ccc;
        padding: 8px 12px;
        text-align: center;
    }

    th {
        background-color: #FFF8F6;



    }



    .filter-wrapper .dropdown-menu {
        font-size: 14px;
    }

    .filter-wrapper .dropdown-menu a {
        cursor: pointer;
    }

    .filter-wrapper .dropdown-toggle::after {
        margin-left: 8px;
    }

    .hover-dropdown:hover .dropdown-menu {
        display: block;
        margin-top: 0;
        /* hindari flicker */
    }

    .dropdown-menu {
        transition: none !important;
        border-radius: 10px;
    }




    /* .pdf-box {
      display: inline-flex;
      align-items: center;
      border: 2px solid #ccc;
      border-radius: 12px;
      padding: 6px 12px;
      font-size: 14px;
      font-weight: 500;
    }

    .pdf-box i {
      color: red;
      margin-right: 8px;
      font-size: 18px;
    }

    .pdf-box span {
      color: #000;
    } */
</style>


<h2>Arsip Kerjasama</h2>


<div style="display: flex; align-items: center; justify-content: center;" class="row me-3">
    <div class=" col-lg-2 col-sm-4 mb-2">
        <input type="text" id="cari" class="form-control" onkeyup="kerjasama()" placeholder="Cari Surat" />
    </div>
    <!-- <div class="filter-bar mt-0"> -->
    <div class="dropdown hover-dropdown col-lg-2 col-sm-4 mb-2">
        <input type="hidden" id="ket" value="<?= $_GET['ket'] ?? '' ?>">
        <select name="" id="cregion" class="form-select" onchange="kerjasama()">
            <option value="">Region</option>
            <option value="Internasional">Internasional</option>
            <option value="Nasional">Nasional</option>
            <option value="Lokal">Lokal</option>
            <option value="Lainnya">Lainnya</option>
        </select>

    </div>
    <div class="dropdown hover-dropdown col-lg-2 col-sm-4 mb-2">
        <select name="" id="cjenis" class="form-select" onchange="kerjasama()">
            <option value="">Jenis Kerjasama</option>
            <?php
            include("koneksi.php");

            $pilih = $conn->query("SELECT * FROM categories");
            while ($row = $pilih->fetch_array()) {
                echo '<option value="' . $row['name'] . '">' . $row['name'] . '</option>';
            }
            ?>
        </select>
    </div>
    <div class="dropdown hover-dropdown col-lg-2 col-sm-4 mb-2">
        <select name="tahun" id="tahun" class="form-select" onchange="kerjasama()">
            <option value="">Tahun</option>
            <?php
            $tahun_query = mysqli_query($conn, "SELECT DISTINCT YEAR(tanggal_ttd) as tahun FROM documents ORDER BY tahun DESC");
            while ($row = mysqli_fetch_assoc($tahun_query)) {
                $selected = ($row['tahun'] == $year) ? 'selected' : '';
                echo "<option value='{$row['tahun']}' $selected>{$row['tahun']}</option>";
            }
            ?>
        </select>
    </div>

    <div class="dropdown hover-dropdown col-lg-2 col-sm-4 mb-2">

        <input type="date" id="ctanggal" class="form-control" onchange="kerjasama()">
    </div>
    <?php
    if ($_SESSION['id'] == 'Sekretaris') {
        echo '<div class="dropdown hover-dropdown col-lg-2 col-sm-4 mb-2">

         <select class="form-select" name="" id="status" onchange="kerjasama()">
        <option value="">Status</option>
        <option value="1">Terupload</option>
        <option value="0">Belum Upload</option>
         </select>
    </div>';
    }
    ?>
    <!-- </div> -->
    <!-- Tombol Upload Dokumen -->
    <div class="dropdown hover-dropdown col-lg-6 col-sm-4 mb-2">
        <button type="button" class="btn col-12 btn-outline-primary" onclick="tambah_kerjasama()"><i
                class="fa-solid fa-arrow-up-from-bracket icon-btn-upload"></i>
            Upload
        </button>
    </div>

</div>
<!-- Modal -->
<div class="modal fade" id="kerjasama" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <!-- Header -->
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title w-100 text-center fw-bold" id="staticBackdropLabel">TAMBAH KERJASAMA</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <form id="formTambahKerjasama" enctype="multipart/form-data">
                    <div class="row g-3">
                        <!-- KIRI -->
                        <div class="col-md-6">
                            <label for="region" class="form-label">Region</label>
                            <select id="region" name="region" class="form-select">
                                <option disabled selected hidden>Pilih Region</option>
                                <option value="Internasional">Internasional</option>
                                <option value="Nasional">Nasional</option>
                                <option value="Lokal">Lokal</option>
                            </select>

                            <label for="bidang" class="form-label mt-3">Bidang</label>
                            <select id="bidang" name="bidang" class="form-select">
                                <option disabled selected hidden>Pilih Bidang</option>
                                <option value="Akademik">Akademik</option>
                                <option value="Non Akademik">Non Akademik</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>

                            <label for="noKerjaSama" class="form-label mt-3">No. Kerja Sama</label>
                            <input type="text" id="noKerjaSama" name="noKerjaSama" class="form-control"
                                placeholder="Contoh: 123/SPK/2025">

                            <label for="jenisKerjaSama" class="form-label mt-3">Jenis Kerja Sama</label>
                            <select id="jenisKerjaSama" name="jenisKerjaSama" class="form-select"
                                onchange="handleJenisChange()">
                                <option disabled selected hidden>Pilih Jenis Kerja Sama</option>
                                <?php
                                $query = "SELECT * FROM categories";
                                $result = mysqli_query($conn, $query);
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo '<option value="' . $row['name'] . '">' . $row['name'] . '</option>';
                                }
                                ?>
                            </select>

                            <!-- DITAMPILKAN DINAMIS -->

                            <div id="fakultasGroup" class="d-none mt-3">
                                <label for="fakultas" class="form-label">Fakultas/Unit</label>
                                <select id="fakultas" name="fakultas" class="form-select">
                                    <option disabled selected hidden value="">Pilih Fakultas/Unit</option>
                                    <?php
                                    $result = mysqli_query($conn, "SELECT * FROM fakultas");
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo '<option value="' . $row['nama'] . '">' . htmlspecialchars($row['nama']) . '</option>';
                                    }
                                    $divisi = mysqli_query($conn, "SELECT * FROM divisi");
                                    while ($row = mysqli_fetch_assoc($divisi)) {
                                        echo '<option value="' . $row['nama'] . '">' . htmlspecialchars($row['nama']) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div id="prodiGroup" class="d-none mt-3">
                                <label for="prodi" class="form-label">Prodi</label>
                                <select id="prodi" name="prodi" class="form-select">
                                    <option disabled selected hidden value="">Pilih Prodi</option>
                                    <?php
                                    $result = mysqli_query($conn, "SELECT * FROM prodi");
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo '<option value="' . $row['nama'] . '">' . htmlspecialchars($row['nama']) . '</option>';
                                    }
                                    ?>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div id="prodiLainnyaGroup" class="d-none mt-3">
                                <input type="text" id="prodiLainnya" name="prodiLainnya" class="form-control"
                                    placeholder="Masukkan nama prodi lainnya">
                            </div>
                            <div id="dasar_kerjasama" class="d-none mt-3">
                                <label for="dasar" class="form-label">Dasar Kerjasama</label>
                                <input type="text" id="dasar" name="dasar" class="form-control"
                                    placeholder="Dasar hukum atau nota kesepahaman">
                            </div>
                        </div>

                        <!-- KANAN -->
                        <div class="col-md-6">




                            <label for="pihak_2" class="form-label">Pihak Ke-2</label>
                            <input type="text" id="pihak_2" name="pihak_2" class="form-control"
                                placeholder="Pihak kedua dalam kerja sama">
                            <label for="pihak_2" class="form-label mt-3">Alamat Mitra</label>
                            <input type="text" id="alamat" name="alamat" class="form-control"
                                placeholder="Alamat Mitra">
                            <div class="row mt-3">
                                <div class="col-6">
                                    <label for="pihak_2" class="form-label">Penandatangan Pihak 2</label>
                                    <input type="text" id="penanda_2" name="penanda_2" class="form-control"
                                        placeholder="Penandatangan atau Pejabat yang menanda">
                                </div>
                                <div class="col-6">
                                    <label for="pihak_2" class="form-label">Jabatan Pihak 2</label>
                                    <input type="text" id="jabatan_2" name="jabatan_2" class="form-control"
                                        placeholder="Jabatan Penanda">
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-6">
                                    <label for="pihak_2" class="form-label">Penandatangan Pihak 1</label>
                                    <input type="text" id="penanda_1" name="penanda_1" class="form-control"
                                        placeholder="Penandatangan atau Pejabat yang menanda">
                                </div>
                                <div class="col-6">
                                    <label for="pihak_2" class="form-label">Jabatan Pihak 1</label>
                                    <select name="jabatan_1" id="jabatan_1" class="form-select">
                                        <option value="">Jabatan Pihak 1</option>
                                        <option value="Rektor">Rektor</option>
                                        <option value="Dekan Fakultas">Dekan Fakultas</option>
                                        <option value="Kepala BIRO">Kepala BIRO</option>
                                        <option value="Kepala Lembaga">Kepala Lembaga</option>
                                        <option value="KAPRODI">KAPRODI</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                </div>
                            </div>
                            <label for="substansi" class="form-label mt-3">Substansi</label>
                            <input type="text" id="substansi" name="subtansi" class="form-control"
                                placeholder="Isi pokok kerja sama">
                            <div class="row">
                                <div class="col-6">
                                    <label for="tanggal_ttd" class="form-label mt-3">Tanggal Tanda Tangan</label>
                                    <input type="date" id="tanggal_ttd" name="tanggal_ttd" class="form-control">

                                </div>
                                <div class="col-6">

                                    <label for="tanggalAkhir" class="form-label mt-3">Tanggal Berakhir</label>
                                    <input type="date" id="tanggalAkhir" name="tanggal_berakhir" class="form-control">

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- FILE DAN SIMPAN -->
                    <div class="mt-4">
                        <label for="customFileInput" class="form-label">Upload Dokumen</label>
                        <input type="file" id="customFileInput" name="file" class="form-control"
                            accept=".pdf,.docx,.xlsx,.jpeg,.png">
                    </div>

                    <button type="submit" class="btn btn-success w-100 mt-3">
                        <i class="bi bi-check-circle"></i> Simpan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>







<br>
<!-- Table -->


<!-- Data Palsu -->
<div id="kontent" class="me-3"></div>

<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <!-- Header -->
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title w-100 text-center fw-bold" id="modalEditLabel">EDIT KERJASAMA</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <form id="formEditKerjasama" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="editId">
                    <div class="row g-3">
                        <!-- KIRI -->
                        <div class="col-md-6">
                            <label for="editRegion" class="form-label">Region</label>

                            <select name="region" id="editRegion" class="form-select">
                                <option value="">Region</option>
                                <option value="Internasional">Internasional</option>
                                <option value="Nasional">Nasional</option>
                                <option value="Lokal">Lokal</option>
                            </select>

                            <label for="editBidang" class="form-label mt-3">Bidang</label>
                            <!-- <input type="text" class="form-control" name="bidang" id="editBidang"> -->
                            <select name="bidang" id="editBidang" class="form-select">
                                <option value="">Bidang</option>
                                <option value="Akademik">Akademik</option>
                                <option value="Non Akademik">Non Akademik</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                            <label for="editNoKerjaSama" class="form-label mt-3">No. Kerja Sama</label>
                            <input type="text" class="form-control" name="no_kerjasama" id="editNoKerjaSama">

                            <label for="editJenisKerjaSama" class="form-label mt-3">Jenis Kerja Sama</label>
                            <select id="editJenisKerjaSama" class="form-select" name="jenis"
                                onchange="handleJenisEdit()">
                                <option disabled selected hidden value="">Jenis Kerja Sama</option>
                                <?php
                                include("koneksi.php");
                                $query = "SELECT * FROM categories";
                                $result = mysqli_query($conn, $query);
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo '<option value="' . $row['name'] . '">' . $row['name'] . '</option>';
                                }
                                ?>
                            </select>

                            <!-- Fakultas -->
                            <div id="efakultasGroup" class="d-none mt-3">
                                <label for="editFakultas" class="form-label">Fakultas/Unit</label>
                                <select id="editFakultas" class="form-select" name="fakultas">
                                    <option disabled selected hidden value="">Pilih Fakultas/Unit</option>
                                    <?php
                                    $result = mysqli_query($conn, "SELECT * FROM fakultas");
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo '<option value="' . htmlspecialchars($row['nama']) . '">' . htmlspecialchars($row['nama']) . '</option>';
                                    }
                                    $divisi = mysqli_query($conn, "SELECT * FROM divisi");
                                    while ($row = mysqli_fetch_assoc($divisi)) {
                                        echo '<option value="' . htmlspecialchars($row['nama']) . '">' . htmlspecialchars($row['nama']) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Prodi -->
                            <div id="eprodiGroup" class="d-none mt-3">
                                <label for="editProdi" class="form-label">Prodi</label>
                                <select id="editProdi" class="form-select" name="prodi">
                                    <option disabled selected hidden value="">Pilih Prodi</option>
                                    <?php
                                    $result = mysqli_query($conn, "SELECT * FROM prodi");
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo '<option value="' . htmlspecialchars($row['nama']) . '">' . htmlspecialchars($row['nama']) . '</option>';
                                    }
                                    ?>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>

                            <div id="editProdiLainnyaGroup" class="d-none mt-3">
                                <input type="text" class="form-control" id="editProdiLainnya" name="prodiLainnya"
                                    placeholder="Masukkan nama prodi lainnya">
                            </div>

                            <div id="edasarKerjasama" class="d-none mt-3">
                                <label for="editDasar" class="form-label">Dasar Kerjasama</label>
                                <input type="text" class="form-control" id="editDasar" name="dasar"
                                    placeholder="Dasar hukum atau nota kesepahaman">
                            </div>
                        </div>

                        <!-- KANAN -->
                        <div class="col-md-6">
                            <label for="editPihak2" class="form-label">Pihak Ke-2</label>
                            <input type="text" class="form-control" id="editPihak2" name="pihak_2"
                                placeholder="Pihak kedua dalam kerja sama">

                            <label for="editAlamat" class="form-label mt-3">Alamat Mitra</label>
                            <input type="text" class="form-control" name="alamat" id="editAlamat"
                                placeholder="Alamat Mitra">

                            <div class="row mt-3">
                                <div class="col-6">
                                    <label for="editPenanda2" class="form-label">Penandatangan Pihak 2</label>
                                    <input type="text" class="form-control" name="penanda_2" id="editPenanda2"
                                        placeholder="Nama Penandatangan Pihak 2">
                                </div>
                                <div class="col-6">
                                    <label for="editJabatan2" class="form-label">Jabatan Pihak 2</label>
                                    <input type="text" class="form-control" name="jabatan_2" id="editJabatan2"
                                        placeholder="Jabatan Pihak 2">
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-6">
                                    <label for="editPenanda1" class="form-label">Penandatangan Pihak 1</label>
                                    <input type="text" class="form-control" name="penanda_1" id="editPenanda1"
                                        placeholder="Nama Penandatangan Pihak 1">
                                </div>
                                <div class="col-6">
                                    <label for="editJabatan1" class="form-label">Jabatan Pihak 1</label>
                                    <select name="jabatan_1" id="editJabatan1" class="form-select">
                                        <option value="">Jabatan Pihak 1</option>
                                        <option value="Rektor">Rektor</option>
                                        <option value="Dekan Fakultas">Dekan Fakultas</option>
                                        <option value="Kepala BIRO">Kepala BIRO</option>
                                        <option value="Kepala Lembaga">Kepala Lembaga</option>
                                        <option value="KAPRODI">KAPRODI</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                </div>
                            </div>

                            <label for="editSubstansi" class="form-label mt-3">Substansi</label>
                            <input type="text" class="form-control" name="subtansi" id="editSubstansi"
                                placeholder="Isi pokok kerja sama">
                            <div class="row">
                                <div class="col-6"> <label for="editTanggalTtd" class="form-label mt-3">Tanggal Tanda
                                        Tangan</label>
                                    <input type="date" class="form-control" name="tanggal_ttd" id="editTanggalTtd">
                                </div>
                                <div class="col-6">
                                    <label for="editTanggalAkhir" class="form-label mt-3">Tanggal Berakhir</label>
                                    <input type="date" class="form-control" name="tanggal_berakhir"
                                        id="editTanggalAkhir">
                                </div>
                            </div>


                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="mt-4">
                        <button type="submit" class="btn btn-warning w-100 fw-bold">
                            <i class="bi bi-check-circle"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>




<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.0/dist/sweetalert2.all.min.js"></script>
<script>
    $(document).ready(function() {
        $('#jenis').on('change', function() {
            const jenis = $(this).val();

            // Reset semua
            $('#mitra').prop('disabled', false);
            $('#fakultas').prop('disabled', false);
            $('#prodi').prop('disabled', false);

            if (jenis === 'MOA') {
                $('#prodi').prop('disabled', true);
                $('#mitra').prop('disabled', true);
            } else if (jenis === 'MoU') {
                $('#fakultas').prop('disabled', true);
                $('#prodi').prop('disabled', true);
            } else if (jenis === 'IA') {
                $('#mitra').prop('disabled', true);
                $('#fakultas').prop('disabled', true);
            }
        });

        // Trigger saat halaman diload (untuk edit)
        $('#jenis').trigger('change');
    });
</script>