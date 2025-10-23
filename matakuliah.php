<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
  </head>
  
  	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
<div class="container-sm">
<br>
<ul class="nav justify-content-end">
  <li class="nav-item">
    <a class="nav-link active" aria-current="page" href="#">Home</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="mahasiswa.php">Data Mahasiswa</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href='matakuliah.php'>Data Matakuliah</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href='krs.php'>KRS</a>
  </li>
</ul>

<nav class="navbar" style="background-color: #e3f2fd;">
  Input Data Matakuliah
</nav>

<form class="row g-3" method="POST" action="simpanmtkl.php">
  <div class="col-md-6">
    <label for="inputnim" class="form-label">Kode Matakuliah</label>
    <input type="text" class="form-control" name="kode_matakuliah" placeholder="PWD">
  </div>
  <div class="col-md-6">
    <label for="inputnama" class="form-label">Nama Matakuliah</label>
    <input type="text" class="form-control" name="nama_matakuliah">
  </div>
  <div class="col-md-6">
    <label for="inputkelas" class="form-label">Kelas</label>
    <input type="text" class="form-control" name="kelas">
  </div>
  <div class="col-12">
    <label for="inputalamat" class="form-label">SKS</label>
    <input type="number" class="form-control" name="sks" min='1' max='6'>
  </div>
  <div class="col-md-6">
    <label for="inputhp" class="form-label">semester</label>
    <input type="text" class="form-control" name="semester" min='1' max='8'>
  </div>
  
  <div class="col-12">
    <button type="submit" class="btn btn-primary">Simpan</button>
  </div>
</form>


<br><br>

<nav class="navbar" style="background-color: #e3f2fd;">
  Daftar Matakuliah
</nav>

<?php
        include "connection.php";

        echo"<table class='table'>";
        echo"<thead><tr><th scope='col'>NO</th><th scope='col'>Kode Matakuliah</th><th scope='col'>Nama Matakuliah</th><th scope='col'>Kelas</th><th scope='col'>SKS</th><th scope='col'>Semester</th><th scope='col'></th></tr></thead>";

        $tampil = mysqli_query($conn,"SELECT * FROM matakuliah");

        $i=1;
        echo"<tbody>";
          while($row=mysqli_fetch_array($tampil)){

        echo"<tr><th scope='row'>" .$i."</th><td>" . $row["kode_matakuliah"]. "</td> <td>" . $row["nama_matakuliah"]."</td><td>" . $row["kelas"]."</td><td>" . $row["sks"]."</td><td>" . $row["semester"]."</td>"; 
        echo"<td><a href='updatematkul.php?id=$row[id]'>Update</a></td>";
        echo"<td><a href='deletematkul.php?id=$row[id]'>Hapus</a></td>";

       echo" </tr>";
           $i++;
        }

        echo"</tbody></table>";  

    ?>




  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>
</div>

</body>
</html>