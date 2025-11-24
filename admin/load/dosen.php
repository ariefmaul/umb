<h2 class="mt-3 mb-2 fw-semibold" style="color: #0F7A66;">👨‍🏫 Halaman Dosen</h2>
<hr class="mb-4">

<!-- Pencarian & Tombol Tambah -->
<div class="row mb-4 g-2 align-items-center justify-content-between">
    <div class="col-md-6 d-flex">
        <input type="text" class="form-control me-2" onkeyup="dosen()" id="cari" placeholder="🔍 Cari Dosen">
        <button class="btn" style="background-color: #00A635; color: white;" onclick="dosen()">
            <i class="fa-solid fa-search"></i>
        </button>
    </div>
    <div class="col-md-4 text-end">
        <button class="btn" style="background-color: #F68632; color: white;" onclick="tambah_dosen()">
            <i class="fa-solid fa-plus"></i> Tambah Dosen
        </button>
    </div>
</div>

<!-- Konten Data Dosen -->
<div id="konten_dosen"></div>

<!-- Modal Tambah/Edit Dosen -->
<div class="modal fade" id="tambah_dosen" tabindex="-1" aria-labelledby="modalDosenLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">

            <!-- Header -->
            <div class="modal-header" style="background-color: #0F7A66;">
                <h5 class="modal-title text-white" id="modalDosenLabel">👤 Data Dosen</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <div class="mb-3">
                    <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap">
                </div>
                <div class="mb-3">
                    <label for="nipt" class="form-label fw-semibold">NIPT</label>
                    <input type="text" class="form-control" id="nipt" name="nipt" placeholder="Masukkan NIPT">
                </div>
                <input type="hidden" id="dosen_id">
            </div>

            <!-- Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark"></i> Tutup
                </button>
                <button id="save" class="btn" style="background-color: #00A635; color: white;" onclick="simpan_dosen()">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan
                </button>
                <button id="edit" class="btn d-none" style="background-color: #FFCD30; color: #1D1616;"
                    onclick="update_dosen()">
                    <i class="fa-solid fa-pen-to-square"></i> Update
                </button>
            </div>

        </div>
    </div>
</div>