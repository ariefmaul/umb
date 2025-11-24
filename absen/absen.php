<?php
include("koneksi.php");
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: index.php");
    exit();
}
$id = $_SESSION['user_id'];
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header("Location: logout.php");
    exit();
}
date_default_timezone_set("Asia/Jakarta");

// Corrected date formats for Indonesian output
$hariIndo = array(
    'Minggu',
    'Senin',
    'Selasa',
    'Rabu',
    'Kamis',
    'Jumat',
    'Sabtu'
);

$bulanIndo = array(
    1 => 'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember'
);

$hari = $hariIndo[date('w')];
$tanggal = date('d');
$bulan = $bulanIndo[date('n')];
$tahun = date('Y');

$jam = date('H:i');

$pulang = $jam > '14.40';
$formatTanggal = "$hari, $tanggal $bulan $tahun";
$tanggal_asli = date("Y-m-d");
$get_akun = $conn->query("SELECT * FROM absen_records WHERE user_id = '$id' AND tanggal = '$tanggal_asli'");
// $absen = $get_akun->fetch_assoc();
$get = $conn->query("SELECT * FROM pengaturan_absen WHERE id = 1");
$pengaturan = $get->fetch_array();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Absen</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assets/cropped-LOGO-UNIVERSITAS-MAYASARI-BAKTI-png.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.0/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
    body {
        font-family: 'Inter', sans-serif;
    }

    .container {
        width: 100%;
        height: 100%;
        margin: auto;
        background-color: #F3F4F6;
        padding-bottom: 90px;
        /* Adjusted to prevent footer overlap */
    }

    .image {
        background-color: #D9D9D9;
        height: 215px;
        width: 21.4rem;
        border: 1px solid #ccc;
        border-radius: 10px;
        overflow: hidden;
        /* Ensure image doesn't overflow rounded corners */
    }

    .image img {
        height: 100%;
        width: 100%;
        object-fit: cover;
        border-radius: 10px;
    }

    .btn-status {
        background-color: #e0e0e0;
        color: #ffffff;
        border: none;
        padding: 10px 32px;
        border-radius: 6px;
        font-size: 14px;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .btn-status.active {
        background-color: #0dcaf0;
        color: white;
    }

    .dropdown {
        width: 100%;
        height: 40px;
        max-width: 342px;
        margin: auto;
    }

    .footer {
        position: fixed;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 290px;
        height: 50px;
        background-color: #1F2029;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 28px;
        box-shadow: 0 -1px 5px rgba(0, 0, 0, 0.2);
        z-index: 100;
        border-radius: 100px;
    }

    .footer-icon button {
        background: none;
        border: 2px solid transparent;
        color: white;
        font-size: 26px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .footer-icon button:hover {
        color: #4E9E74;
    }

    .footer-icon button.active-footer {
        color: #00A635;
        transform: scale(1.1);
    }

    /* Set initial display to none for conditional containers */
    #manualTimeContainer,
    #deskripsiTugasContainer,
    #nomorSuratContainer,
    #uploadSuratContainer,
    #sakitContainer,
    #izinContainer {
        display: none;
    }

    #locationStatus {
        font-size: 0.8rem;
        text-align: center;
        display: block;
        margin-top: 5px;
    }

    #locationStatus.text-success {
        color: #28a745;
    }

    #locationStatus.text-danger {
        color: #dc3545;
    }
    </style>
</head>

