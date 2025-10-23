<?php
include "connection.php";

$nim = "2300018427";

$ambil = mysqli_query($conn, "SELECT kode_matakuliah FROM krs WHERE nim='$nim'");
$kode_terambil = [];
while ($r = mysqli_fetch_assoc($ambil)) {
    $kode_terambil[] = $r['kode_matakuliah'];
}
$kode_list = "'" . implode("','", $kode_terambil) . "'";
$filter = count($kode_terambil) > 0 ? "WHERE kode_matakuliah NOT IN ($kode_list)" : "";

$tampil = mysqli_query($conn, "SELECT * FROM matakuliah $filter");

echo "<table class='table table-bordered'>";
echo "<thead><tr>
<th>Kode</th><th>Nama</th><th>Kelas</th><th>SKS</th><th>Semester</th><th>Aksi</th>
</tr></thead><tbody>";

if (mysqli_num_rows($tampil) == 0) {
    echo "<tr><td colspan='6' class='text-center'>Semua matakuliah sudah diambil</td></tr>";
} else {
    while ($row = mysqli_fetch_assoc($tampil)) {
        echo "<tr>
            <td>{$row['kode_matakuliah']}</td>
            <td>{$row['nama_matakuliah']}</td>
            <td>{$row['kelas']}</td>
            <td>{$row['sks']}</td>
            <td>{$row['semester']}</td>
            <td><button class='btn btn-success ambil-btn' data-kode='{$row['kode_matakuliah']}'>Ambil</button></td>
        </tr>";
    }
}

echo "</tbody></table>";
?>
