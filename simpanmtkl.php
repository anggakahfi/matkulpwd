<?php
include 'connection.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode_matakuliah = $_POST['kode_matakuliah'];
    $nama_matakuliah = $_POST['nama_matakuliah'];
    $sks = $_POST['sks'];
    $semester = $_POST['semester'];
    $kelas = $_POST['kelas']

    $query=mysqli_query($conn,"insert into matakuliah (kode_matakuliah, nama_matakuliah, kelas, sks, semester) values ( '$kode_matakuliah' , '$nama_matakuliah', '$kelas', ' $sks ', '$semester')");
    mysqli_close($conn);

    header("location:matakuliah.php");

}
?>