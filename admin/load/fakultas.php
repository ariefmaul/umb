<h2 class="mt-3 mb-2 fw-semibold" style="color: #0F7A66;">🎓 Halaman Fakultas</h2>
<hr class="mb-4">

<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex">
        <input type="text" class="form-control me-2" onkeyup="fakultas()" id="cari1" placeholder="Cari Fakultas">
        <button class="btn" style="background-color: #00A635; color: white;">
            <i class="fa-solid fa-search"></i>
        </button>
    </div>
    <button class="btn" style="background-color: #F68632; color: white;" onclick="tambah_fakultas()">
        <i class="fa-solid fa-plus"></i> Tambah Fakultas
    </button>
</div>

<div id="konten_fakultas" class="mt-4"></div>

<!-- Modal -->
<div class="modal fade" id="tambah_fakultas" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow-sm">

            <div class="modal-header" style="background-color: #00A635; color: white;">
                <h5 class="modal-title" id="exampleModalLabel">Data Fakultas</h5>
                <button type="button" class="btn-close bg-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label for="nama" class="form-label fw-semibold">Nama Fakultas</label>
                    <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama fakultas">
                </div>
                <div class="mb-3">
                    <label for="kepala" class="form-label fw-semibold">Kepala Fakultas</label>
                    <select id="kepala" class="form-select">
                        <option value="">Pilih</option>
                        <?php
                        include("../koneksi.php");
                        $selek = $conn->query("SELECT * FROM pegawai");
                        while ($dosen = $selek->fetch_array()) {
                            echo '<option value="' . $dosen['id_pegawai'] . '">' . $dosen['nama'] . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <input type="hidden" id="user_id">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button id="save" class="btn" style="background-color: #00A635; color: white;"
                    onclick="simpan_fakultas()">Simpan</button>
                <button id="edit" class="btn d-none" style="background-color: #F68632; color: white;"
                    onclick="update_fakultas()">Update</button>
            </div>

        </div>
    </div>
</div>