<?php
session_start();
if (isset($_SESSION['login']) && $_SESSION['login'] == true) {
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/font/css/all.min.css">
    <link rel="shortcut icon" href="../assets/logo/umb_logo.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Istok+Web&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            background: url('../assets/logo/background.png') no-repeat center center;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            width: 100%;
            max-width: 438px;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .form-group {
            text-align: left;
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
        }

        .form-group input[type="text"],
        .form-group input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #20a165;
            border-radius: 5px;
        }

        .btn-login {
            background: linear-gradient(to right, #0f7a63ff, rgba(0, 77, 166, 1));
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            font-size: 16px;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .password-wrapper {
            position: relative;
        }

        .show-password {
            position: absolute;
            right: 15px;
            top: 40px;
            cursor: pointer;
        }

        .alert {
            transition: all 0.5s ease-in-out;
            font-size: 14px;
            text-align: left;
        }

        @keyframes jump {

            0%,
            100% {
                transform: translateY(0);
            }

            30% {
                transform: translateY(-18px);
            }
        }

        #jumping-text .jump {
            display: inline-block;
            animation: jump 1.2s infinite;
        }

        <?php for ($i = 1; $i <= 18; $i++): ?>#jumping-text .jump:nth-child(<?= $i ?>) {
            animation-delay: <?= ($i - 1) * 0.08 ?>s;
        }

        <?php endfor;
        ?>
    </style>
</head>

<body>
    <!-- Loading Overlay -->
    <div id="loading-overlay"
        style="display:none; position:fixed;z-index:9999;top:0;left:0;width:100vw;height:100vh;background:rgba(0, 72, 166, 0.85);display:flex;flex-direction:column;align-items:center;justify-content:center;">
        <img src="assets/logo/umb_logo.png" alt="" width="110" class="mb-3">
        <div id="jumping-text"
            style="font-size:38px;font-weight:bold;color:white;letter-spacing:2px;display:flex;gap:2px;">
            <span class="jump">T</span><span class="jump">u</span><span class="jump">n</span><span
                class="jump">g</span><span class="jump">g</span><span class="jump">u</span>
            <span style="width:10px;"></span>
            <span class="jump">S</span><span class="jump">e</span><span class="jump">b</span><span
                class="jump">e</span><span class="jump">n</span><span class="jump">t</span><span
                class="jump">a</span><span class="jump">r</span><span class="jump">.</span><span class="jump">.</span>
        </div>
    </div>

    <!-- Login Container -->
    <div class="login-container">
        <img src="../assets/logo/umb_logo.png" alt="Logo Universitas" style="width: 123px; margin-bottom: 10px;" />
        <h2 style="font-size: 34px;"><b>Login SIAKAD</b></h2>

        <?php if (isset($_GET['ket']) && $_GET['ket'] == 'gagal'): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Login Gagal!</strong> Username atau kata sandi salah.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php else: ?>
            <p style="font-size: 16px; font-weight: 600;">Silakan login untuk melanjutkan</p>
        <?php endif; ?>

        <form action="proses_login.php" method="post">
            <div class="form-group">
                <label>Nama Pengguna</label>
                <input type="text" name="username" class="form-control" placeholder="Masukan Nama Pengguna" />
            </div>
            <div class="form-group password-wrapper">
                <label>Kata Sandi</label>
                <input type="password" name="password" id="password" placeholder="Masukan Kata Sandi" />
                <span class="show-password" onclick="show()"><i class="fa-solid fa-eye-slash" id="icon"></i></span>
            </div>
            <button type="submit" class="btn-login">Login</button>
        </form>
    </div>

    <!-- Script -->
    <script src="../assets/js/jquery.js"></script>
    <script src="../assets/font/js/all.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function show() {
            const input = document.getElementById("password");
            const icon = document.getElementById("icon");
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            } else {
                input.type = 'password';
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            }
        }

        $(function() {
            $('form[action="proses_login.php"]').on('submit', function(e) {
                e.preventDefault();
                $('#loading-overlay').fadeIn(500);
                setTimeout(() => {
                    this.submit();
                }, 1000);
            });
            $('#loading-overlay').hide();
        });

        // Auto-hide alert after 4 seconds
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('fade');
            }
        }, 4000);
    </script>
</body>

</html>