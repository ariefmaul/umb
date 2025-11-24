<?php
include("../koneksi.php");
session_start();
// if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
//       header("Location: ../logout.php");
//       exit;
// }
// if ($_SESSION['role'] !== 'operator') {
//       header("Location: ../logout.php");
//       exit;
// }
$pengaturan = mysqli_query($conn, "SELECT * FROM pengaturan_absen WHERE id = 1");
$row = $pengaturan->fetch_assoc();

?>
<!DOCTYPE html>
<html lang="en">


<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Settings</title>
      <link rel="icon" href="assets/cropped-LOGO-UNIVERSITAS-MAYASARI-BAKTI-png.png">
      <link rel="stylesheet" href="assets/css/bootstrap.min.css">
      <link rel="stylesheet" href="assets/js/bootstrap.min.js">
      <link rel="stylesheet" href="assets/fontawesome/css/all.min.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
      <link rel="stylesheet" href="https://fonts.cdnfonts.com/css/inter">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css"
            integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.0/dist/sweetalert2.min.css">
      <!-- Font Awesome 6.5.0 Free - lengkap regular + solid -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
      <script src="https://cdn.tailwindcss.com"></script>
      <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />

      <style>
            body {
                  font-family: 'Inter', sans-serif;
                  background: #f9fafb;
            }

            .sidebar {
                  background: #00A635;
            }
      </style>
</head>

