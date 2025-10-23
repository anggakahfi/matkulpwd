<?php
include "connection.php";

$nim = "2300018427";

$tampil = mysqli_query($conn, "
  SELECT krs.nim, m.kode_matakuliah, m.nama_matakuliah, m.kelas, m.sks, m.semester 
  FROM krs 
  JOIN matakuliah m ON krs.kode_matakuliah = m.kode_matakuliah
  WHERE krs.nim = '$nim'
");

echo "<table class='table table-bordered'>";
echo "<thead><tr>
<th>NIM</th><th>Kode</th><th>Nama</th><th>Kelas</th><th>SKS</th><th>Semester</th><th>Aksi</th>
</tr></thead><tbody>";

if (mysqli_num_rows($tampil) == 0) {
    echo "<tr><td colspan='7' class='text-center'>Belum ada mata kuliah yang diambil</td></tr>";
} else {
    while ($row = mysqli_fetch_assoc($tampil)) {
        echo "<tr>
            <td>{$row['nim']}</td>
            <td>{$row['kode_matakuliah']}</td>
            <td>{$row['nama_matakuliah']}</td>
            <td>{$row['kelas']}</td>
            <td>{$row['sks']}</td>
            <td>{$row['semester']}</td>
            <td><button class='btn btn-danger hapus-btn' data-kode='{$row['kode_matakuliah']}' data-nim='{$row['nim']}'>Hapus</button></td>
        </tr>";
    }
}

echo "</tbody></table>";
?>
