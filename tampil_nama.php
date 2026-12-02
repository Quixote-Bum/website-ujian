<?php
$link = mysqli_connect("localhost", "root", "", "ujian_azka");
$kode = $_GET['kode'] ?? '';

$sql = ($kode != '') ? "SELECT * FROM nama_kelas WHERE kode = '$kode'" : "SELECT * FROM nama_kelas";
$result = mysqli_query($link, $sql);

echo "<table border='1' cellpadding='6' cellspacing='0' style='margin: 15px auto;'>";
echo "<tr><th>no</th><th>kode</th><th>kompetensi</th><th>nis</th><th>nama</th><th>tahun_angkatan</th><th>file_foto</th></tr>";

while ($row = mysqli_fetch_array($result)) {
    echo "<tr>";
    echo "<td>" . $row['no'] . "</td>";
    echo "<td>" . $row['kode'] . "</td>";
    echo "<td>" . $row['kompeten'] . "</td>";
    echo "<td>" . $row['nis'] . "</td>";
    echo "<td>" . $row['nama'] . "</td>";
    echo "<td>" . $row['tahun_angkatan'] . "</td>";
    echo "<td><img src='uploads/" . $row['file_foto'] . "' width='80' height='80'></td>";
    echo "</tr>";
}
echo "</table>";
?>