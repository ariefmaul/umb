<h2 class="mt-3 mb-2 fw-semibold" style="color: #0F7A66;">🎓 Halaman Program Studi</h2>
<hr class="mb-4">

<!-- Pencarian & Tambah Prodi -->
<div class="row mb-4 g-2 align-items-center justify-content-between">
    <div class="col-md-6 d-flex">
        <input type="text" class="form-control me-2" onkeyup="prodi()" id="cari1"
            placeholder="🔍 Cari Fakultas / Prodi...">
        <button class="btn" style="background-color: #00A635; color: white;" onclick="prodi()">
            <i class="fa-solid fa-search"></i>
        </button>
    </div>
    <div class="col-md-4 text-end">
        <button class="btn" style="background-color: #F68632; color: white;" onclick="tambah_prodi()">
            <i class="fa-solid fa-plus"></i> Tambah Prodi
        </button>
    </div>
</div>

<!-- Konten Prodi -->
<div id="konten_prodi"></div>

<!-- Modal Tambah/Edit Prodi -->
<div class="modal fade" id="tambah_prodi" tabindex="-1" aria-labelledby="modalProdiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg border-0 rounded-3">

            <!-- Header -->
            <div class="modal-header" style="background-color: #0F7A66;">
                <h5 class="modal-title text-white" id="modalProdiLabel">📚 Data Program Studi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Prodi</label>
                        <input type="text" class="form-control" id="nama" placeholder="Contoh: Teknik Informatika">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Fakultas</label>
                        <select id="fakultas" class="form-select">
                            <option value="">Pilih Fakultas</option>
                            <?php
                            include("../koneksi.php");
                            $selek = $conn->query("SELECT * FROM fakultas");
                            while ($dosen = $selek->fetch_array()) {
                                echo '<option value="' . $dosen['nama'] . '">' . $dosen['nama'] . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Akreditasi</label>
                        <input type="text" class="form-control" id="akreditasi" placeholder="Contoh: A">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nomor Akreditasi</label>
                        <input type="text" class="form-control" id="nomor" placeholder="Nomor Akreditasi">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jenis Gelar</label>
                        <select id="jenis" class="form-select">
                            <option value="">Pilih</option>
                            <option value="D3">D3</option>
                            <option value="D4">D4</option>
                            <option value="S1">S1</option>
                            <option value="S2">S2</option>
                            <option value="S3">S3</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Gelar</label>
                        <input type="text" class="form-control" id="gelar" placeholder="Contoh: S.Kom">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Keterangan Gelar</label>
                        <input type="text" class="form-control" id="keterangan" placeholder="Contoh: Sarjana Komputer">
                    </div>
                    <input type="hidden" id="prodi_id">
                </div>
            </div>

            <!-- Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark"></i> Tutup
                </button>
                <button id="save" class="btn" style="background-color: #00A635; color: white;" onclick="simpan_prodi()">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan
                </button>
                <button id="edit" class="btn" style="background-color: #FFCD30; color: #1D1616;"
                    onclick="update_prodi()">
                    <i class="fa-solid fa-pen-to-square"></i> Update
                </button>
            </div>

        </div>
    </div>
</div>