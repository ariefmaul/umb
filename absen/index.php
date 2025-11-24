<?php


session_start();

if (isset($_SESSION['login']) && $_SESSION['login'] == True) {
      header("location: absen.php");
}

?>



<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Login</title>
      <link rel="stylesheet" href="assets/css/bootstrap.min.css">
      <link rel="stylesheet" href="assets/js/bootstrap.min.js">
      <link rel="stylesheet" href="assets/fontawesome/css/all.min.css">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css"
            integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.0/dist/sweetalert2.min.css">
      <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:wght@400;500;600;700&display=swap">

      <!-- Font Awesome 6.5.0 Free - lengkap regular + solid -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

      <style>
            body {
                  font-family: 'Poppins', sans-serif;
            }

            .container {
                  width: 100%;
                  height: 100%;


                  margin: auto;
                  background-color: #00A635;
                  padding: 0;

            }

            .container-login {
                  width: 100%;
                  height: auto;
                  background-color: white;
                  position: static;
                  margin-top: 55px;
                  clip-path: polygon(0 30%, 50% 0, 100% 30%, 100% 100%, 0 100%);
                  padding: 40px 20px;
                  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
                  z-index: 1;
            }

            .container-login>* {
                  position: relative;
                  z-index: 2;
            }



            .h2login {
                  color: #00A635;
            }



            input::placeholder {
                  font-size: 14px;
                  color: gray !important;
            }

            .toggle-password {
                  position: absolute;
                  top: 50%;
                  right: 12px;
                  transform: translateY(-50%);
                  cursor: pointer;
                  color: #555;
                  z-index: 10;
            }

            #passwordInput {
                  padding-right: 40px;
                  /* Ini WAJIB biar teks tidak nutupin icon */
            }

            .btn-login {
                  color: white;
                  width: 327px;
                  height: 44px;
                  border-radius: 5px;
                  background-color: #00A635;
                  border: none;
                  transition: all 0.1s ease;

            }


            .btn-login:hover {
                  border: 2px solid #333
            }
      </style>
</head>

<body>
      <div class="container">

            <!-- Header -->
            <div class="d-flex align-items-center pt-3">
                  <img class="mt-3 ms-5" src="../assets/logo/umb_logo.png" alt="" width="100">
                  <div class="mt-3 ms-3 text-white text-center">
                        <h2 class="m-0 fw-bold">Universitas</h2>
                        <p class="m-0 fw-regular fs-5">Mayasari Bakti</p>
                  </div>
            </div>
            <div class="form d-flex justify-content-center">
                  <div class="container-login">
                        <h2 class="fw-bolder text-center h2login" style="margin-top: 5vh;">Login</h2>
                        <div class="mt-5">
                              <label class="fw-bold" style="font-size: 14px;">Username</label>
                              <input type="text" class="form-control" id="nama" placeholder="Masukkan Username Anda">
                        </div>
                        <div class="mt-4">
                              <label class="fw-bold" style="font-size: 14px;">Password</label>
                              <div class="position-relative">
                                    <input id="passwordInput" type="password" class="form-control"
                                          placeholder="Masukkan Password Anda">
                                    <!-- Ikon toggle -->
                                    <span class="toggle-password" onclick="togglePassword()">
                                          <i id="eyeShow" class="fa-solid fa-eye-slash"></i>
                                          <i id="eyeHide" class="fa-solid fa-eye d-none"></i>
                                    </span>
                              </div>
                        </div>


                        <div class="d-flex justify-content-center mt-4 mb-5">
                              <button id="submitBtn" type="submit" class="btn-login fw-bold" onclick="kirim()">MASUK</button>
                        </div>
                  </div>
            </div>

      </div>
      <div id="aksi" class="d-none"></div>
      <script src="assets/fontawesome/js/all.min.js"></script>
      <script src="../assets/js/jquery.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <script>
            function kirim() {
                  var data = {
                        nama: $("#nama").val(),
                        password: $("#passwordInput").val()
                  }
                  $("#aksi").load("proses/login.php", data, function(hasil) {
                        // alert(hasil);
                        if (hasil == "berhasil") {
                              window.location.href = "absen.php"
                        } else {
                              Swal.fire({
                                    title: "Login Gagal!",
                                    text: "Pastikan Username atau Password Benar!",
                                    icon: "error"
                              });
                        }
                  })
            }

            function togglePassword() {
                  const input = document.getElementById("passwordInput");
                  const eyeShow = document.getElementById("eyeShow");
                  const eyeHide = document.getElementById("eyeHide");

                  if (input.type === "password") {
                        input.type = "text";
                        eyeShow.classList.add("d-none");
                        eyeHide.classList.remove("d-none");
                  } else {
                        input.type = "password";
                        eyeShow.classList.remove("d-none");
                        eyeHide.classList.add("d-none");
                  }
            }
      </script>
</body>

</html>