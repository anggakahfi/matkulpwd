<?php
include "connection.php";

if (isset($_POST['kode_matakuliah']) && isset($_POST['nim'])) {
    $kode = $_POST['kode_matakuliah'];
    $nim = $_POST['nim'];

    $query = "DELETE FROM krs WHERE nim='$nim' AND kode_matakuliah='$kode'";
    mysqli_query($conn, $query);
}
?>
