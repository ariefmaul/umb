<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Absen - HARIS ABDUL AZIZ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            display: flex;
            /* Menggunakan flexbox untuk layout sidebar dan konten */
            min-height: 100vh;
            /* Memastikan tinggi minimum 100% viewport */
        }

        .sidebar {
            width: 250px;
            background-color: #008000;
            /* Warna hijau */
            color: white;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            /* Untuk menempatkan "Keluar" di bawah */
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.2);
            position: sticky;
            /* Sticky sidebar */
            top: 0;
            height: 100vh;
        }

        .sidebar .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar .logo img {
            max-width: 100px;
            margin-bottom: 10px;
        }

        .sidebar .logo p {
            font-weight: bold;
            font-size: 1.1em;
            margin: 0;
        }

        .sidebar-menu a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            border-radius: 5px;
            margin-bottom: 10px;
            transition: background-color 0.3s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background-color: #006400;
            /* Warna hijau lebih gelap saat hover/active */
        }

        .sidebar-menu a i {
            margin-right: 10px;
        }

        .sidebar-footer {
            margin-top: auto;
            /* Mendorong footer ke bawah */
        }

        .sidebar-footer a {
            background-color: #e53935;
            /* Warna merah untuk keluar */
            text-align: center;
        }

        .sidebar-footer a:hover {
            background-color: #c62828;
        }

        .main-content {
            flex-grow: 1;
            /* Konten utama akan mengambil sisa ruang */
            padding: 30px;
            background-color: #f8f9fa;
            /* Warna latar belakang body */
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .user-info h1 {
            margin: 0;
            font-size: 1.8em;
            color: #333;
        }

        .user-info p {
            margin: 5px 0 0;
            font-size: 1.1em;
            color: #666;
        }

        .filter-section {
            display: flex;
            align-items: center;
        }

        .filter-section label {
            margin-right: 10px;
            font-weight: bold;
        }

        .filter-section input {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .table-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .table thead th {
            background-color: #f0f0f0;
            color: #333;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background-color: #f5f5f5;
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
            display: inline-block;
            min-width: 60px;
            /* Lebar minimum agar konsisten */
        }

        .status-HADIR {
            background-color: #28a745;
            color: #fff;
        }

        /* Success */
        .status-IZIN {
            background-color: #6c757d;
            color: #fff;
        }

        /* Secondary */
        .status-SAKIT {
            background-color: #dc3545;
            color: #fff;
        }

        /* Danger */
        .status-ALPA {
            background-color: #ffc107;
            color: #343a40;
        }

        /* Warning */
        .btn-selengkapnya {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-selengkapnya:hover {
            background-color: #0056b3;
        }

        .summary-section {
            display: flex;
            justify-content: center;
            /* Pusatkan item */
            gap: 20px;
            margin-top: 30px;
            margin-bottom: 30px;
        }

        .summary-card {
            background-color: #fff;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            text-align: center;
            flex-grow: 1;
            max-width: 150px;
            /* Batasi lebar agar tidak terlalu lebar */
        }

        .summary-card h3 {
            font-size: 2.5em;
            margin: 0;
            font-weight: bold;
        }

        .summary-card p {
            margin: 5px 0 0;
            font-size: 0.9em;
            color: #666;
        }

        .summary-card.hadir h3 {
            color: #28a745;
        }

        .summary-card.sakit h3 {
            color: #dc3545;
        }

        .summary-card.izin h3 {
            color: #6c757d;
        }

        .summary-card.alpa h3 {
            color: #ffc107;
        }

        .btn-kembali {
            background-color: #dc3545;
            /* Merah untuk kembali */
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            float: right;
            /* Posisikan di kanan */
            margin-top: 20px;
        }

        .btn-kembali:hover {
            background-color: #c82333;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <div>
            <div class="logo">
                <img src="../assets/logo/umb_logo.png" alt="Logo Universitas" class="img-fluid rounded-circle">
                <p>UNIVERSITAS<br>MAYASARI BAKTI</p>
            </div>
            <div class="sidebar-menu">
                <a href="#" class="active"><i class="fas fa-user-tie"></i> Operator</a>
                <a href="#"><i class="fas fa-file-alt"></i> Laporan</a>
            </div>
        </div>
        <div class="sidebar-footer">
            <a href="#"><i class="fas fa-sign-out-alt"></i> Keluar</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-section">
            <div class="user-info">
                <h1>HARIS ABDUL AZIZ</h1>
                <p>Jabatan: Sekretaris</p>
            </div>
            <div class="filter-section">
                <label for="filterMonthYear">Filter Bulan dan Tahun</label>
                <input type="month" id="filterMonthYear" class="form-control" style="width: 180px;">
                <button class="btn btn-primary ms-2" id="applyFilter"><i class="fas fa-filter"></i></button>
                <button class="btn btn-secondary ms-1" id="resetFilter"><i class="fas fa-sync-alt"></i></button>
            </div>
        </div>

        <div class="table-container">
            <div class="alert alert-info" role="alert" id="loadingMessage" style="display: none;">
                <i class="fas fa-spinner fa-spin"></i> Memuat data...
            </div>
            <div class="alert alert-danger" role="alert" id="errorMessage" style="display: none;">
                Terjadi kesalahan saat memuat data.
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>File</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Waktu Absen Masuk</th>
                            <th>Absen Masuk Manual</th>
                            <th>Waktu Absen Pulang</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody id="absenTableBody">
                        <tr>
                            <td colspan="8" class="text-center">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="summary-section">
            <div class="summary-card hadir">
                <h3 id="summaryHadir">0</h3>
                <p>Hadir</p>
            </div>
            <div class="summary-card sakit">
                <h3 id="summarySakit">0</h3>
                <p>Sakit</p>
            </div>
            <div class="summary-card izin">
                <h3 id="summaryIzin">0</h3>
                <p>Izin</p>
            </div>
            <div class="summary-card alpa">
                <h3 id="summaryAlpa">0</h3>
                <p>Alpa</p>
            </div>
        </div>

        <button class="btn btn-kembali" onclick="history.back()">Kembali</button>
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
            const userId = 123; // TODO: Ganti dengan ID user yang sebenarnya (dari sesi)
            const absenTableBody = $('#absenTableBody');
            const loadingMessage = $('#loadingMessage');
            const errorMessage = $('#errorMessage');

            // Set default filter date to current month/year
            const today = new Date();
            const currentMonth = (today.getMonth() + 1).toString().padStart(2, '0');
            const currentYear = today.getFullYear();
            $('#filterMonthYear').val(`${currentYear}-${currentMonth}`);

            function loadAbsenData(filters = {}) {
                loadingMessage.show();
                errorMessage.hide();
                absenTableBody.html(
                    '<tr><td colspan="8" class="text-center"><i class="fas fa-spinner fa-spin"></i> Memuat data...</td></tr>'
                );

                // Add user_id to filters
                filters.user_id = userId;

                $.ajax({
                    url: 'fetch_user_absen.php', // PHP script to fetch data for a specific user
                    method: 'GET',
                    data: filters,
                    dataType: 'json',
                    success: function(response) {
                        loadingMessage.hide();
                        if (response.status === 'success') {
                            displayAbsenData(response.data);
                            updateSummary(response.data);
                        } else {
                            errorMessage.text(response.message || 'Terjadi kesalahan saat memuat data.')
                                .show();
                            absenTableBody.html('<tr><td colspan="8" class="text-center">Error: ' + (
                                response.message || 'Gagal memuat data.') + '</td></tr>');
                            updateSummary([]); // Clear summary if error
                        }
                    },
                    error: function(xhr, status, error) {
                        loadingMessage.hide();
                        errorMessage.text('Koneksi gagal atau server error: ' + xhr.status + ' ' +
                            error).show();
                        absenTableBody.html(
                            '<tr><td colspan="8" class="text-center">Gagal memuat data. Mohon coba lagi.</td></tr>'
                        );
                        console.error("AJAX Error: ", status, error, xhr);
                        updateSummary([]); // Clear summary if error
                    }
                });
            }

            function displayAbsenData(data) {
                absenTableBody.empty(); // Clear existing rows
                if (data.length === 0) {
                    absenTableBody.append(
                        '<tr><td colspan="8" class="text-center">Tidak ada data absen yang ditemukan untuk bulan/tahun ini.</td></tr>'
                    );
                    return;
                }

                let rowNum = 1;
                data.forEach(function(record) {
                    const statusText = record.attendance_type;
                    const isDraft = record.is_draft == 1;

                    let statusClass = '';
                    switch (statusText) {
                        case 'Masuk': // "HADIR" in your image, if in-campus
                            statusClass = 'status-HADIR';
                            break;
                        case 'dinasDiluar':
                            statusClass = 'status-HADIR'; // Dinas luar bisa dianggap hadir
                            break;
                        case 'izin':
                            statusClass = 'status-IZIN';
                            break;
                        case 'sakit':
                            statusClass = 'status-SAKIT';
                            break;
                        default:
                            statusClass = 'status-ALPA'; // Default ke Alpa jika tidak dikenali
                            break;
                    }
                    if (isDraft) {
                        statusClass = 'status-draft'; // Or combine, e.g., 'status-IZIN status-draft'
                    }

                    const attendanceStatusBadge =
                        `<span class="status-badge ${statusClass}">${statusText === 'Masuk' ? 'HADIR' : statusText.toUpperCase()}</span>`;
                    const fileLink = record.surat_dinas_path || record.surat_sakit_path;
                    const fileNameDisplay = fileLink ?
                        `<a href="${fileLink}" target="_blank">file.pdf</a>` : '-'; // Example, assumes PDF

                    const absenMasukTime = record.timestamp ? new Date(record.timestamp).toLocaleTimeString(
                        'id-ID', {
                            hour: '2-digit',
                            minute: '2-digit',
                            second: '2-digit'
                        }) : '-';
                    // Note: Waktu Absen Pulang tidak ada di skema DB saat ini, perlu ditambahkan jika ingin fungsional
                    const waktuAbsenPulang = '-'; // Placeholder for now

                    const row = `
                        <tr>
                            <td>${rowNum++}</td>
                            <td>${fileNameDisplay}</td>
                            <td>${attendanceStatusBadge}</td>
                            <td>${new Date(record.timestamp).toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' })}</td>
                            <td>${absenMasukTime}</td>
                            <td>${(record.location_status === 'Diluar Kampus' && record.timestamp && record.attendance_type === 'dinasDiluar') ? new Date(record.timestamp).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) : '-'}</td>
                            <td>${waktuAbsenPulang}</td>
                            <td>
                                <button class="btn btn-info btn-sm btn-selengkapnya" data-id="${record.id_absen}">Selengkapnya</button>
                            </td>
                        </tr>
                    `;
                    absenTableBody.append(row);
                });

                // Attach event listener for detail buttons
                $('.btn-selengkapnya').on('click', function() {
                    const recordId = $(this).data('id');
                    const record = data.find(r => r.id_absen === recordId);
                    if (record) {
                        // Populate modal with record data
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

                        const selfieSrc = record.selfie_path ? record.selfie_path : 'placeholder.jpg';
                        $('#modalSelfie').attr('src', selfieSrc);

                        $('#modalSuratDinas').hide().attr('src', '');
                        $('#modalSuratSakit').hide().attr('src', '');
                        $('#noDocument').hide();

                        if (record.surat_dinas_path) {
                            $('#modalSuratDinas').attr('src', record.surat_dinas_path).show();
                        } else if (record.surat_sakit_path) {
                            $('#modalSuratSakit').attr('src', record.surat_sakit_path).show();
                        } else {
                            $('#noDocument').show();
                        }

                        var detailModal = new bootstrap.Modal(document.getElementById('detailModal'));
                        detailModal.show();
                    }
                });
            }

            function updateSummary(data) {
                let hadirCount = 0;
                let sakitCount = 0;
                let izinCount = 0;
                let alpaCount = 0;

                // For 'Alpa', you'd typically need to compare with expected workdays,
                // which requires more complex logic (e.g., getting all days in the month,
                // checking holidays, then seeing which days have no attendance record).
                // For simplicity here, we'll just count based on absence types provided.
                // A true 'Alpa' would be a day without any 'Masuk', 'dinasDiluar', 'izin', or 'sakit' record.

                data.forEach(record => {
                    if (record.attendance_type === 'Masuk' || record.attendance_type === 'dinasDiluar') {
                        hadirCount++;
                    } else if (record.attendance_type === 'sakit') {
                        sakitCount++;
                    } else if (record.attendance_type === 'izin') {
                        izinCount++;
                    }
                    // 'Alpa' calculation is more complex and usually involves checking days *without* records.
                    // For demo, we'll just show counts for existing records.
                });

                $('#summaryHadir').text(hadirCount);
                $('#summarySakit').text(sakitCount);
                $('#summaryIzin').text(izinCount);
                $('#summaryAlpa').text(alpaCount); // This will always be 0 with current logic
            }


            // Filter logic
            $('#applyFilter').on('click', function() {
                const monthYear = $('#filterMonthYear').val(); // Format: YYYY-MM
                const filters = {};
                if (monthYear) {
                    filters.month = monthYear.substring(5, 7); // Get MM
                    filters.year = monthYear.substring(0, 4); // Get YYYY
                }
                loadAbsenData(filters);
            });

            $('#resetFilter').on('click', function() {
                const today = new Date();
                const currentMonth = (today.getMonth() + 1).toString().padStart(2, '0');
                const currentYear = today.getFullYear();
                $('#filterMonthYear').val(`${currentYear}-${currentMonth}`);
                loadAbsenData(); // Load data for current month/year
            });

            // Initial data load for current month/year
            loadAbsenData({
                month: currentMonth,
                year: currentYear
            });
        });
    </script>
</body>

</html>