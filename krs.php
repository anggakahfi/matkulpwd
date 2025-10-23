<?php
include "connection.php";
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>KRS Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
<div class="container-sm mt-4">

  <ul class="nav justify-content-end">
    <li class="nav-item"><a class="nav-link" href="mahasiswa.php">Home</a></li>
    <li class="nav-item"><a class="nav-link" href="matakuliah.php">Data Matakuliah</a></li>
    <li class="nav-item"><a class="nav-link active" href="krs.php">KRS</a></li>
  </ul>

  <nav class="navbar mt-3" style="background-color: #e3f2fd;">
    <h5 class="ms-3 mt-1">Daftar Matakuliah yang Tersedia</h5>
  </nav>

  <div id="daftar-mk" class="mt-3"></div>

  <nav class="navbar mt-5" style="background-color: #e3f2fd;">
    <h5 class="ms-3 mt-1">Matakuliah yang Diambil (NIM: 2300018427)</h5>
  </nav>

  <div id="mk-diambil" class="mt-3"></div>

</div>

<script>
$(document).ready(function() {

    function loadTables() {
        $("#daftar-mk").load("tabel_matakuliah.php");
        $("#mk-diambil").load("tabel_diambil.php");
    }

    loadTables(); 

   
    $(document).on('click', '.ambil-btn', function() {
        let kode = $(this).data('kode');
        let nim = "2300018427";
        $.post("ambil_krs.php", { kode_matakuliah: kode, nim: nim }, function() {
            loadTables();
        });
    });

    // Tombol Hapus
    $(document).on('click', '.hapus-btn', function() {
        let kode = $(this).data('kode');
        let nim = "2300018427"; 
        $.post("hapus_krs.php", { kode_matakuliah: kode, nim: nim }, function() {
            loadTables();
        });
    });
});
</script>

</body>
</html>
