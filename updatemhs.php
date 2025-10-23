<?php
include "connection.php";

if (isset($_GET['id'])) {
  $nim = $_GET['id'];
  $result = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim=$nim");
  $row = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Update Data Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container-sm">
  <h3>Update Data Mahasiswa</h3>
  <form method="POST">
    <div class="mb-3">
      <label class="form-label">NIM</label>
      <input type="text" class="form-control" name="nim" value="<?php echo $row['nim']; ?>" readonly>
    </div>
    <div class="mb-3">
      <label class="form-label">Nama</label>
      <input type="text" class="form-control" name="nama" value="<?php echo $row['nama']; ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Alamat</label>
      <input type="text" class="form-control" name="alamat" value="<?php echo $row['alamat']; ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">No HP</label>
      <input type="text" class="form-control" name="nohp" value="<?php echo $row['nohp']; ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" class="form-control" name="email" value="<?php echo $row['email']; ?>">
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
  </form>
</div>
</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nim = $_POST['nim'];
  $nama = $_POST['nama'];
  $alamat = $_POST['alamat'];
  $nohp = $_POST['nohp'];
  $email = $_POST['email'];

  $update = "UPDATE mahasiswa SET nama='$nama', alamat='$alamat', nohp='$nohp', email='$email' WHERE nim=$nim";
  mysqli_query($conn, $update);
  mysqli_close($conn);
  header("location:mahasiswa.php");
}
?>
