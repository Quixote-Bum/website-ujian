<?php
include "koneksi.php";

$no = $_GET['no'] ?? '';

if ($no != "") {
    $hapus = "DELETE FROM nama_kelas WHERE no = '$no'";
    mysqli_query($link, $hapus);
}

header("Location: tampil_modi_database.php");
exit;
?>