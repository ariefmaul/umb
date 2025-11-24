<h2 class="mt-3 mb-2 fw-semibold" style="color: #0F7A66;"><i class="fa-solid fa-users"></i> Halaman Users</h2>
<hr class="mb-4">
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div class="d-flex flex-grow-1" style="max-width: 400px;">
        <input type="text" class="form-control me-2 shadow-sm border-0" onkeyup="user()" id="cari"
            placeholder="Cari User" style="background-color:#FCFCFC;">
        <button class="btn" style="background-color: #00A635; color: white;">
            <i class="fa-solid fa-search"></i>
        </button>
    </div>
    <button class="btn" style="background-color: #F68632; color: white;" onclick="tambah_user()">
        <i class="fa-solid fa-plus"></i> Tambah Users
    </button>
</div>

<div id="kontent"></div>

<!-- Modal -->
<div class="modal fade" id="tambah_user" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-3 shadow-sm border-0">

            <div class="modal-header" style="background-color: #0F7A66;">
                <h5 class="modal-title text-white" id="exampleModalLabel">Tambah User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <div class="modal-body bg-light-subtle" style="background-color: #FFF8F6;">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control shadow-sm" id="nama" placeholder="Masukkan nama lengkap">
                </div>
                <div class="mb-3">
                    <label class="form-label">Jabatan</label>
                    <select id="jabatan" class="form-select shadow-sm" style="width: 100%;">
                        <option value="">Pilih Jabatan</option>
                        <?php
                        include("../koneksi.php");

                        // Gabungan dari divisi
                        $divisi = $conn->query("SELECT nama FROM divisi");
                        while ($row = $divisi->fetch_array()) {
                            echo '<option value="' . $row['nama'] . '">' . $row['nama'] . '</option>';
                        }

                        // Gabungan dari fakultas
                        $fakultas = $conn->query("SELECT nama FROM fakultas");
                        while ($row = $fakultas->fetch_array()) {
                            echo '<option value="' . $row['nama'] . '">Fakultas ' . $row['nama'] . '</option>';
                        }
                        ?>
                    </select>
                </div>


                <div class="mb-3">
                    <label class="form-label">Level</label>
                    <select id="level" class="form-select shadow-sm">
                        <option value="">Pilih level pengguna</option>
                        <option value="Admin">Admin</option>
                        <option value="Dekan">Dekan</option>
                        <option value="Arsip">Arsip</option>
                        <option value="Keuangan">Keuangan</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control shadow-sm" id="username" placeholder="Masukkan username">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group shadow-sm">
                        <input type="password" class="form-control" id="password" placeholder="Masukkan password">
                        <span class="input-group-text bg-white" onclick="togglePassword()">
                            <i class="fa-solid fa-eye-slash" id="toggleIcon"></i>
                        </span>
                    </div>
                    <input type="text" id="user_id" class="d-none">
                </div>
            </div>

            <div class="modal-footer" style="background-color: #FCFCFC;">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                <button id="save" class="btn" style="background-color:#00A635; color:white;"
                    onclick="simpan()">Save</button>
                <button id="edit" class="btn d-none" style="background-color:#F68632; color:white;"
                    onclick="simpan_perubahan()">Update</button>
            </div>

        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('#jabatan').select2({
            placeholder: "Pilih Jabatan",
            allowClear: true
        });
    });
</script>