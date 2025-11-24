<?php
session_start();
if ($_SESSION['login'] != true) {
    header("location: index.php");
    exit;
}
include("../koneksi.php");
$id = $_SESSION['user_id'];

$data = $conn->query("SELECT * FROM users WHERE id = $id");
$user = $data->fetch_array();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F3F4F6;
        }

        .profile-wrapper {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background-color: #6C757D;
            overflow: hidden;
            cursor: pointer;
            position: relative;
        }

        .profile-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;

        }

        #defaultIcon {
            font-size: 50px;
            color: #FFFFFF;
            position: absolute;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 290px;
            height: 25px;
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

        .overlay-edit {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #fff;
            z-index: 9999;
            transform: translateX(100%);
            transition: transform 0.3s ease;
        }

        .overlay-edit.active {
            transform: translateX(0);
        }

        .overlay-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 16px;
            font-size: 16px;
        }

        .overlay-body {
            padding: 16px;
            position: relative;
        }

        .toggle-eye {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
        }
    </style>
</head>

<body data-page="profile">
    <div class="container py-4">
        <h3 class="fw-semibold text-center">Profile</h3>
        <div class="d-flex justify-content-center mt-3 mb-3">
            <div class="profile-wrapper d-flex justify-content-center align-items-center">
                <img src="<?php echo '../' . $user['foto']; ?>" alt="Profile" id="profileImage" style="cursor:pointer;">
            </div>
        </div>

        <div class="d-flex flex-column align-items-center mt-2">
            <div class="form-group mt-3">
                <label class="fw-semibold ms-1">Nama</label>
                <button data-type="text" id="nama" type="button" disabled
                    class="text-start btn btn-light rounded-3 fw-medium editable-btn"
                    style="background-color: #FFFFFF; width: 357px;">
                    <?php echo $user['nama'] ?>
                </button>
            </div>
            <div class=" form-group mt-3">
                <label class="fw-semibold ms-1">Username</label>
                <button data-type="text" id="username" type="button"
                    class="text-start btn btn-light rounded-3 fw-medium editable-btn"
                    style="background-color: #FFFFFF; width: 357px;">
                    <?php echo $user['username'] ?>
                </button>
            </div>
            <div class="form-group mt-3">
                <label class="fw-semibold ms-1">Password</label>
                <button data-type="password" id="password" type="button"
                    class="text-start btn btn-light rounded-3 fw-medium editable-btn"
                    style="background-color: #FFFFFF; width: 357px;">
                    Klik jika ingin merubah password
                </button>
            </div>
            <div class="form-group mt-3">
                <label class="fw-semibold ms-1">Jabatan</label>
                <button data-type="select" id="homebase" type="button" disabled
                    class="text-start btn btn-light rounded-3 fw-medium editable-btn"
                    style="background-color: #FFFFFF; width: 357px;">
                    <?php echo $user['jabatan'] ?>
                </button>
            </div>
        </div>

        <div class="d-flex mt-5 mb-5 justify-content-center">
            <button type="button" id="btnLogout" class="btn btn-danger" style="width: 342px; height: 41px;">
                <span class="fw-bold" style="font-size: 18px;">LOGOUT</span>
            </button>
        </div>
    </div>



    <!-- Overlay Edit -->
    <div class="overlay-edit" id="overlayEdit">
        <div class="overlay-header fw-semibold">
            <p id="btnCancel">Batal</p>
            <span id="overlayTitle">Edit</span>
            <p id="btnSave">Selesai</p>
        </div>
        <div class="overlay-body">
            <input type="text" id="editInput" class="form-control d-none">
            <select id="editSelect" class="form-select d-none">
                <?php
                $jabatan_query = $conn->query("SELECT DISTINCT jabatan FROM users WHERE jabatan != ''");
                while ($jabatan = $jabatan_query->fetch_assoc()) {
                    echo '<option value="' . $jabatan['jabatan'] . '">' . $jabatan['jabatan'] . '</option>';
                }
                ?>
            </select>
            <i class="fa-solid fa-eye toggle-eye d-none me-4"></i>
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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            $('#btnHome').click(() => window.location.href = 'absen.php');
            $('#btnRekap').click(() => window.location.href = 'rekap_absen.php');
            $('#btnProfile').click(() => window.location.href = 'profile.php');

            const currentPage = $('body').data('page');
            if (currentPage === 'absen') $('#btnHome').addClass('active-footer');
            if (currentPage === 'rekap') $('#btnRekap').addClass('active-footer');
            if (currentPage === 'profile') $('#btnProfile').addClass('active-footer');

            $('#btnLogout').click(function() {
                Swal.fire({
                    title: 'Apakah Anda yakin ingin logout?',

                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Logout',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'logout.php';
                    }
                });
            });

            let currentTarget = null;
            const overlay = $('#overlayEdit');
            const editInput = $('#editInput');
            const editSelect = $('#editSelect');
            const overlayTitle = $('#overlayTitle');
            const toggleEye = $('.toggle-eye');

            $('.editable-btn').click(function() {
                currentTarget = $(this);
                const type = currentTarget.data('type');

                editInput.addClass('d-none');
                editSelect.addClass('d-none');
                toggleEye.addClass('d-none');

                overlayTitle.text(currentTarget.prev().text());

                if (type === 'text') {
                    editInput.attr('type', 'text').val(currentTarget.text().trim()).removeClass('d-none');
                } else if (type === 'password') {
                    editInput.attr('type', 'password').val('').removeClass('d-none');
                    toggleEye.removeClass('d-none');
                } else if (type === 'select') {
                    editSelect.val(currentTarget.text().trim()).removeClass('d-none');
                }

                overlay.addClass('active');
            });

            $('#btnCancel').click(function() {
                overlay.removeClass('active');
            });

            toggleEye.click(function() {
                const type = editInput.attr('type') === 'password' ? 'text' : 'password';
                editInput.attr('type', type);
                $(this).toggleClass('fa-eye-slash');
            });

            $('#btnSave').click(function() {
                if (!currentTarget) return;

                const type = currentTarget.data('type');
                let value = (type === 'select') ? editSelect.val() : editInput.val();

                currentTarget.text(value);
                overlay.removeClass('active');

                $.ajax({
                    url: 'update_profile.php',
                    method: 'POST',
                    data: {
                        field: currentTarget.attr('id'),
                        value: value
                    },
                    success: function(response) {
                        console.log(response);
                        Swal.fire('Berhasil!', 'Data berhasil diupdate.', 'success');
                    },
                    error: function() {
                        Swal.fire('Gagal!', 'Terjadi kesalahan saat mengupdate.', 'error');
                    }
                });
            });

            // Preview foto profil saat diklik
            $('#profileImage').click(function() {
                Swal.fire({
                    imageUrl: $(this).attr('src'),
                    imageAlt: 'Foto Profil',
                    showConfirmButton: false,
                    width: 350,
                    padding: '1em',
                    background: '#fff',
                });
            });
        });
    </script>
</body>

</html>