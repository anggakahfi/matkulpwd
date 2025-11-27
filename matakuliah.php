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

<!-- NAVBAR -->
<ul class="nav justify-content-end">
  <li class="nav-item">
    <a class="nav-link active" href="#">Home</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="mahasiswa.php">Data Mahasiswa</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="matakuliah.php">Data Matakuliah</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="krs.php">KRS</a>
  </li>
</ul>

<nav class="navbar" style="background-color: #e3f2fd;">
  Input Data Matakuliah
</nav>

<!-- ====================== -->
<!-- FORM INPUT VALIDASI -->
<!-- ====================== -->
<form class="row g-3 needs-validation" method="POST" action="simpanmtkl.php" novalidate>

  <div class="col-md-6">
    <label class="form-label">Kode Matakuliah</label>
    <input type="text" class="form-control" name="kode_matakuliah"
           required pattern="[A-Za-z0-9]{2,10}" placeholder="PWD">
    <div class="invalid-feedback">
      Kode matakuliah wajib dan hanya boleh huruf/angka (2–10 karakter).
    </div>
  </div>

  <div class="col-md-6">
    <label class="form-label">Nama Matakuliah</label>
    <input type="text" class="form-control" name="nama_matakuliah"
           required minlength="3">
    <div class="invalid-feedback">
      Nama matakuliah wajib dan minimal 3 karakter.
    </div>
  </div>

  <div class="col-md-6">
    <label class="form-label">Kelas</label>
    <input type="text" class="form-control" name="kelas"
           required pattern="[A-Za-z0-9]{1,5}">
    <div class="invalid-feedback">
      Kelas wajib (contoh: A, B, C atau A1).
    </div>
  </div>

  <div class="col-md-6">
    <label class="form-label">SKS</label>
    <input type="number" class="form-control" name="sks" required min="1" max="6">
    <div class="invalid-feedback">
      SKS wajib (1–6).
    </div>
  </div>

  <div class="col-md-6">
    <label class="form-label">Semester</label>
    <input type="number" class="form-control" name="semester" required min="1" max="8">
    <div class="invalid-feedback">
      Semester wajib (1–8).
    </div>
  </div>

  <div class="col-12">
    <button type="submit" class="btn btn-primary">Simpan</button>
  </div>
</form>

<script>
  // Bootstrap validation script
  (() => {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add('was-validated');
      }, false);
    });
  })();
</script>

<br><br>

<nav class="navbar" style="background-color: #e3f2fd;">
  Daftar Matakuliah
</nav>

<?php
include "connection.php";

echo "<table class='table'>";
echo "<thead>
        <tr>
          <th>No</th>
          <th>Kode Matakuliah</th>
          <th>Nama Matakuliah</th>
          <th>Kelas</th>
          <th>SKS</th>
          <th>Semester</th>
          <th>Aksi</th>
        </tr>
      </thead>";

$tampil = mysqli_query($conn, "SELECT * FROM matakuliah");

$i = 1;
echo "<tbody>";
while($row = mysqli_fetch_array($tampil)){
    echo "<tr>
            <td>$i</td>
            <td>{$row['kode_matakuliah']}</td>
            <td>{$row['nama_matakuliah']}</td>
            <td>{$row['kelas']}</td>
            <td>{$row['sks']}</td>
            <td>{$row['semester']}</td>
            <td>
              <a href='updatematkul.php?id={$row['id']}'>Update</a> |
              <a href='deletematkul.php?id={$row['id']}'>Hapus</a>
            </td>
          </tr>";
    $i++;
}
echo "</tbody></table>";
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js"></script>
</div>
</body>
</html>
