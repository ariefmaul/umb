<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
      header("location: index.php");
      exit();
}
if (isset($_SESSION['jabatan']) && $_SESSION['jabatan'] !== 'SDM') {
      header("location: logout.php");
      exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Operator</title>
      <link rel="icon" href="assets/cropped-LOGO-UNIVERSITAS-MAYASARI-BAKTI-png.png">
      <link rel="stylesheet" href="assets/css/bootstrap.min.css">
      <link rel="stylesheet" href="assets/fontawesome/css/all.min.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
      <link rel="stylesheet" href="https://fonts.cdnfonts.com/css/inter">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css"
            integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.0/dist/sweetalert2.min.css">
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
            <!-- Sidebar -->
            <aside class="sidebar w-full md:w-[250px] h-screen flex flex-col items-center pt-4 flex-shrink-0 text-white">
                  <img src="assets/cropped-LOGO-UNIVERSITAS-MAYASARI-BAKTI-png.png" class="w-[130px] mb-3" alt="Logo">
                  <h1 class="text-sm font-bold text-center leading-tight mb-4">
                        UNIVERSITAS<br>MAYASARI BAKTI
                  </h1>
                  <ul class="w-64 space-y-2  p-2">
                        <li>
                              <a href="#"
                                    class="flex items-center gap-3 w-full bg-white text-green-600 py-2 px-4 rounded-md font-medium">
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
                              <a href="settings.php"
                                    class="flex items-center gap-3 w-full hover:bg-green-500 py-2 px-4 rounded-md">
                                    <i class="fa-solid fa-gear text-lg"></i>
                                    <span class="whitespace-nowrap">Pengaturan</span>
                              </a>
                        </li>
                  </ul>
                  <button class="btn btn-warning w-52 py-2 mt-auto mb-6 font-semibold" onclick="location.href='logout.php'">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                  </button>
            </aside>
            <main class="flex-1 h-full overflow-y-auto p-5">
                  <h1 class="text-4xl font-bold">OPERATOR ABSENSI</h1>
                  <div class="flex flex-wrap gap-5 items-center mb-2">
                        <div class="relative max-w-lg w-full mb-6 mt-5">
                              <span class="absolute inset-y-0 left-0 pl-4 flex items-center">
                                    <i class="fas fa-magnifying-glass"></i>
                              </span>
                              <input onkeyup="" type="text" placeholder="Cari Pegawai"
                                    class="pl-10 py-2 border border-gray-300 rounded w-full focus:outline-none focus:ring-2 focus:ring-[#00A635] max-w-lg transition duration-200 ease-in-out"
                                    id="searchPegawai">
                        </div>
                        <div class="flex gap-5 justify-end">
                              <div class="w-full sm:w-48">
                                    <select
                                          class="form-select w-full mt-4 py-2 px-4 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-[#00A635]"
                                          id="filterHomebase">
                                          <option value="" class="fw-semibold">Jabatan</option>
                                          <?php
                                          include_once '../koneksi.php';
                                          $jabatan = $conn->query("SELECT * FROM divisi");
                                          while ($row = $jabatan->fetch_assoc()) {
                                                echo "<option value='" . htmlspecialchars($row['nama']) . "'>" . htmlspecialchars($row['nama']) . "</option>";
                                          }
                                          ?>
                                    </select>
                              </div>
                              <button type="button" class="btn btn-primary w-full sm:w-44 fs-6 fw-regular mt-4"
                                    data-bs-toggle="modal" data-bs-target="#tambahModal">
                                    <i class="fas fa-plus pr-4"></i> Tambah Data
                              </button>
                        </div>
                  </div>
                  <?php
                  // Koneksi ke database
                  include_once '../koneksi.php';
                  // PAGINATION
                  $limit = 8; // jumlah data per halaman
                  $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
                  $offset = ($page - 1) * $limit;

                  // Hitung total data
                  $totalSql = "SELECT COUNT(*) as total FROM users";
                  $totalResult = mysqli_query($conn, $totalSql);
                  $totalRow = mysqli_fetch_assoc($totalResult);
                  $totalData = $totalRow['total'];
                  $totalPage = ceil($totalData / $limit);

                  // Query data dengan LIMIT
                  $sql = "SELECT * FROM users ORDER BY nama ASC LIMIT $limit OFFSET $offset";
                  $result = mysqli_query($conn, $sql);
                  ?>
                  <div class="container flex flex-wrap gap-12 justify-start shadow-lg w-full max-w-5.5xl mx-auto py-10 px-12 rounded-lg"
                        id="pegawaiList">
                        <?php if ($result && mysqli_num_rows($result) > 0): ?>
                              <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <div
                                          class="relative w-[230px] sm:w-[230px] w-full h-[280px] hover:shadow-xl cursor-pointer bg-green-100 rounded-lg shadow-md p-4 text-center transition duration-200 ease-in-out">
                                          <button type="button"
                                                class="dropdown-btn absolute text-2xl top-0.5 right-0.5 bg-gray-50 hover:bg-gray-100 active:bg-gray-200 px-3 rounded-lg text-gray-600 hover:text-black transition-colors duration-300 easy-in-out">&#8942;</button>
                                          <div
                                                class="custom-dropdown hidden absolute right-0 mt-2 w-36 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-10">
                                                <div class="py-1">
                                                      <button onclick="openEditModal(<?php echo $row['id']; ?>)"
                                                            class="w-full text-left px-4 py-2 text-sm text-black hover:bg-yellow-100 active:bg-yellow-200"
                                                            data-bs-toggle="modal" data-bs-target="#editModal">
                                                            <i class="fa-solid fa-pen-to-square"></i>&nbsp;&nbsp;Edit
                                                      </button>
                                                      <button onclick="hapusData(<?php echo $row['id']; ?>)"
                                                            class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-100">
                                                            <i class="fa-solid fa-trash"></i>&nbsp;&nbsp;Hapus
                                                      </button>
                                                </div>
                                          </div>
                                          <a href="rekap.php?user_id=<?php echo $row['id']; ?>">
                                                <div class="text-base font-bold text-gray-800 mb-2">
                                                      <?php
                                                      $fotoPath = (!empty($row['foto']) && file_exists('../../' . $row['foto']))
                                                            ? '../../' . $row['foto'] : 'assets/logo/user.png';
                                                      ?>
                                                      <img src="<?php echo $fotoPath; ?>" alt="Foto Pegawai"
                                                            class="w-[200px] h-[150px] bg-neutral-200 object-cover mb-3">
                                                      <?php echo htmlspecialchars($row['nama']); ?>
                                                      <div class="pt-2 border-t border-gray-400">
                                                            <span class="block text-xs text-gray-500">Jabatan</span>
                                                            <span
                                                                  class="text-sm text-gray-600"><?php echo htmlspecialchars($row['jabatan']); ?></span>
                                                      </div>
                                                </div>
                                          </a>
                                    </div>
                              <?php endwhile; ?>
                        <?php else: ?>
                              <div class="w-full text-center text-gray-500">Tidak ada data operator/pegawai.</div>
                        <?php endif; ?>


                  </div>

                  <nav aria-label="Page navigation" class="mt-4 flex justify-center">
                        <ul class="pagination">
                              <?php if ($page > 1): ?>
                                    <li class="page-item">
                                          <a class="page-link" href="?page=<?php echo $page - 1; ?>" aria-label="Previous">&laquo;</a>
                                    </li>
                              <?php endif; ?>
                              <?php for ($i = 1; $i <= $totalPage; $i++): ?>
                                    <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                                          <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                    </li>
                              <?php endfor; ?>
                              <?php if ($page < $totalPage): ?>
                                    <li class="page-item">
                                          <a class="page-link" href="?page=<?php echo $page + 1; ?>" aria-label="Next">&raquo;</a>
                                    </li>
                              <?php endif; ?>
                        </ul>
                  </nav>

                  <div class="modal fade" id="tambahModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                        aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                              <form class="modal-content" method="POST" action="proses_pegawai.php" enctype="multipart/form-data">
                                    <div class="modal-header h-[55px] bg-[#0F7A66]">
                                          <h1 class="w-100 text-center text-xl text-white font-semibold" id="staticBackdropLabel">
                                                TAMBAH PEGAWAI</h1>
                                          <button type="button" class="btn-close invert" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                          <div class="row">
                                                <div class="col-6">
                                                      <label class="mt-3 font-medium text-sm" for="nama">Nama :</label>
                                                      <input class="form-control text-sm" type="text" name="nama" required>

                                                      <label class="mt-3 font-medium text-sm" for="username">Username :</label>
                                                      <input class="form-control text-sm" type="text" name="username" required>

                                                </div>
                                                <div class="col-6">
                                                      <label class="mt-3 font-medium text-sm" for="jabatan">Jabatan :</label>

                                                      <select name="jabatan" id="jabatan" class="form-select" required>
                                                            <option value="">Pilih</option>
                                                            <?php
                                                            $jabatan = $conn->query("SELECT * FROM divisi");
                                                            while ($row = $jabatan->fetch_assoc()) {
                                                                  echo "<option value='" . htmlspecialchars($row['nama']) . "'>" . htmlspecialchars($row['nama']) . "</option>";
                                                            }
                                                            $dekan = $conn->query("SELECT * FROM fakultas");
                                                            while ($row = $dekan->fetch_assoc()) {
                                                                  echo "<option value='" . htmlspecialchars($row['nama']) . "'>Fakultas" . htmlspecialchars($row['nama']) . "</option>";
                                                            }
                                                            ?>
                                                      </select>
                                                      <label class="mt-3 font-medium text-sm" for="password">Password :</label>
                                                      <input class="form-control text-sm pr-10" type="password" name="password"
                                                            id="password" required>
                                                      <i id="icon" onclick="show()" class="fa-solid fa-eye-slash toggle-password"
                                                            style="position: absolute; right: 28px; top: 58%; transform: translateY(-50%); cursor: pointer;"></i>
                                                </div>

                                                <div class="col-12">
                                                      <label class="mt-3 font-medium text-sm" for="foto">Foto :</label>
                                                      <input class="form-control text-sm" type="file" name="foto" accept="image/*">
                                                </div>
                                          </div>
                                    </div>
                                    <div class="modal-footer">
                                          <input type="hidden" name="aksi" value="tambah">
                                          <button type="submit" class="btn btn-success w-100">Simpan</button>
                                    </div>
                              </form>
                        </div>
                  </div>

                  <!-- Modal Edit Pegawai -->
                  <div class="modal fade" id="editModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                        aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                              <form class="modal-content" method="POST" action="proses_pegawai.php" enctype="multipart/form-data">
                                    <div class="modal-header h-[55px] bg-[#0F7A66]">
                                          <h1 class="w-100 text-center text-xl text-white font-semibold" id="staticBackdropLabel">
                                                EDIT
                                                PEGAWAI</h1>
                                          <button type="button" class="btn-close invert" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                          <div class="row">
                                                <input type="text" class="d-none" name="id" id="edit_id">

                                                <div class="col-6">
                                                      <label class="mt-3 font-medium text-sm">Nama :</label>
                                                      <input class="form-control text-sm" type="text" name="nama" id="edit_nama" required>

                                                      <label class="mt-3 font-medium text-sm">Username :</label>
                                                      <input class="form-control text-sm" type="text" name="username" id="edit_username"
                                                            required>


                                                </div>
                                                <div class="col-6">
                                                      <label class="mt-3 font-medium text-sm">Jabatan :</label>

                                                      <select name="jabatan" id="edit_jabatan" class="form-select" required>
                                                            <option value="">Pilih</option>
                                                            <?php
                                                            $jabatan = $conn->query("SELECT * FROM divisi");
                                                            while ($row = $jabatan->fetch_assoc()) {
                                                                  echo "<option value='" . htmlspecialchars($row['nama']) . "'>" . htmlspecialchars($row['nama']) . "</option>";
                                                            }
                                                            $dekan = $conn->query("SELECT * FROM fakultas");
                                                            while ($row = $dekan->fetch_assoc()) {
                                                                  echo "<option value='" . htmlspecialchars($row['nama']) . "'>Fakultas" . htmlspecialchars($row['nama']) . "</option>";
                                                            }
                                                            ?>
                                                      </select>
                                                      <label class="mt-3 font-medium text-sm">Password (kosongkan jika tidak
                                                            ganti):</label>
                                                      <input class="form-control text-sm pr-10" type="password" name="password"
                                                            id="edit_password">

                                                </div>

                                                <div class="col-12">
                                                      <label class="mt-3 font-medium text-sm">Foto :</label>
                                                      <input class="form-control text-sm" type="file" name="foto" accept="image/*">
                                                </div>
                                          </div>
                                    </div>
                                    <div class="modal-footer">
                                          <input type="hidden" name="aksi" value="edit">
                                          <button type="submit" class="btn btn-success w-100">Simpan</button>
                                    </div>
                              </form>
                        </div>
                  </div>


            </main>
      </div>
      <!-- Font Awesome Latest -->
      <script src="assets/js/bootstrap.min.js"></script>
      <script src="https://kit.fontawesome.com/6be308272f.js" crossorigin="anonymous"></script>
      <script src="https://kit.fontawesome.com/yourkit.js" crossorigin="anonymous"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
      <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
      <script src="jquery.js"></script>

      <script>
            $(document).ready(function() {
                  function loadPegawai() {
                        var keyword = $('#searchPegawai').val();
                        var homebase = $('#filterHomebase').val();
                        $.ajax({
                              url: 'proses_pegawai.php',
                              type: 'GET',
                              data: {
                                    search: keyword,
                                    homebase: homebase
                              },
                              dataType: 'json',
                              success: function(res) {
                                    var html = '';
                                    if (res.length > 0) {
                                          res.forEach(function(row) {
                                                html += `
                        <div class="relative w-[230px] sm:w-[230px] w-full h-[280px] hover:shadow-xl cursor-pointer bg-green-100 rounded-lg shadow-md p-4 text-center transition duration-200 ease-in-out">
                              <button type="button" class="dropdown-btn absolute text-2xl top-0.5 right-0.5 bg-gray-50 hover:bg-gray-100 active:bg-gray-200 px-3 rounded-lg text-gray-600 hover:text-black transition-colors duration-300 easy-in-out">&#8942;</button>
                              <div class="custom-dropdown hidden absolute right-0 mt-2 w-36 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-10">
                                    <div class="py-1">
                                          <button onclick="openEditModal(${row.id})" class="w-full text-left px-4 py-2 text-sm text-black hover:bg-yellow-100 active:bg-yellow-200" data-bs-toggle="modal" data-bs-target="#editModal">
                                                <i class="fa-solid fa-pen-to-square"></i>&nbsp;&nbsp;Edit
                                          </button>
                                          <button onclick="hapusData(${row.id})" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-100">
                                                <i class="fa-solid fa-trash"></i>&nbsp;&nbsp;Hapus
                                          </button>
                                    </div>
                              </div>
                              <a href="rekap.php?user_id=${row.id}">
                                    <div class="text-base font-bold text-gray-800 mb-2">
                                          <img src="${row.foto && row.foto !== '' ? '../../' + row.foto : 'assets/logo/user.png'}" alt="Foto Pegawai" class="w-[200px] h-[150px] bg-neutral-200 object-cover mb-3">
                                          ${row.nama}
                                          <div class="pt-2 border-t border-gray-400">
                                                <span class="block text-xs text-gray-500">Jabatan</span>
                                                <span class="text-sm text-gray-600">${row.jabatan}</span>
                                          </div>
                                    </div>
                              </a>
                        </div>
                        `;
                                          });
                                    } else {
                                          html =
                                                '<div class="w-full text-center text-gray-500">Tidak ada data operator/pegawai.</div>';
                                    }
                                    $('#pegawaiList').html(html);
                              }
                        });
                  }
                  $('#searchPegawai').on('keyup', loadPegawai);
                  $('#filterHomebase').on('change', loadPegawai);
            });
      </script>

      <script>
            $(document).ready(function() {
                  $('#searchPegawai').on('keyup', function() {
                        var keyword = $(this).val();
                        $.ajax({
                              url: 'proses_pegawai.php',
                              type: 'GET',
                              data: {
                                    search: keyword
                              },
                              dataType: 'json',
                              success: function(res) {
                                    var html = '';
                                    if (res.length > 0) {
                                          res.forEach(function(row) {
                                                html += `
                                          <div class="relative w-[230px] sm:w-[230px] w-full h-[280px] hover:shadow-xl cursor-pointer bg-green-100 rounded-lg shadow-md p-4 text-center transition duration-200 ease-in-out">
                                                <button type="button" class="dropdown-btn absolute text-2xl top-0.5 right-0.5 bg-gray-50 hover:bg-gray-100 active:bg-gray-200 px-3 rounded-lg text-gray-600 hover:text-black transition-colors duration-300 easy-in-out">&#8942;</button>
                                                <div class="custom-dropdown hidden absolute right-0 mt-2 w-36 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-10">
                                                      <div class="py-1">
                                                            <button onclick="openEditModal(${row.id})" class="w-full text-left px-4 py-2 text-sm text-black hover:bg-yellow-100 active:bg-yellow-200" data-bs-toggle="modal" data-bs-target="#editModal">
                                                                  <i class="fa-solid fa-pen-to-square"></i>&nbsp;&nbsp;Edit
                                                            </button>
                                                            <button onclick="hapusData(${row.id})" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-100">
                                                                  <i class="fa-solid fa-trash"></i>&nbsp;&nbsp;Hapus
                                                            </button>
                                                      </div>
                                                </div>
                                                <a href="rekap.php?user_id=${row.id}">
                                                      <div class="text-base font-bold text-gray-800 mb-2">
                                                            <img src="${row.foto && row.foto !== '' ? '../../' + row.foto : 'assets/logo/user.png'}" alt="Foto Pegawai" class="w-[200px] h-[150px] bg-neutral-200 object-cover mb-3">
                                                            ${row.nama}
                                                            <div class="pt-2 border-t border-gray-400">
                                                                  <span class="block text-xs text-gray-500">Jabatan</span>
                                                                  <span class="text-sm text-gray-600">${row.jabatan}</span>
                                                            </div>
                                                      </div>
                                                </a>
                                          </div>
                                          `;
                                          });
                                    } else {
                                          html =
                                                '<div class="w-full text-center text-gray-500">Tidak ada data operator/pegawai.</div>';
                                    }
                                    $('#pegawaiList').html(html);
                              }
                        });
                  });
            });
      </script>

      <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
      <script>
            function openEditModal(userId) {
                  $.ajax({
                        url: "proses_pegawai.php",
                        type: "GET",
                        data: {
                              get: userId
                        },
                        dataType: "json",
                        success: function(data) {
                              // Isi field edit langsung dari data JSON
                              $("#edit_id").val(data.id);
                              $("#edit_nama").val(data.nama);
                              $("#edit_username").val(data.username);
                              $("#edit_jabatan").val(data.jabatan);
                              $("#edit_level").val(data.level);
                              $("#edit_password").val(""); // kosongkan password
                              // Tambahkan field lain jika ada, misal id_pegawai, nipt, homebase, keterangan
                              if (data.id_pegawai !== undefined) $("#edit_id_pegawai").val(data.id_pegawai);
                              if (data.nipt !== undefined) $("#edit_nipt").val(data.nipt);
                              if (data.homebase !== undefined) $("#edit_homebase").val(data.homebase);
                              if (data.keterangan !== undefined) $("#edit_keterangan").val(data.keterangan);
                              $("#editModal").modal("show");
                        },
                        error: function() {
                              Swal.fire({
                                    icon: 'error',
                                    title: 'Oops...',
                                    text: 'Terjadi kesalahan koneksi ke server'
                              });
                        }
                  });
            }

            // Hapus data dengan SweetAlert
            function hapusData(userId) {
                  Swal.fire({
                        title: 'Yakin ingin menghapus?',
                        text: "Data yang dihapus tidak dapat dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                  }).then((result) => {
                        if (result.isConfirmed) {
                              window.location.href = 'proses_pegawai.php?hapus=' + userId;
                        }
                  });
            }
      </script>

      <script>
            function show() {
                  if ($("#password").attr("type") == "password") {
                        $("#password").attr("type", "text");
                        $("#icon").removeClass("fa-eye-slash").addClass("fa-eye");
                  } else {
                        $("#password").removeAttr("type", "text");
                        $("#password").attr("type", "password");
                        $("#icon").removeClass("fa-eye").addClass("fa-eye-slash");

                  }
            }



            function showPassword() {
                  if ($("#showpassword").attr("type") == "password") {
                        $("#showpassword").attr("type", "text");
                        $("#eye").removeClass("fa-eye-slash").addClass("fa-eye");
                  } else {
                        $("#showpassword").removeAttr("type", "text");
                        $("#showpassword").attr("type", "password");
                        $("#eye").removeClass("fa-eye").addClass("fa-eye-slash");

                  }
            }



            $(document).ready(function() {
                  $('.dropdown-btn').on('click', function(e) {
                        e.stopPropagation();
                        const dropdown = $(this).siblings('.custom-dropdown');
                        $('.custom-dropdown').not(dropdown).addClass('hidden'); // Tutup dropdown lain
                        dropdown.toggleClass('hidden');
                  });

                  $(document).on('click', function(e) {
                        if (!$(e.target).closest('.dropdown-btn, .custom-dropdown').length) {
                              $('.custom-dropdown').addClass('hidden');
                        }
                  });
            });
      </script>

      <script>
            $(document).ready(function() {
                  const urlParams = new URLSearchParams(window.location.search);
                  const notif = urlParams.get('notif');
                  if (notif === 'tambah_sukses') {
                        Swal.fire({
                              icon: 'success',
                              title: 'Berhasil!',
                              text: 'Data pegawai berhasil ditambahkan.',
                              timer: 2000,
                              showConfirmButton: false
                        }).then(() => {
                              window.history.replaceState({}, document.title, window.location.pathname);
                        });
                  } else if (notif === 'edit_sukses') {
                        Swal.fire({
                              icon: 'success',
                              title: 'Berhasil!',
                              text: 'Data pegawai berhasil diubah.',
                              timer: 2000,
                              showConfirmButton: false
                        }).then(() => {
                              window.history.replaceState({}, document.title, window.location.pathname);
                        });
                  } else if (notif === 'hapus_sukses') {
                        Swal.fire({
                              icon: 'success',
                              title: 'Berhasil!',
                              text: 'Data pegawai berhasil dihapus.',
                              timer: 2000,
                              showConfirmButton: false
                        }).then(() => {
                              window.history.replaceState({}, document.title, window.location.pathname);
                        });
                  }
            });
      </script>

      <!-- <script>
      window.history.replaceState({}, document.title, window.location.pathname);
</script> -->

</body>

</html>