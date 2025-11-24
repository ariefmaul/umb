<h2 class="mt-3 mb-2 fw-semibold" style="color: #0F7A66;">🎓 Halaman Divisi</h2>
<hr class="mb-4">

<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex">
        <input type="text" class="form-control me-2 shadow-sm" onkeyup="divisi()" id="cari1" placeholder="Cari Divisi">
        <button class="btn" style="background-color: #00A635; color: white;">
            <i class="fa-solid fa-search"></i>
        </button>
    </div>
    <button class="btn" style="background-color: #F68632; color: white;" onclick="tambah_divisi()">
        <i class="fa-solid fa-plus"></i> Tambah Divisi
    </button>
</div>

<div id="konten_divisi"></div>

<!-- Modal Tambah Divisi -->
<div class="modal fade" id="tambah_divisi" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 shadow-lg">

            <div class="modal-header" style="background-color: #0F7A66;">
                <h5 class="modal-title text-white" id="exampleModalLabel">Data Divisi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <div class="modal-body bg-light">
                <div class="mb-3">
                    <label for="nama_divisi" class="form-label">Nama Divisi</label>
                    <input type="text" class="form-control shadow-sm" id="nama_divisi"
                        placeholder="Masukkan nama divisi">
                </div>
                <input type="hidden" id="divisi_id">
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button id="save" class="btn" style="background-color: #00A635; color: white;"
                    onclick="simpan_divisi()">Simpan</button>
                <button id="edit" class="btn d-none" style="background-color: #F68632; color: white;"
                    onclick="update_divisi()">Update</button>
            </div>

        </div>
    </div>
</div>