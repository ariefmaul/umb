<div class="modal fade" id="tambahDataModal" tabindex="-1" aria-labelledby="tambahDataLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="background-color:#00A635;">
            <div class="modal-header">
                <h5 class="modal-title text-white w-100 text-center" id="tambahDataLabel">Tambah Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <!-- Form atau konten lainnya -->

                <div class="mb-3">
                    <label for="Kategori" class="form-label text-white">Kategori</label>
                    <select class="form-select" id="kategoriSurat" name="kategori" onchange="disposisi()">
                        <option selected disabled>Pilih Kategori</option>
                        <option value="Masuk">Surat Masuk</option>
                        <option value="Keluar">Surat Keluar</option>
                    </select>
                </div>
                <div class="mb-3 disposisi">
                    <label for="" class="form-label text-light">Disposisi Pimpinan</label>
                    <input type="text" id="disposisi" class="form-control" placeholder="Disposisi Pimpinan">
                </div>
                <div class="mb-3 disposisi">
                    <label for="" class="form-label text-light">Unit yang Dituju</label>
                    <input type="text" class="form-control" id="unit" placeholder="Unit yang Dituju">
                </div>
                <div class="mb-3 disposisi">
                    <label for="" class="form-label text-light">Tanggal Tindak Lanjut</label>
                    <input type="date" id="tanggal_tindak" class="form-control" placeholder="Tanggal Tindak Lanjut">
                </div>
                <div class="mb-3 disposisi">
                    <label for="" class="form-label text-light">Status Disposisi</label>
                    <select name="" id="status" class="form-select" onchange="toggleAlasan()">
                        <option value="">Pilih</option>
                        <option value="Terlaksana">Terlaksana</option>
                        <option value="Tidak Terlaksana">Tidak Terlaksana</option>
                    </select>
                </div>

                <!-- Input Alasan Tidak Terlaksana (awalnya tersembunyi) -->
                <div class="mb-3 disposisi d-none" id="alasanGroup">
                    <label for="alasan" class="form-label text-light">Alasan Tidak Terlaksana</label>
                    <input type="text" id="alasan" class="form-control"
                        placeholder="Masukkan alasan tidak terlaksananya disposisi">
                </div>

                <div class="mb-3">
                    <label for="nomorSurat" class="form-label text-white">Nomor Surat</label>
                    <input type="text" class="form-control" id="nomorSurat" name="nomorSurat"
                        placeholder="Masukan Nomor Surat">
                </div>

                <div class="mb-3">
                    <label for="perihal" class="form-label text-white">Perihal</label>
                    <input type="text" class="form-control " id="perihal" name="perihal" placeholder="Masukan Perihal">
                </div>
                <div class="mb-3">
                    <label for="perihal" class="form-label text-white">Jenis</label>
                    <input type="text" class="form-control " id="jenisSurat" name="perihal"
                        placeholder="Masukan Jenis Surat">
                </div>
                <div class="mb-3">
                    <label for="tanggal" class="form-label text-white">Tanggal</label>
                    <input type="date" class="form-control" id="tanggalSurat" name="tanggalSurat"
                        placeholder="Masukan Tanggal">
                </div>
                <div class="mb-3">
                    <label for="tanggal" class="form-label text-white">File</label>
                    <input type="file" id="filename" name="filename" class="form-control" accept=".pdf,.docx">
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between w-100">
                <button type="button" class="btn btn-secondary btn-sm" style="width: 30%;"
                    data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary btn-sm" style="width: 30%;"
                    onclick="simpan_data()">Simpan</button>
            </div>

        </div>
    </div>
</div>


<div class="me-3">
    <h2>Arsip Surat</h2>
    <hr>
    <div class="d-flex justify-content-between">

        <div class="d-flex mb-2">
            <div class=" ms-2 me-2">

                <input type="text" class="form-control" placeholder="Cari Surat" id="cari_surat" onkeyup="surat()">
            </div>
            <div class="">
                <select name="" id="kategori" class="form-select" onchange="surat()">
                    <option value="">Ketegori Surat</option>
                    <option value="Keluar">Keluar</option>
                    <option value="Masuk">Masuk</option>
                </select>
            </div>
        </div>
        <button class="btn btn-outline-primary" onclick="tambah_data()"><i class="fa-solid fa-plus"></i> Tambah
            Data</button>
    </div>
    <br>
    <div id="content"></div>
</div>