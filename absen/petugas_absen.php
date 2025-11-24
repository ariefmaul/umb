<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Petugas Absen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
    body {
        background-color: #f8f9fa;
    }

    .container {
        margin-top: 30px;
    }

    .card {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .table-responsive {
        margin-top: 20px;
    }

    .status-badge {
        padding: .35em .65em;
        border-radius: .25rem;
        font-size: .75em;
        font-weight: 700;
        line-height: 1;
        text-align: center;
        white-space: nowrap;
        vertical-align: baseline;
    }

    .status-diluar {
        background-color: #ffc107;
        color: #343a40;
    }

    /* Warning */
    .status-dalam {
        background-color: #28a745;
        color: #fff;
    }

    /* Success */
    .status-dinas {
        background-color: #007bff;
        color: #fff;
    }

    /* Primary */
    .status-izin {
        background-color: #6c757d;
        color: #fff;
    }

    /* Secondary */
    .status-sakit {
        background-color: #dc3545;
        color: #fff;
    }

    /* Danger */
    .status-draft {
        background-color: #17a2b8;
        color: #fff;
    }

    /* Info */
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Aplikasi Absen</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Petugas Absen</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h2>Daftar Absensi Karyawan/Pegawai</h2>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="filterStatus" class="form-label">Filter Status:</label>
                    <select class="form-select" id="filterStatus">
                        <option value="">Semua Status</option>
                        <option value="Dalam Kampus">Dalam Kampus</option>
                        <option value="Diluar Kampus">Diluar Kampus</option>
                        <option value="dinasDiluar">Dinas Luar</option>
                        <option value="izin">Izin</option>
                        <option value="sakit">Sakit</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="filterDate" class="form-label">Filter Tanggal:</label>
                    <input type="date" class="form-control" id="filterDate">
                </div>
                <button class="btn btn-primary mb-3" id="applyFilter">Terapkan Filter</button>
                <button class="btn btn-secondary mb-3" id="resetFilter">Reset Filter</button>

                <div class="alert alert-info" role="alert" id="loadingMessage" style="display: none;">
                    <i class="fas fa-spinner fa-spin"></i> Memuat data...
                </div>
                <div class="alert alert-danger" role="alert" id="errorMessage" style="display: none;">
                    Terjadi kesalahan saat memuat data.
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Pegawai</th>
                                <th>Waktu Absen</th>
                                <th>Status Lokasi</th>
                                <th>Tipe Absen</th>
                                <th>Jam Kerja</th>
                                <th>Selfie</th>
                                <th>Detail Tambahan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="absenTableBody">
                            <tr>
                                <td colspan="9" class="text-center">Belum ada data absen.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailModalLabel">Detail Absensi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Nama Pegawai:</strong> <span id="modalNamaPegawai"></span></p>
                    <p><strong>Waktu Absen:</strong> <span id="modalWaktuAbsen"></span></p>
                    <p><strong>Lokasi (Lat, Long):</strong> <span id="modalLokasi"></span></p>
                    <p><strong>Status Lokasi:</strong> <span id="modalStatusLokasi"></span></p>
                    <p><strong>Tipe Absen:</strong> <span id="modalTipeAbsen"></span></p>
                    <p><strong>Jam Kerja:</strong> <span id="modalJamKerja"></span></p>
                    <p><strong>Deskripsi Tugas:</strong> <span id="modalDeskripsiTugas"></span></p>
                    <p><strong>Nomor Surat:</strong> <span id="modalNomorSurat"></span></p>
                    <p><strong>Izin Kepada:</strong> <span id="modalIzinKepada"></span></p>
                    <p><strong>Alasan Izin:</strong> <span id="modalAlasanIzin"></span></p>
                    <p><strong>Draft:</strong> <span id="modalIsDraft"></span></p>

                    <h6 class="mt-3">Lampiran:</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Foto Selfie:</strong><br>
                            <img id="modalSelfie" src="" alt="Foto Selfie" class="img-fluid rounded border mt-2">
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Surat Dinas/Sakit:</strong><br>
                            <img id="modalSuratDinas" src="" alt="Surat Dinas" class="img-fluid rounded border mt-2"
                                style="display: none;">
                            <img id="modalSuratSakit" src="" alt="Surat Sakit" class="img-fluid rounded border mt-2"
                                style="display: none;">
                            <span id="noDocument" style="display: none;">Tidak ada dokumen dilampirkan.</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
    $(document).ready(function() {
        const absenTableBody = $('#absenTableBody');
        const loadingMessage = $('#loadingMessage');
        const errorMessage = $('#errorMessage');

        function loadAbsenData(filters = {}) {
            loadingMessage.show();
            errorMessage.hide();
            absenTableBody.html(
                '<tr><td colspan="9" class="text-center"><i class="fas fa-spinner fa-spin"></i> Memuat data...</td></tr>'
                );

            $.ajax({
                url: 'fetch_absen_data.php', // PHP script to fetch data
                method: 'GET',
                data: filters,
                dataType: 'json',
                success: function(response) {
                    loadingMessage.hide();
                    if (response.status === 'success') {
                        displayAbsenData(response.data);
                    } else {
                        errorMessage.text(response.message || 'Terjadi kesalahan saat memuat data.')
                            .show();
                        absenTableBody.html('<tr><td colspan="9" class="text-center">Error: ' + (
                            response.message || 'Gagal memuat data.') + '</td></tr>');
                    }
                },
                error: function(xhr, status, error) {
                    loadingMessage.hide();
                    errorMessage.text('Koneksi gagal atau server error: ' + xhr.status + ' ' +
                        error).show();
                    absenTableBody.html(
                        '<tr><td colspan="9" class="text-center">Gagal memuat data. Mohon coba lagi.</td></tr>'
                        );
                    console.error("AJAX Error: ", status, error, xhr);
                }
            });
        }

        function displayAbsenData(data) {
            absenTableBody.empty(); // Clear existing rows
            if (data.length === 0) {
                absenTableBody.append(
                    '<tr><td colspan="9" class="text-center">Tidak ada data absen yang ditemukan.</td></tr>'
                    );
                return;
            }

            let rowNum = 1;
            data.forEach(function(record) {
                let locationStatusBadge = '';
                if (record.location_status === 'Dalam Kampus') {
                    locationStatusBadge = '<span class="status-badge status-dalam">Dalam Kampus</span>';
                } else if (record.location_status === 'Diluar Kampus') {
                    locationStatusBadge =
                        '<span class="status-badge status-diluar">Diluar Kampus</span>';
                }

                let attendanceTypeBadge = '';
                switch (record.attendance_type) {
                    case 'Masuk':
                        attendanceTypeBadge = '<span class="status-badge status-dalam">Masuk</span>';
                        break;
                    case 'dinasDiluar':
                        attendanceTypeBadge =
                            '<span class="status-badge status-dinas">Dinas Luar</span>';
                        break;
                    case 'izin':
                        attendanceTypeBadge = '<span class="status-badge status-izin">Izin</span>';
                        break;
                    case 'sakit':
                        attendanceTypeBadge = '<span class="status-badge status-sakit">Sakit</span>';
                        break;
                    default:
                        attendanceTypeBadge =
                            '<span class="status-badge badge-secondary">Lainnya</span>';
                        break;
                }

                let isDraftBadge = record.is_draft == 1 ?
                    '<span class="status-badge status-draft">Draft</span>' : '';
                let additionalDetails = '';
                if (record.attendance_type === 'dinasDiluar') {
                    additionalDetails =
                        `<strong>Deskripsi:</strong> ${record.deskripsi_tugas || '-'}<br><strong>No. Surat:</strong> ${record.nomor_surat || '-'}`;
                } else if (record.attendance_type === 'izin') {
                    additionalDetails =
                        `<strong>Kepada:</strong> ${record.izin_kepada || '-'}<br><strong>Alasan:</strong> ${record.alasan_izin || '-'}`;
                } else if (record.attendance_type === 'sakit') {
                    additionalDetails = `<strong>Surat:</strong> Ada`; // Nanti bisa link ke dokumen
                }

                const row = `
                        <tr>
                            <td>${rowNum++}</td>
                            <td>${record.nama_pegawai || 'N/A'}</td> <td>${record.timestamp}</td>
                            <td>${locationStatusBadge}</td>
                            <td>${attendanceTypeBadge} ${isDraftBadge}</td>
                            <td>${record.jam_kerja || '-'}</td>
                            <td>
                                <a href="${record.selfie_path ? record.selfie_path.replace('uploads/', 'uploads/') : '#'}" target="_blank">
                                    <img src="${record.selfie_path ? record.selfie_path.replace('uploads/', 'uploads/') : 'placeholder.jpg'}" alt="Selfie" width="50" class="img-thumbnail">
                                </a>
                            </td>
                            <td>${additionalDetails || '-'}</td>
                            <td>
                                <button class="btn btn-info btn-sm view-detail" data-id="${record.id_absen}">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                                </td>
                        </tr>
                    `;
                absenTableBody.append(row);
            });

            // Attach event listener for detail buttons
            $('.view-detail').on('click', function() {
                const recordId = $(this).data('id');
                const record = data.find(r => r.id_absen === recordId);
                if (record) {
                    $('#modalNamaPegawai').text(record.nama_pegawai || 'N/A');
                    $('#modalWaktuAbsen').text(record.timestamp);
                    $('#modalLokasi').text(`${record.latitude}, ${record.longitude}`);
                    $('#modalStatusLokasi').text(record.location_status);
                    $('#modalTipeAbsen').text(record.attendance_type);
                    $('#modalJamKerja').text(record.jam_kerja || '-');
                    $('#modalDeskripsiTugas').text(record.deskripsi_tugas || '-');
                    $('#modalNomorSurat').text(record.nomor_surat || '-');
                    $('#modalIzinKepada').text(record.izin_kepada || '-');
                    $('#modalAlasanIzin').text(record.alasan_izin || '-');
                    $('#modalIsDraft').text(record.is_draft == 1 ? 'Ya' : 'Tidak');

                    // Update image sources
                    const selfieSrc = record.selfie_path ? record.selfie_path.replace('uploads/',
                        'uploads/') : 'placeholder.jpg';
                    $('#modalSelfie').attr('src', selfieSrc);

                    // Handle other documents
                    $('#modalSuratDinas').hide().attr('src', '');
                    $('#modalSuratSakit').hide().attr('src', '');
                    $('#noDocument').hide();

                    if (record.surat_dinas_path) {
                        $('#modalSuratDinas').attr('src', record.surat_dinas_path.replace('uploads/',
                            'uploads/')).show();
                    } else if (record.surat_sakit_path) {
                        $('#modalSuratSakit').attr('src', record.surat_sakit_path.replace('uploads/',
                            'uploads/')).show();
                    } else {
                        $('#noDocument').show();
                    }

                    var detailModal = new bootstrap.Modal(document.getElementById('detailModal'));
                    detailModal.show();
                }
            });
        }

        // Filter logic
        $('#applyFilter').on('click', function() {
            const filters = {
                status: $('#filterStatus').val(),
                date: $('#filterDate').val()
            };
            loadAbsenData(filters);
        });

        $('#resetFilter').on('click', function() {
            $('#filterStatus').val('');
            $('#filterDate').val('');
            loadAbsenData(); // Load all data
        });

        // Initial data load
        loadAbsenData();
    });
    </script>
</body>

</html>