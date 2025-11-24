<?php
session_start();
if (isset($_SESSION['login']) && $_SESSION['login'] == false) {
  header("Location: login.php");
}

include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/font/css/all.min.css">
    <link rel="shortcut icon" href="../assets/logo/umb_logo.png" type="image/x-icon">
    <script src="../assets/js/bootstrap.min.js"></script>
    <script src="../assets/font/js/all.min.js"></script>
</head>

<body class="bg-gray-100 min-h-screen p-6">
    <div class="max-w-5xl mx-auto bg-white shadow-xl p-6 rounded-xl">
        <!-- Header -->
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-bold">Detail Transkrip Mahasiswa</h1>
            <a href="admin_transkip.php" class="text-sm text-blue-600 hover:underline">← Kembali ke Dashboard</a>
        </div>

        <!-- Info Mahasiswa -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 text-sm">
            <?php
      // ambil data mahasiswa dari database
      $ambil = $conn->query("SELECT * FROM mahasiswa WHERE nim = '" . $_GET['nim'] . "'");
      $data = $ambil->fetch_assoc();
      echo '
      <div>
      <table>
      <tr>
        <td><strong>Nama Lengkap</strong></td>
        <td> : ' . $data['nama_lengkap'] . '</td>
      </tr>
      <tr>
        <td><strong>NIM</strong></td>
        <td> : ' . $data['nim'] . '</td>
      </tr>
      <tr>
        <td><strong>Program Studi</strong></td>
        <td> : ' . $data['program_studi'] . '</td>
      </tr>
      </table>
    
        
      </div>
    <div>';
      if (!isset($_GET['nim'])) {
        echo "NIM tidak ditemukan di URL.";
        exit;
      }
      $nim = $_GET['nim'];

      $nilai = $conn->query("SELECT m.judul, t.mata_kuliah, t.sks,  SUM(t.nilai) AS nilai, COUNT(t.huruf) AS huruf, t.nim, t.kode, COUNT(t.sks) AS jumlah_sks FROM transkip t INNER JOIN mahasiswa m ON t.nim = m.nim WHERE t.nim = '$nim' ");


      $transkip = $nilai->fetch_assoc();

      if ($transkip['huruf'] > 0) {
        $ipk = $transkip['nilai'] / $transkip['huruf'];

        echo '
        <table>
        <tr>
          <td><strong>IPK</strong></td>
          <td> : ' . number_format($ipk, 2) . '</td>
        </tr>
        <tr>
          <td><strong>Total SKS</strong></td>
          <td> : ' . $transkip['jumlah_sks'] . '</td>
        </tr>
        <tr>
          <td><strong>Judul Skripsi</strong></td>
          <td> : ' . $transkip['judul'] . '</td>
        </tr>
      </table>
    ';
      } else {
        echo '<p class="text-red-500"><strong>Data transkip kosong atau belum diinput.</strong></p>';
      }

      ?>
        </div>
    </div>

    <!-- Fitur Pencarian dan Import -->
    <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-4">
        <div class="flex gap-2">
            <a href="FORMAT_TRANSKIP_NILAI.xlsx" download
                class="bg-green-600 hover:bg-green-700 text-white text-sm px-4 py-2 rounded">
                📥 Download Excel
            </a>
            <form action="proses/import_transkip.php" class="d-flex" enctype="multipart/form-data" method="post">
                <div class="me-2">
                    <input type="file" id="tmp_name" name="file" class="form-control" accept=".xlsx" class="text-sm"
                        required />
                </div>
                <button type="submit" name="import"
                    class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded">
                    📤 Import Excel
                </button>
            </form>

        </div>
        <button onclick="hapus()" class="bg-danger text-white text-sm px-4 py-2 rounded">
            <i class="fa-solid fa-trash"></i> Hapus
        </button>
        <?php
    // echo $_SESSION['id'];
    if ($_SESSION['id'] == 'Akademik') {
      $nim = $_GET['nim'];
      $data = $conn->query("SELECT * FROM transkip WHERE nim = '$nim'");
      if ($hitung = $data->num_rows > 0) {
        echo '<a href="transkip.php?nim=' . $_GET['nim'] . '" class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded">
        <i class="fa-solid fa-print"></i> Cetak Transkrip
      </a>';
      }


      # code...
    }
    ?>

    </div>

    <!-- Tabel Nilai -->
    <div class="overflow-x-auto">
        <table id="nilaiTable" class="min-w-full text-sm border">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-4 py-2 text-left">Kode MK</th>
                    <th class="px-4 py-2 text-left">Mata Kuliah</th>
                    <th class="px-4 py-2 text-center">SKS</th>
                    <th class="px-4 py-2 text-center">Huruf Mutu</th>
                    <th class="px-4 py-2 text-center">Angka Mutu</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y">
                <?php
        $nilai1 = $conn->query("SELECT * FROM transkip WHERE nim = '$nim'");
        while ($data1 = $nilai1->fetch_array()) {
          echo '
                        <tr>
                            <td class="px-4 py-2">' . $data1['kode'] . '</td>
                            <td class="px-4 py-2">' . $data1['mata_kuliah'] . '</td>
                            <td class="px-4 py-2 text-center">' . $data1['sks'] . '</td>
                            <td class="px-4 py-2 text-center">' . $data1['huruf'] . '</td>
                            <td class="px-4 py-2 text-center">' . $data1['nilai'] . '</td>
                        </tr>
                        ';
        }
        ?>

            </tbody>
        </table>
    </div>

    </div>
    <script src="../assets/js/jquery.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    function hapus() {
        let data = {
            nim: "<?php echo $_GET['nim']; ?>"
        };

        Swal.fire({
            title: "Are you sure?",
            text: "Apakah Kamu Yakin Ingin Menghapus Data?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "Cancel"
        }).then((result) => {
            // ✅ hanya eksekusi jika user menekan tombol "Yes, delete it!"
            if (result.isConfirmed) {
                $.post("proses/hapus_transkip.php", data, function(hasil) {
                    if (hasil.trim() === "sukses") {
                        Swal.fire({
                            title: "Deleted!",
                            text: "Data has been deleted.",
                            icon: "success"
                        }).then(() => {
                            window.location.href =
                                "lihat_data.php?nim=<?php echo $_GET['nim']; ?>";
                        });
                    } else {
                        Swal.fire({
                            title: "Error!",
                            text: "Gagal Menghapus Data.",
                            icon: "error"
                        });
                    }
                });
            } else {
                // Optional: tampilkan pesan batal
                Swal.fire({
                    title: "Cancelled",
                    text: "Data tidak jadi dihapus.",
                    icon: "info"
                });
            }
        });
    }
    </script>
</body>

</html>