<?php
include "koneksi.php";

$sql = "SELECT * FROM nama_kelas";
$result = mysqli_query($link, $sql);
?>

<html>
<head><title>Tampil Modify</title></head>
<body>

<h3>Tampil_modify</h3>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>no</th>
        <th>kode</th>
        <th>kompetensi</th>
        <th>nis</th>
        <th>nama</th>
        <th>tahun_angkatan</th>
        <th>file_foto</th>
        <th>Modify</th>
    </tr>
    <?php
    while ($row = mysqli_fetch_array($result)) {
        echo "<tr>";
        echo "<td>" . $row['no'] . "</td>";
        echo "<td>" . $row['kode'] . "</td>";
        echo "<td>" . $row['kompeten'] . "</td>";
        echo "<td>" . $row['nis'] . "</td>";
        echo "<td>" . $row['nama'] . "</td>";
        echo "<td>" . $row['tahun_angkatan'] . "</td>";
        echo "<td><img src='uploads/" . $row['file_foto'] . "' width='80' height='80'></td>";
        echo "<td><a href='delete.php?no=" . $row['no'] . "'>delete</a></td>";
        echo "</tr>";
    }
    ?>
</table>

</body>
</html>