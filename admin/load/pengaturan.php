<?php
include('../koneksi.php');

// Proses simpan
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_rektor'];
    $nipt = $_POST['nipt_rektor'];

    $update = "UPDATE pengaturan SET nama_rektor='$nama', nipt_rektor='$nipt'";

    // Upload logo ijazah jika ada
    if (!empty($_FILES['logo_ijazah']['name'])) {
        $logo = 'upload/' . basename($_FILES['logo_ijazah']['name']);
        move_uploaded_file($_FILES['logo_ijazah']['tmp_name'], $logo);
        $update .= ", logo_ijazah='$logo'";
    }

    // Upload tanda tangan rektor jika ada
    if (!empty($_FILES['ttd_rektor']['name'])) {
        $ttd = 'upload/' . basename($_FILES['ttd_rektor']['name']);
        move_uploaded_file($_FILES['ttd_rektor']['tmp_name'], $ttd);
        $update .= ", ttd_rektor='$ttd'";
    }

    $update .= " WHERE id=1";
    mysqli_query($conn, $update);
    echo "<script>alert('Pengaturan berhasil diperbarui'); location.href='index.php?page=pengaturan';</script>";
}

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengaturan WHERE id=1"));
?>
<div class="d-flex justify-contet-center"></div>
<div class="card col-12">
    <div class="card-header bg-success text-white">
        <i class="fas fa-cogs"></i> Pengaturan Ijazah
    </div>
    <div class="card-body">
        <form method="post" enctype="multipart/form-data">

            <label>Nama Rektor</label>
            <input type="text" name="nama_rektor" value="<?= htmlspecialchars($data['nama_rektor']) ?>"
                class="form-control">

            <label class="mt-2">NIPT Rektor</label>
            <input type="text" name="nipt_rektor" value="<?= htmlspecialchars($data['nipt_rektor']) ?>"
                class="form-control">



            <br>
            <div class="d-flex justify-content-end">
                <button type="submit" name="simpan" class="btn btn-success mt-4"><i class="fas fa-save"></i> Simpan
                    Perubahan</button>
            </div>

        </form>
    </div>
</div>

<script>
function previewLogo(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('preview_logo');
            img.src = e.target.result;
            img.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>