<body>
      <div class="flex h-screen overflow-hidden">
            <aside class="sidebar w-full md:w-[250px] h-screen flex flex-col items-center pt-4 flex-shrink-0 text-white">
                  <img src="assets/cropped-LOGO-UNIVERSITAS-MAYASARI-BAKTI-png.png" class="w-[130px] mb-3" alt="Logo">
                  <h1 class="text-sm font-bold text-center leading-tight mb-4">
                        UNIVERSITAS<br>MAYASARI BAKTI
                  </h1>
                  <ul class="w-64 space-y-2  p-2">
                        <li>
                              <a href="operator_absen.php"
                                    class="flex items-center gap-3 w-full hover:bg-green-500 py-2 px-4 rounded-md">
                                    <i class="fas fa-house"></i> Operator
                              </a>
                        </li>
                        <li>
                              <a href="laporan_absen.php"
                                    class="flex items-center gap-3 w-full hover:bg-green-500 py-2 px-4 rounded-md">
                                    <i class="fas fa-file"></i> Laporan
                              </a>
                        </li>
                        <li>
                              <a href="laporan_lembur.php"
                                    class="flex items-center gap-3 w-full hover:bg-green-500 py-2 px-4 rounded-md">
                                    <i class="fas fa-file"></i> Laporan Lembur
                              </a>
                        </li>
                        <li class="flex justify-center">
                              <a href="#"
                                    class="flex items-center gap-3 w-full bg-white text-green-600 font-regular py-2 px-4 rounded-md transition duration-200">
                                    <i class="fa-solid fa-gear text-lg"></i>
                                    <span class="whitespace-nowrap">Pengaturan</span>
                              </a>
                        </li>
                  </ul>
                  <button class="btn btn-warning w-52 py-2 mt-auto mb-6 font-semibold" onclick="location.href='logout.php'">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                  </button>
            </aside>
            <main class="flex-1 h-full overflow-y-auto p-5 transition-all duration-300 ease-in-out">
                  <h1 class="text-5xl font-bold">Pengaturan</h1>
                  <div class="container shadow-lg w-full max-w-5.5xl mx-auto py-10 px-12 rounded-lg mt-5">
                        <div class="flex justify-end">
                              <button id="btnEdit"
                                    class="text-sm sm:text-base bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-4 rounded-lg transition">
                                    Edit Pengaturan
                              </button>
                        </div>
                        <section>
                              <!-- FORM -->
                              <form id="pengaturanForm" class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-3"
                                    action="update_pengaturan.php" method="POST">
                                    <!-- Input 1 -->
                                    <div>
                                          <label class="block text-sm font-semibold text-gray-600">Jam Masuk Akhir</label>
                                          <input type="time" name="jam_masuk_akhir"
                                                value="<?php echo date('H:i', strtotime($row['batas_masuk'])) ?>" disabled
                                                class="mt-2 w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm" />
                                    </div>

                                    <!-- Input 2 -->
                                    <div>
                                          <label class="block text-sm font-semibold text-gray-600">Jam Pulang Awal</label>
                                          <input type="time" name="jam_pulang_awal"
                                                value="<?php echo date('H:i', strtotime($row['pulang'])) ?>" disabled
                                                class="mt-2 w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm" />
                                    </div>

                                    <!-- Input 5 -->
                                    <div>
                                          <label class="block text-sm font-semibold text-gray-600">Latitude Lokasi Absensi</label>
                                          <input type="number" name="latitude" value="<?php echo $row['lat'] ?>" disabled step="any"
                                                class="mt-2 w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500" />
                                    </div>


                                    <!-- Input 6 -->
                                    <div>
                                          <label class="block text-sm font-semibold text-gray-600">Longitude Lokasi Absensi</label>
                                          <input type="number" name="longitude" value="<?php echo $row['lang'] ?>" disabled step="any"
                                                class="mt-2 w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500" />
                                    </div>

                                    <div class="sm:col-span-2">
                                          <label class="block text-sm font-semibold text-gray-600">Radius Lokasi Absensi
                                                (meter)</label>
                                          <input type="number" name="radius" value="<?php echo $row['toleran'] ?>" disabled
                                                class="mt-2 w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500" />
                                          <p class="text-xs text-gray-500 mt-1">Pegawai hanya bisa absen jika berada dalam radius ini
                                                dari titik lokasi.</p>
                                    </div>



                                    <!-- Tombol Simpan -->
                                    <div class="sm:col-span-2">
                                          <button type="submit" id="btnSimpan"
                                                class="w-full bg-blue-600 hover:bg-blue-700 transition duration-300 text-white font-semibold py-3 px-4 rounded-lg shadow hidden">
                                                Simpan Perubahan
                                          </button>
                                    </div>
                              </form>
                        </section>
                  </div>
            </main>
      </div>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
      <script src="jquery.js"></script>
      <!-- Alert Success -->
      <div id="alertSuccess" class="hidden fixed top-5 right-5 bg-green-500 text-white px-4 py-2 rounded shadow">
            Perubahan berhasil disimpan!
      </div>

      <script>
            const form = document.getElementById('pengaturanForm');
            const editBtn = document.getElementById('btnEdit');
            const simpanBtn = document.getElementById('btnSimpan');
            const alertBox = document.getElementById('alertSuccess');
            const inputs = form.querySelectorAll('input');

            // Klik tombol Edit → input aktif + munculin tombol Simpan
            editBtn.addEventListener('click', () => {
                  inputs.forEach(input => input.removeAttribute('disabled'));
                  simpanBtn.classList.remove('hidden');
                  editBtn.classList.add('hidden');
            });

            // Submit form → kirim ke update_pengaturan.php
            form.addEventListener('submit', function(e) {
                  e.preventDefault(); // cegah reload dulu

                  // kirim pake fetch
                  fetch(form.action, {
                              method: "POST",
                              body: new FormData(form)
                        })
                        .then(res => res.text())
                        .then(data => {
                              // sukses → disable input lagi
                              inputs.forEach(input => input.setAttribute('disabled', true));
                              simpanBtn.classList.add('hidden');
                              editBtn.classList.remove('hidden');

                              // munculin notifikasi
                              alertBox.classList.remove('hidden');
                              setTimeout(() => {
                                    alertBox.classList.add('hidden');
                              }, 3000);
                        })
                        .catch(err => {
                              alert("Gagal menyimpan perubahan!");
                              console.error(err);
                        });
            });
      </script>


</body>

</html>