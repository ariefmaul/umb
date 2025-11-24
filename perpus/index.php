<?php include("../koneksi.php"); ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="../assets/logo/umb_logo.png" type="image/x-icon">

    <!-- Bootstrap + FontAwesome + Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: #f8f9fa;
            padding: 10px;
        }

        .visit-form {
            max-width: 480px;
            margin: 30px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.07);
            padding: 24px 18px;
        }

        .logo-univ {
            display: block;
            margin: 0 auto 10px;
            max-width: 100px;
        }

        .form-title {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 18px;
            text-align: center;
        }

        .form-tambahan {
            display: none;
        }

        .btn-tujuan.btn-info {
            background-color: #0d6efd;
            color: white;
        }

        @media (max-width: 500px) {
            .visit-form {
                padding: 18px 6px;
            }
        }
    </style>
</head>

<body>
    <div class="visit-form">
        <img src="../assets/logo/umb_logo.png" alt="Logo Universitas Mayasari Bakti" class="logo-univ">
        <div class="form-title"><i class="fa-solid fa-book-open-reader me-2"></i>Kunjungan Perpustakaan</div>
        <div class="row mb-2">
            <div class="col-12 mb-2">
                <button type="button" class="btn btn-secondary btn-tujuan w-100" id="btnBaca"><i class="fa fa-book"></i>
                    Baca Buku</button>
            </div>
            <div class="col-6">
                <button type="button" class="btn btn-secondary btn-tujuan w-100" id="btnPinjam"><i
                        class="fa fa-book-medical"></i> Pinjam Buku</button>
            </div>
            <div class="col-6">
                <button type="button" class="btn btn-secondary btn-tujuan w-100" id="btnKembali"><i
                        class="fa fa-undo"></i> Pengembalian</button>
            </div>
        </div>

        <form id="formKunjungan">
            <div class="mb-2">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" required placeholder="Nama">
            </div>
            <div class="mb-2">
                <label class="form-label">Status</label>
                <select class="form-select" id="status" required>
                    <option value="mahasiswa">Mahasiswa</option>
                    <option value="dosen">Dosen</option>
                    <option value="karyawan">Karyawan</option>
                </select>
            </div>
            <div class="mb-2">
                <label id="labelNim" class="form-label">NIM</label>
                <input type="text" class="form-control" id="nim" placeholder="NIM/NIPT" required>
            </div>
            <div class="mb-2">
                <label class="form-label">No HP</label>
                <input type="number" class="form-control" id="nomor" placeholder="Nomor HP" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Program Studi</label>
                <select class="form-select" id="prodi" required>
                    <option value="">Pilih Prodi</option>
                    <?php
                    $data = $conn->query("SELECT * FROM prodi");
                    while ($row = $data->fetch_array()) {
                        echo '<option value="' . $row['nama'] . '">' . $row['nama'] . '</option>';
                    }
                    ?>
                </select>
            </div>

            <div id="formPinjam" class="form-tambahan mb-3">
                <label class="form-label">Pilih Buku</label>
                <select class="form-select" id="selectBukuPinjam" style="width: 100%"></select>
            </div>

            <div id="formKembali" class="form-tambahan mb-3">
                <label class="form-label">Buku yang Dipinjam</label>
                <select class="form-select mb-2" id="selectBuku" style="width: 100%">
                    <option value="">Pilih Buku</option>
                </select>
            </div>

            <button type="button" class="btn btn-success w-100 mt-2" id="btnSubmit">Submit</button>
        </form>
    </div>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        let tujuanAktif = 'kunjungan';

        function showAlert(msg, type = 'success') {
            Swal.fire({
                icon: type === 'danger' ? 'error' : type,
                title: msg,
                showConfirmButton: false,
                timer: 2000
            });
        }

        function resetFormTambahan() {
            $('#formPinjam, #formKembali').hide();
            $('#selectBukuPinjam, #selectBuku').val('').trigger('change');
        }

        function setAktif(id) {
            $('.btn-tujuan').removeClass('btn-info');
            $('#' + id).addClass('btn-info');
            tujuanAktif = id === 'btnPinjam' ? 'pinjam' : (id === 'btnKembali' ? 'kembali' : 'kunjungan');
        }

        $(document).ready(function() {
            setAktif('btnBaca');
            resetFormTambahan();

            $('#selectBukuPinjam').select2({
                ajax: {
                    url: 'get_buku.php',
                    dataType: 'json',
                    processResults: data => data
                }
            });

            $('#status').on('change', function() {
                let val = $(this).val();
                let label = (val === 'dosen' || val === 'karyawan') ? 'NIPT' : 'NIM';
                $('#labelNim').text(label);
                $('#nim').attr('placeholder', label);
                // Sembunyikan select prodi jika karyawan, tampilkan jika selain karyawan
                if (val === 'karyawan') {
                    $('#prodi').closest('.mb-2').hide();
                } else {
                    $('#prodi').closest('.mb-2').show();
                }
            });

            // Inisialisasi tampilan prodi sesuai status default saat load
            if ($('#status').val() === 'karyawan') {
                $('#prodi').closest('.mb-2').hide();
            } else {
                $('#prodi').closest('.mb-2').show();
            }

            $('#btnBaca, #btnPinjam, #btnKembali').on('click', function() {
                setAktif(this.id);
                resetFormTambahan();
                if (tujuanAktif === 'pinjam') $('#formPinjam').show();
                else if (tujuanAktif === 'kembali') $('#formKembali').show();
            });

            $('#nim').on('keyup', function() {
                const nim = $("#nim").val();
                if (nim && tujuanAktif === 'kembali') {
                    $.get('get_buku.php', {
                        peminjam: nim
                    }, function(data) {
                        let opt = '<option value="">Pilih Buku</option>';
                        if (data.results) {
                            data.results.forEach(b => opt +=
                                `<option value="${b.id}">${b.text}</option>`);
                        }
                        $('#selectBuku').html(opt).val('').trigger('change');
                    });
                }
            });

            $('#btnSubmit').on('click', function() {
                const nama = $('#nama').val().trim();
                const nim = $('#nim').val().trim();
                const nomor = $('#nomor').val().trim();
                const prodi = $('#prodi').val();
                const status = $('#status').val();

                if (!nama || !nim || !nomor) {
                    return showAlert('Isi semua data!', 'danger');
                }

                if (tujuanAktif === 'pinjam') {
                    const buku = $('#selectBukuPinjam').val();
                    if (!buku) return showAlert('Pilih buku yang ingin dipinjam!', 'danger');
                    $.post('proses_input.php', {
                        aksi: 'pinjam',
                        nama,
                        nim,
                        nomor,
                        prodi,
                        status,
                        namaBuku: buku
                    }, handleResponse);

                } else if (tujuanAktif === 'kembali') {
                    const buku = $('#selectBuku').val();
                    if (!buku) return showAlert('Pilih buku yang akan dikembalikan!', 'danger');
                    $.post('proses_input.php', {
                        aksi: 'kembali',
                        buku: buku,
                        nama,
                        nim,
                        nomor,
                        prodi,
                        status
                    }, handleResponse);
                } else {
                    $.post('proses_input.php', {
                        aksi: 'kunjungan',
                        nama,
                        nim,
                        nomor,
                        prodi,
                        status
                    }, handleResponse);
                }

                function handleResponse(res) {
                    showAlert(res.pesan, res.status || 'success');
                    if (res.status === 'success') {
                        $('#formKunjungan')[0].reset();
                        resetFormTambahan();
                        setAktif('btnBaca');
                    }
                }
            });
        });
    </script>
</body>

</html>