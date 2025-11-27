<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container-sm">
<br>

<ul class="nav justify-content-end">
  <li class="nav-item">
    <a class="nav-link active" aria-current="page" href="mahasiswa.php">Home</a>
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
  Input Data Mahasiswa
</nav>

<!-- ====================== FORM ======================== -->

<form class="row g-3 needs-validation" method="POST" action="simpanmhs.php" novalidate>

  <div class="col-md-6">
    <label class="form-label">NIM</label>
    <input type="text" class="form-control" name="nim" required pattern="[0-9]{8}">
    <div class="invalid-feedback">
      NIM harus berupa 8 digit angka.
    </div>
  </div>

  <div class="col-md-6">
    <label class="form-label">Nama</label>
    <input type="text" class="form-control" name="nama" required minlength="3">
    <div class="invalid-feedback">
      Nama minimal 3 karakter.
    </div>
  </div>

  <div class="col-12">
    <label class="form-label">Alamat</label>
    <input type="text" class="form-control" name="alamat" required>
    <div class="invalid-feedback">
      Alamat tidak boleh kosong.
    </div>
  </div>

  <div class="col-md-6">
    <label class="form-label">Nomor HP</label>
    <input type="text" class="form-control" name="nohp" required pattern="[0-9]{10,13}">
    <div class="invalid-feedback">
      Nomor HP harus 10–13 digit angka.
    </div>
  </div>

  <div class="col-md-6">
    <label class="form-label">Email</label>
    <input type="email" class="form-control" name="email" required>
    <div class="invalid-feedback">
      Format email tidak valid.
    </div>
  </div>

  <div class="col-12">
    <button type="submit" class="btn btn-primary">Simpan</button>
  </div>

</form>

<!-- ==================================================== -->

<br><br>

<nav class="navbar" style="background-color: #e3f2fd;">
  Daftar Mahasiswa
</nav>

<?php
    include "connection.php";

    echo "<table class='table'>";
    echo "<thead>
          <tr>
            <th scope='col'>NO</th>
            <th scope='col'>NAMA</th>
            <th scope='col'>NIM</th>
            <th scope='col'>ALAMAT</th>
            <th scope='col'>NO HP</th>
            <th scope='col'>EMAIL</th>
            <th scope='col'>ACTION</th>
          </tr>
          </thead>";

    $tampil = mysqli_query($conn, "SELECT * FROM mahasiswa");

    $i = 1;
    echo "<tbody>";
    while ($row = mysqli_fetch_array($tampil)) {

        echo "<tr>
                <th scope='row'>$i</th>
                <td>{$row['nama']}</td>
                <td>{$row['nim']}</td>
                <td>{$row['alamat']}</td>
                <td>{$row['nohp']}</td>
                <td>{$row['email']}</td>
                <td>
                  <a href='updatemhs.php?id={$row['nim']}'>Update</a> |
                  <a href='deletemhs.php?id={$row['nim']}'>Hapus</a>
                </td>
              </tr>";
        $i++;
    }
    echo "</tbody></table>";
?>

</div>

<!-- ====================== BOOTSTRAP VALIDATION SCRIPT ======================== -->

<script>
(function () {
  'use strict'
  var forms = document.querySelectorAll('.needs-validation');

  Array.prototype.slice.call(forms)
    .forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add('was-validated');
      }, false);
    });
})();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