<body data-page="absen">

    <div class="container">
        <!-- <div class="d-flex justify-content-center pt-3">
                  <img src="../assets/logo/umb_logo.png" alt="" width="80px">
            </div> -->
        <div class="d-flex justify-content-center align-items-center pt-4">
            <?php
            if ($jam >= $pengaturan['pulang'] && $get_akun->num_rows > 0) {
                echo '<h3 class="fw-bold text-center text-success">ABSEN PULANG</h3>';
            } else {
                echo '<h3 class="fw-bold text-center text-success">ABSEN MASUK</h3>';
            }
            ?>
        </div>
        <p class="fw-semibold mt-3 text-center"> <?php echo $formatTanggal ?> | Waktu:
            <span id="jamSekarang"></span>
        </p>

        <script>
        // Fungsi untuk memperbarui jam secara real-time
        function updateJam() {
            const now = new Date();
            const jam = now.getHours().toString().padStart(2, '0');
            const menit = now.getMinutes().toString().padStart(2, '0');
            const detik = now.getSeconds().toString().padStart(2, '0');
            document.getElementById('jamSekarang').innerText = jam + '.' + menit + '.' + detik;
        }

        // Memperbarui jam setiap 1 detik
        setInterval(updateJam, 1000);
        updateJam(); // Tampilkan pertama kali tanpa menunggu 1 detik
        </script>

        <div class="d-flex justify-content-center">
            <div class="image d-flex-justify-content-center">
                <!-- <p>ini bagian kamera</p> -->
                <img id="preview" src="" alt="Preview Foto" style="display: none;">
            </div>
        </div>
        <div class="d-flex flex-column align-items-center">
            <div class="btn-camera mt-3">
                <input type="file" accept="image/*" capture="user" id="cameraInput" style="display: none;"
                    onchange="previewImage(event)">
                <button class="btn btn-primary" style="width: 342px; height: 47px;"
                    onclick="document.getElementById('cameraInput').click();" type="button">
                    <i class="fa fa-camera" style="font-size: 22px;"></i>&nbsp;&nbsp;&nbsp;Ambil Selfie
                </button>
            </div>

            <div class="d-flex mt-3 gap-2">
                <button id="dinasDiluar" class="btn-status">Dinas Diluar</button>
                <button id="izin" class="btn-status">Izin</button>
                <button id="sakit" class="btn-status">Sakit</button>
            </div>
            <?php
            // if ($pulang == true) {
            //       echo '';
            // } else {
            echo '<div class="dropdown mt-3 mb-4" id="jamKerjaContainer">
                        <label class="fw-semibold mb-1 ms-2" for="jamKerjaSelect">Jam Kerja</label>
                        <select class="form-select" id="jamKerjaSelect">
                              <option value="" disabled selected hidden class="fw-semibold">Pilih Jam Kerja</option>
                              <option value="Di Dalam Jam Kerja">Didalam Jam Kerja</option>
                              <option value="Di Luar Jam Kerja">Diluar Jam Kerja </option>
                        </select>
                  </div>';
            // }
            ?>
            <div class="mt-3" style="width: 340px;" id="manualTimeContainer">
                <div class="text-center">
                    <label class="mb-2 d-block fw-semibold">Absen Waktu Manual</label>
                    <div class="input-group mb-3 justify-content-center">
                        <input type="time" class="form-control text-center" id="manualTime"
                            placeholder="Masukkan Waktu Manual">
                    </div>
                </div>
            </div>
            <div class="mt-3" style="width: 340px;" id="deskripsiTugasContainer">
                <div class="deskripsi">
                    <label class="ms-1 d-block fw-semibold">Deskripsi Tugas</label>
                    <textarea class="form-control" id="deskripsiTugas" placeholder="Contoh: Menghadiri rapat" rows="3"
                        style="max-width: 340px;"></textarea>
                </div>
            </div>
            <div class="nomor-surat mt-3" id="nomorSuratContainer" style="width: 340px;">
                <label class="ms-1 d-block fw-semibold">Nomor Surat</label>
                <input type="text" class="form-control" id="nomorSurat" placeholder="" style="max-width: 340px;">
            </div>
            <div class="mt-3" id="uploadSuratContainer" style="width: 340px; background-color: #FFFFFF;">
                <label for="uploadSuratDinas"
                    class="d-flex justify-content-between align-items-center border rounded px-3 py-2"
                    style="cursor: pointer;">
                    <span class="fw-medium" id="uploadSuratDinasText">Upload Dokumen Surat</span>
                    <i class="fa-solid fa-arrow-up-from-bracket"></i>
                </label>
                <input type="file" id="uploadSuratDinas" accept=".pdf,.doc,.docx" style="display: none;">
            </div>
            <div class="mt-3 bg-white" id="sakitContainer" style="width: 340px;">
                <label for="uploadSuratSakit"
                    class="d-flex justify-content-between align-items-center border rounded px-3 py-2"
                    style="cursor: pointer;">
                    <span class="fw-medium" id="uploadSuratSakitText">Upload Surat Dokter</span>
                    <i class="fa-solid fa-arrow-up-from-bracket"></i>
                </label>
                <input type="file" id="uploadSuratSakit" accept=".pdf,.doc,.docx" style="display: none;">
            </div>
            <div class="mt-3" style="width: 340px;" id="izinContainer">
                <div class="izin">
                    <label class="ms-2 d-block fw-semibold">Izin Kepada</label>
                    <input type="text" id="izinKepada" class="form-control" placeholder="" style="max-width: 340px;">
                </div>
                <div class="mt-3" id="alasanIzinContainer">
                    <label class="ms-2 d-block fw-semibold">Alasan Izin:</label>
                    <textarea class="form-control" id="alasanIzin" placeholder="Misal: Acara keluarga " rows="4"
                        style="max-width: 340px;"></textarea>
                </div>
            </div>
            <div class="mt-4" style="width: 340px;">
                <div class="location">
                    <label class="ms-1 d-block fw-semibold">Lokasi Absen</label>
                    <input type="text" class="form-control text-center" id="locationInput"
                        placeholder="Mendeteksi lokasi..." disabled>
                    <span id="locationStatus" class="text-center d-block mt-2"></span>
                </div>
            </div>
            <div class="d-flex mt-5 mb-5 justify-content-center" id="dalamButtons">
                <button class="btn btn-success" type="submit" id="submitAbsenDalam"
                    style="width: 330px; height: 47px;"><span class="fw-bold" style="font-size: 16px;">Kirim
                        Absen</span></button>
            </div>
            <div class="d-flex d-none mt-4 mb-5 justify-content-center" style="gap: 41px;" id="luarButtons">
                <button class="btn btn-success" type="submit" id="submitAbsenLuar"
                    style="width: 330px; height: 47px;"><span class="fw-bold" style="font-size: 16px;">Kirim
                        Absen</span></button>
            </div>
        </div>
    </div>
    <div class="footer col">
        <div class="footer-icon">
            <button id="btnHome"><i class="fa-solid fa-house"></i></button>
        </div>
        <div class="footer-icon">
            <button id="btnRekap"><i class="fa-solid fa-rectangle-list"></i></button>
        </div>
        <div class="footer-icon">
            <button id="btnProfile"><i class="fa-solid fa-circle-user"></i></button>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.0/dist/sweetalert2.min.js"></script>
    <?php
    $query =
        $conn->query("SELECT * FROM pengaturan_absen");
    $pil = $query->fetch_assoc();
    ?>
    <script>
    // ========================
    // Konstanta & Variabel Global
    // ========================
    const UMB_COORDINATES = {
        // lat: -7.3577166,
        // lng: 108.2294421
        lat: <?php echo $pil['lat'] ?>,
        lng: <?php echo $pil['lang'] ?>

    };
    const RADIUS_METER = <?php echo $pil['toleran'] ?>;

    let lokasiOtomatisDiluar = false;
    let statusAbsenDipilih = null;
    let userLocation = null;
    let selfieFile = null;
    let initialLoad = true;


    function calculateDistance(lat1, lon1, lat2, lon2) {
        const R = 6371e3; // metres
        const φ1 = lat1 * Math.PI / 180;
        const φ2 = lat2 * Math.PI / 180;
        const Δφ = (lat2 - lat1) * Math.PI / 180;
        const Δλ = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(Δφ / 2) ** 2 + Math.cos(φ1) * Math.cos(φ2) * Math.sin(Δλ / 2) ** 2;
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c;
    }

    function handleLocationError(error) {
        let errorMessage = '';
        switch (error.code) {
            case error.PERMISSION_DENIED:
                errorMessage = 'Akses lokasi ditolak oleh pengguna. Mohon izinkan akses lokasi untuk absen.';
                break;
            case error.POSITION_UNAVAILABLE:
                errorMessage = 'Informasi lokasi tidak tersedia.';
                break;
            case error.TIMEOUT:
                errorMessage = 'Permintaan lokasi timeout. Periksa koneksi internet Anda atau coba lagi.';
                break;
            default:
                errorMessage = 'Error tidak diketahui saat mendeteksi lokasi.';
        }
        $('#locationStatus').text(errorMessage).addClass('text-danger');
        $('#locationInput').val('Lokasi tidak terdeteksi');
        // Disable all status buttons if location cannot be determined
        $('.btn-status').prop('disabled', true);
        $('#submitAbsenDalam, #submitAbsenLuar, #saveDraft').prop('disabled', true); // Disable submit buttons
        Swal.fire({
            icon: 'error',
            title: 'Gagal Mendeteksi Lokasi',
            text: errorMessage,
            confirmButtonText: 'OK'
        });
    }

    function updateLocationUI(position) {
        userLocation = {
            lat: position.coords.latitude,
            lng: position.coords.longitude
        };
        const distance = calculateDistance(userLocation.lat, userLocation.lng, UMB_COORDINATES.lat, UMB_COORDINATES
            .lng);
        const distanceMeter = Math.round(distance);

        let newLokasiOtomatisDiluar = distanceMeter > RADIUS_METER; // True if outside
        let locationStatusChanged = (newLokasiOtomatisDiluar !== lokasiOtomatisDiluar);

        lokasiOtomatisDiluar = newLokasiOtomatisDiluar; // Update global variable

        if (lokasiOtomatisDiluar) { // Di luar kampus
            $('.btn-status').prop('disabled', false); // Aktifkan tombol status
            const jarak = distanceMeter - RADIUS_METER;
            $('#locationInput').val('Diluar UMB (sekitar ' + jarak + ' Meter)');
            $('#locationStatus').text('Anda berada di luar area kampus')
                .removeClass('text-success').addClass('text-danger');

            $('#jamKerjaContainer').hide(); // Sembunyikan jam kerja
            $('#jamKerjaSelect').prop('disabled', true);

            $('#dalamButtons').addClass('d-none'); // Sembunyikan tombol 'Dalam'
            $('#luarButtons').removeClass('d-none'); // Tampilkan tombol 'Luar'

            if (locationStatusChanged || (initialLoad && statusAbsenDipilih === null)) {
                setStatus(document.getElementById('dinasDiluar'));
            } else if (statusAbsenDipilih === null) {
                setStatus(document.getElementById('dinasDiluar'));
            }


        } else { // Dalam kampus
            $('.btn-status').prop('disabled', true).removeClass(
                'active');
            $('#locationInput').val('Universitas Mayasari Bakti');
            $('#locationStatus').text('Anda berada dalam area kampus (' + distanceMeter + ' m dari pusat UMB)')
                .removeClass('text-danger').addClass('text-success');

            $('#jamKerjaContainer').show(); // Tampilkan jam kerja
            $('#jamKerjaSelect').prop('disabled', false);

            $('#luarButtons').addClass('d-none'); // Sembunyikan tombol 'Luar'
            $('#dalamButtons').removeClass('d-none'); // Tampilkan tombol 'Dalam'

            // Jika lokasi berubah ke dalam kampus, atau ini load awal dan sudah di dalam,
            // kita perlu mereset form dan memastikan statusnya "Masuk" (via jam kerja dropdown)
            if (locationStatusChanged || (initialLoad && statusAbsenDipilih === null)) {
                resetFormStatus(); // Reset form karena masuk mode "Dalam Kampus"
                statusAbsenDipilih = null; // Clear selected status
                // Set dropdown ke default atau kosongkan
                $('#jamKerjaSelect').val('');
            }
        }

        // Aktifkan/nonaktifkan tombol submit BERSADARKAN apakah ada selfie dan lokasi
        if (selfieFile && userLocation) {
            $('#submitAbsenDalam, #submitAbsenLuar, #saveDraft').prop('disabled', false);
        } else {
            $('#submitAbsenDalam, #submitAbsenLuar, #saveDraft').prop('disabled', true);
        }

        initialLoad = false; // Set flag to false after initial location check
    }

    // ========================
    // Form & UI Logic
    // ========================
    // Fungsi ini bertanggung jawab untuk mereset dan menyembunyikan semua field kondisional
    function resetFormStatus() {
        // Sembunyikan semua container field kondisional
        $('#deskripsiTugasContainer, #nomorSuratContainer, #uploadSuratContainer, #sakitContainer, #izinContainer,#manualTimeContainer ')
            .hide();

        // Nonaktifkan dan bersihkan semua field input kondisional
        $('#deskripsiTugas, #nomorSurat, #manualTime, #izinKepada, #alasanIzin')
            .val('')
            .prop('disabled', true);

        // Reset input file dan teks labelnya
        $('#uploadSuratDinas').val('');
        $('#uploadSuratDinasText').text('Upload Dokumen Surat');
        $(
            '#uploadSuratSakit').val('');
        $('#uploadSuratSakitText').text('Upload Surat Dokter');

        // Reset pilihan jam kerja (jika terlihat)
        $('#jamKerjaSelect').val('');
    }

    // Fungsi ini mengatur tampilan field berdasarkan status absen yang dipilih
    function setStatus(button) {
        // Jika berada di dalam kampus dan mencoba memilih Dinas Diluar/Izin/Sakit
        if (!lokasiOtomatisDiluar && (button.id === 'dinasDiluar' || button.id === 'izin' || button.id ===
                'sakit')) {
            Swal.fire({
                icon: 'info',
                title: 'Tidak Diperlukan',
                text: 'Saat Anda berada di dalam area kampus, status absen otomatis adalah "Masuk". Pilihan Dinas Diluar/Izin/Sakit tidak relevan.',
                confirmButtonText: 'OK'
            });
            return; // Jangan lanjutkan
        }

        // Hapus kelas 'active' dari semua tombol status
        $('.btn-status').removeClass('active');
        // Tambahkan kelas 'active' ke tombol yang baru saja diklik
        $(button).addClass('active');

        const status = button.id;

        // Jika status yang dipilih SAMA dengan status sebelumnya, JANGAN RESET FORM
        if (statusAbsenDipilih === status) {
            // console.log("Status is the same, not resetting form.");
            return; // Jangan reset form jika status tidak berubah
        }

        statusAbsenDipilih = status; // Simpan status yang dipilih

        // Lakukan reset form HANYA ketika status berubah
        resetFormStatus();

        $('#dalamButtons').addClass('d-none'); // Sembunyikan tombol default
        $('#luarButtons').addClass('d-none'); // Sembunyikan tombol luar

        if (status === 'dinasDiluar') {
            $('#deskripsiTugasContainer, #nomorSuratContainer, #uploadSuratContainer, #manualTimeContainer')
                .show();
            $('#deskripsiTugas, #nomorSurat, #manualTime').prop('disabled', false);

            $('#luarButtons').removeClass('d-none'); // Tampilkan tombol "Simpan Draft" dan "Kirim Absen"
            $('#jamKerjaContainer').hide(); // Sembunyikan jam kerja untuk dinas diluar

        } else if (status === 'izin') {
            $('#izinContainer').show();
            $('#izinKepada, #alasanIzin').prop('disabled', false);

            $('#dalamButtons').removeClass('d-none'); // Tampilkan satu tombol "Kirim Absen"
            $('#jamKerjaContainer').hide(); // Sembunyikan jam kerja untuk izin

        } else if (status === 'sakit') {
            $('#sakitContainer').show();
            $('#uploadSuratSakit').prop('disabled', false);

            $('#dalamButtons').removeClass('d-none'); // Tampilkan satu tombol "Kirim Absen"
            $('#jamKerjaContainer').hide(); // Sembunyikan jam kerja untuk sakit
        }
    }

    // Preview image function
    window.previewImage = function(event) {
        const file = event.target.files[0];
        if (file) {
            selfieFile = file; // Store the file
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#preview').attr('src', e.target.result).show();
                $('#btnUlangSelfie').prop('disabled', false);
                // Enable submit buttons if location is also detected
                if (userLocation) {
                    $('#submitAbsenDalam, #submitAbsenLuar, #saveDraft').prop('disabled', false);
                }
            };
            reader.readAsDataURL(file);
        } else {
            selfieFile = null; // Clear the file
            $('#preview').hide();
            $('#btnUlangSelfie').prop('disabled', true);
            $('#submitAbsenDalam, #submitAbsenLuar, #saveDraft').prop('disabled',
                true); // Disable submit if no photo
        }
    };

    // ========================
    // Semua logika dalam satu $(document).ready
    // ========================
    $(document).ready(function() {
        // Navigasi tombol footer
        $('#btnHome').click(() => window.location.href = 'absen.php');
        $('#btnRekap').click(() => window.location.href = 'rekap_absen.php');
        $('#btnProfile').click(() => window.location.href = 'profile.php');

        // Deteksi halaman aktif
        const currentPage = $('body').data('page');
        if (currentPage === 'absen') $('#btnHome').addClass('active-footer');
        if (currentPage === 'rekap') $('#btnRekap').addClass('active-footer');
        if (currentPage === 'profile') $('#btnProfile').addClass('active-footer');

        // Event listeners for status buttons
        $('#dinasDiluar').on('click', function() {
            setStatus(this);
        });
        $('#izin').on('click', function() {
            setStatus(this);
        });
        $('#sakit').on('click', function() {
            setStatus(this);
        });

        // Ulang selfie
        $('#btnUlangSelfie').on('click', function() {
            $('#cameraInput').val(''); // Clear the file input
            selfieFile = null; // Clear the stored file
            $('#preview').hide();
            $(this).prop('disabled', true);
            // Disable submit buttons if no photo
            $('#submitAbsenDalam, #submitAbsenLuar, #saveDraft').prop('disabled', true);
            // Reset form to initial state when selfie is reset
            resetFormStatus();
            // Re-evaluate location status to re-enable correct UI elements
            // (This might trigger the default 'Dinas Diluar' if outside)
            if (userLocation) { // Re-check current location after resetting selfie
                updateLocationUI({
                    coords: {
                        latitude: userLocation.lat,
                        longitude: userLocation.lng
                    }
                });
            }
        });

        // Update file input label when a file is chosen
        $('#uploadSuratDinas').on('change', function() {
            const fileName = $(this).val().split('\\').pop();
            $('#uploadSuratDinasText').text(fileName ? fileName : 'Upload Dokumen Surat');
        });

        $('#uploadSuratSakit').on('change', function() {
            const fileName = $(this).val().split('\\').pop();
            $('#uploadSuratSakitText').text(fileName ? fileName : 'Upload Surat Dokter');
        });


        // Deteksi lokasi saat halaman dimuat
        if (navigator.geolocation) {
            $('#locationStatus').text('Mendeteksi lokasi...');
            navigator.geolocation.watchPosition(
                updateLocationUI, // Panggil updateLocationUI saat ada pembaruan posisi
                handleLocationError, {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        } else {
            $('#locationStatus').text('Browser tidak mendukung geolocation. Tidak bisa absen otomatis.')
                .addClass('text-danger');
            Swal.fire({
                icon: 'error',
                title: 'Geolocation Tidak Didukung',
                text: 'Browser Anda tidak mendukung deteksi lokasi. Anda mungkin tidak dapat menggunakan fitur absen ini.',
                confirmButtonText: 'OK'
            });
            // Disable all form elements if geolocation isn't supported
            $('input, select, textarea, button[type="submit"]').prop('disabled', true);
        }

        // ========================
        // Form Submission (AJAX)
        // ========================
        $('#submitAbsenDalam, #submitAbsenLuar, #saveDraft').on('click', function(
            e) { // Gabungkan event listener
            e.preventDefault(); // Mencegah submit form default

            const buttonId = $(this).attr('id');
            const isDraft = (buttonId === 'saveDraft');

            // Validasi dasar
            if (!selfieFile) {
                Swal.fire('Peringatan!', 'Anda harus mengambil selfie terlebih dahulu.', 'warning');
                return;
            }
            if (!userLocation) {
                Swal.fire('Peringatan!',
                    'Lokasi Anda belum terdeteksi. Mohon tunggu atau periksa pengaturan lokasi Anda.',
                    'warning');
                return;
            }

            let absenData = new FormData();
            absenData.append('action', 'submit_absen');
            absenData.append('selfie', selfieFile);
            absenData.append('latitude', userLocation.lat);
            absenData.append('longitude', userLocation.lng);
            absenData.append('lokasi_otomatis_diluar', lokasiOtomatisDiluar ? 'true' : 'false');
            absenData.append('status_absen', statusAbsenDipilih ||
                'Masuk'); // Jika null (di dalam kampus), set 'Masuk'

            // Tambahkan field kondisional
            if (lokasiOtomatisDiluar) { // Jika di luar kampus
                if (statusAbsenDipilih === 'dinasDiluar') {
                    const deskripsiTugas = $('#deskripsiTugas').val();
                    const nomorSurat = $('#nomorSurat').val().trim();
                    const uploadSuratDinasFile = $('#uploadSuratDinas')[0].files[0];
                    const manualTime = $('#manualTime').val().trim();

                    if (!isDraft) { // Validasi ketat hanya jika bukan draft
                        if (!deskripsiTugas) {
                            Swal.fire('Peringatan!',
                                'Deskripsi Tugas harus diisi untuk Dinas Diluar.',
                                'warning');
                            return;
                        }
                        if (!nomorSurat) {
                            Swal.fire('Peringatan!', 'Nomor Surat harus diisi untuk Dinas Diluar.',
                                'warning');
                            return;
                        }
                        if (!manualTime) {
                            Swal.fire('Peringatan!', 'Waktu Manual harus diisi untuk Dinas Diluar.',
                                'warning');
                            return;
                        }
                        if (!uploadSuratDinasFile) {
                            Swal.fire('Peringatan!',
                                'Dokumen Surat harus diunggah untuk Dinas Diluar.',
                                'warning');
                            return;
                        }
                    }
                    absenData.append('deskripsi_tugas', deskripsiTugas);
                    absenData.append('nomor_surat', nomorSurat);
                    if (uploadSuratDinasFile) absenData.append('upload_surat_dinas',
                        uploadSuratDinasFile);
                    absenData.append('manual_time', manualTime);

                } else if (statusAbsenDipilih === 'izin') {
                    const izinKepada = $('#izinKepada').val().trim();
                    const alasanIzin = $('#alasanIzin').val();

                    if (!izinKepada) {
                        Swal.fire('Peringatan!', 'Kolom "Izin Kepada" harus diisi.', 'warning');
                        return;
                    }
                    if (!alasanIzin) {
                        Swal.fire('Peringatan!', 'Alasan Izin harus diisi.', 'warning');
                        return;
                    }
                    absenData.append('izin_kepada', izinKepada);
                    absenData.append('alasan_izin', alasanIzin);

                } else if (statusAbsenDipilih === 'sakit') {
                    const uploadSuratSakitFile = $('#uploadSuratSakit')[0].files[0];
                    if (!uploadSuratSakitFile) {
                        Swal.fire('Peringatan!',
                            'Dokumen Surat Dokter harus diunggah untuk status Sakit.', 'warning'
                        );
                        return;
                    }
                    absenData.append('upload_surat_sakit', uploadSuratSakitFile);
                }
            } else { // Jika di dalam kampus
                const jamKerja = $('#jamKerjaSelect').val();
                if (!jamKerja) {
                    Swal.fire('Peringatan!', 'Pilih "Jam Kerja" terlebih dahulu.', 'warning');
                    return;
                }
                absenData.append('jam_kerja', jamKerja);
                // Status absen sudah diset 'Masuk' secara default di atas jika lokasiOtomatisDiluar false
            }

            // Tambahkan flag is_draft
            absenData.append('is_draft', isDraft ? 'true' : 'false');


            Swal.fire({
                title: 'Memproses Absen...',
                text: 'Mohon tunggu sebentar.',
                didOpen: () => {
                    Swal.showLoading();
                },
                allowOutsideClick: false
            });

            // Asumsi Anda memiliki skrip PHP untuk menangani pengiriman
            $.ajax({
                url: 'submit_absen.php',
                type: 'POST',
                data: absenData,
                processData: false,
                contentType: false,

                success: function(response) {
                    // alert(response);
                    Swal.close();
                    if (response.status === 'success') {
                        Swal.fire('Berhasil!', response.message, 'success')
                            .then(() => {
                                window.location.reload();
                            });
                    } else {
                        Swal.fire(response.message, response.data, response.status);
                    }
                },
                error: function(xhr, status, error) {
                    Swal.close();
                    Swal.fire('Error Koneksi!',
                        'Terjadi kesalahan saat mengirim data. Silakan coba lagi. Status: ' +
                        status + ', Error: ' + error, 'error');
                }
            });
        });

    });
    </script>
</body>

</html>