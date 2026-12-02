<?php
$link = mysqli_connect("localhost", "root", "", "ujian_azka");

if (!$link) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>