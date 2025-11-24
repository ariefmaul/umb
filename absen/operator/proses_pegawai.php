<?php
include_once '../koneksi.php';
if (isset($_GET['search']) || isset($_GET['homebase'])) {
    header('Content-Type: application/json');
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $homebase = isset($_GET['homebase']) ? trim($_GET['homebase']) : '';
    $params = [];
    $where = [];
    if ($search !== '') {
        $where[] = "(nama LIKE ? OR username LIKE ? OR jabatan LIKE ?)";
        $like = "%$search%";
        array_push($params, $like, $like, $like);
    }
    if ($homebase !== '' && $homebase !== null) {
        $where[] = "jabatan = ?";
        $params[] = $homebase;
    }
    $sql = "SELECT * FROM users";
    if (count($where) > 0) {
        $sql .= " WHERE " . implode(' AND ', $where);
    }
    $sql .= " ORDER BY nama ASC";
    $stmt = mysqli_prepare($conn, $sql);
    if ($params) {
        $types = str_repeat('s', count($params));
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    echo json_encode($data);
    exit;
}


// Tambah Pegawai
if (isset($_POST['aksi']) && $_POST['aksi'] === 'tambah') {
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $jabatan = trim($_POST['jabatan']);
    $level = 'Arsip';

    $foto = null;

    // Upload foto
    if (!empty($_FILES['foto']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $uploadDir = '../../uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $foto = 'uploads/foto_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], '../../' . $foto);
        }
    }

    $sql = "INSERT INTO users (username, password, nama, jabatan, level, foto) VALUES (?,?,?,?,?,?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ssssss', $username, $password, $nama, $jabatan, $level, $foto);
    mysqli_stmt_execute($stmt);

    header('Location: operator_absen.php?notif=tambah_sukses');
    exit;
}

// Edit Pegawai
if (isset($_POST['aksi']) && $_POST['aksi'] === 'edit') {
    $id = $_POST['id'];
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $jabatan = trim($_POST['jabatan']);


    $foto = null;

    if (!empty($_FILES['foto']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $uploadDir = '../../uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $foto = 'uploads/foto_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], '../../' . $foto);
        }
    }

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        if ($foto) {
            $sql = "UPDATE users SET username=?, password=?, nama=?, jabatan=?, foto=? WHERE id=?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'sssssi', $username, $password, $nama, $jabatan, $foto, $id);
        } else {
            $sql = "UPDATE users SET username=?, password=?, nama=?, jabatan=? WHERE id=?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'ssssi', $username, $password, $nama, $jabatan, $id);
        }
    } else {
        if ($foto) {
            $sql = "UPDATE users SET username=?, nama=?, jabatan=?,foto=? WHERE id=?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'ssssi', $username, $nama, $jabatan, $foto, $id);
        } else {
            $sql = "UPDATE users SET username=?, nama=?, jabatan=? WHERE id=?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'sssi', $username, $nama, $jabatan, $id);
        }
    }
    mysqli_stmt_execute($stmt);

    header('Location: operator_absen.php?notif=edit_sukses');
    exit;
}

// Hapus Pegawai
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM users WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);

    header('Location: operator_absen.php?notif=hapus_sukses');
    exit;
}

// Ambil data untuk Edit (AJAX)
if (isset($_GET['get']) && is_numeric($_GET['get'])) {
    $id = $_GET['get'];
    $sql = "SELECT * FROM users WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
