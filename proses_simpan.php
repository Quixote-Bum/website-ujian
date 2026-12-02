<?php
include "koneksi.php";

function kosong($nilai) {
    return trim($nilai) == "";
}

$pecah = explode("-", $_POST['kompetensi'] ?? '');
$kode = $pecah[0] ?? '';
$kompeten = $pecah[1] ?? '';
$nis = $_POST['nis'] ?? '';
$nama = $_POST['nama'] ?? '';
$tahun_angkatan = $_POST['tahun_angkatan'] ?? '';

// Validasi input
if (kosong($kode) || kosong($nis) || kosong($nama) || kosong($tahun_angkatan)) {
    echo "Data harus diisi semua! <a href='tambah_database.php'>Kembali</a>";
    exit;
}

$nama_file = $_FILES['file_foto']['name'] ?? '';
$tmp_file = $_FILES['file_foto']['tmp_name'] ?? '';

if (kosong($nama_file)) {
    echo "Foto belum dipilih! <a href='tambah_database.php'>Kembali</a>";
    exit;
}

move_uploaded_file($tmp_file, "uploads/" . $nama_file);

$sql = "INSERT INTO nama_kelas (kode, kompeten, nis, nama, tahun_angkatan, file_foto)
        VALUES ('$kode', '$kompeten', '$nis', '$nama', '$tahun_angkatan', '$nama_file')";

if (mysqli_query($link, $sql)) {
    echo "Data berhasil disimpan! <a href='tampil_modi_database.php'>Lihat di Database</a>";
} else {
    echo "Gagal simpan: " . mysqli_error($link);
}
?>