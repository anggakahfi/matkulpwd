<?php
include "connection.php";

if (isset($_POST['kode_matakuliah']) && isset($_POST['nim'])) {
    $kode = $_POST['kode_matakuliah'];
    $nim = $_POST['nim'];

    $query = "INSERT INTO krs (nim, kode_matakuliah) VALUES ('$nim', '$kode')";
    mysqli_query($conn, $query);
}
?>
