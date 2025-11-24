<?php
$id = $_POST['id'];
include('../koneksi.php');
$coba = $conn->query("UPDATE `documents` SET `status`= 1 WHERE `id`= $id");
if ($coba) {
    echo $coba;
}
