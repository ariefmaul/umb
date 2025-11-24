<?php
session_start();
if (isset($_SESSION['login']) && $_SESSION['login'] == True) {
    header("location: operator_absen.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Operator</title>
    <link rel="icon" href="../../assets/logo/umb_logo.png">
    <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, #00A635 0%, #f9fafb 100%);
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
        }

        .login-card {
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
            border-radius: 1.5rem;
            background: rgba(255, 255, 255, 0.95);
        }

        .logo {
            width: 80px;
            margin-bottom: 1rem;
        }
    </style>
</head>

<body>
    <div class="flex items-center justify-center min-h-screen">
        <div class="login-card p-8 md:p-12 w-full max-w-md">
            <div class="flex flex-col items-center mb-6">
                <img src="../../assets/logo/umb_logo.png" alt="Logo" class="logo">
                <h2 class="text-2xl font-bold text-green-700 mb-1">Operator Absen</h2>
                <p class="text-gray-500 text-sm mb-2">Universitas Mayasari Bakti</p>
            </div>

            <?php if (!empty($_SESSION['login_error'])): ?>
                <div class="alert alert-danger text-center py-2">
                    <?= htmlspecialchars($_SESSION['login_error']); ?>
                </div>
                <?php unset($_SESSION['login_error']); ?>
            <?php endif; ?>

            <form method="post" action="proses_login.php" autocomplete="off">
                <div class="mb-4">
                    <label for="username" class="block text-gray-700 font-medium mb-1">Username</label>
                    <div class="relative">
                        <input type="text" id="username" name="username"
                            class="form-control pl-10 pr-3 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:outline-none w-full"
                            placeholder="Masukkan username" required>
                        <span class="absolute left-3 top-2.5 text-gray-400"><i class="fa fa-user"></i></span>
                    </div>
                </div>
                <div class="mb-6">
                    <label for="password" class="block text-gray-700 font-medium mb-1">Password</label>
                    <div class="relative">
                        <input type="password" id="password" name="password"
                            class="form-control pl-10 pr-3 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:outline-none w-full"
                            placeholder="Masukkan password" required>
                        <span class="absolute left-3 top-2.5 text-gray-400"><i class="fa fa-lock"></i></span>
                    </div>
                </div>
                <button type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded-lg transition duration-200 shadow-md">Login</button>
            </form>

            <div class="mt-6 text-center text-xs text-gray-400">
                &copy; <?= date('Y') ?> Universitas Mayasari Bakti
            </div>
        </div>
    </div>
</body>

</html>