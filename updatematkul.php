<?php
include "connection.php";

if (isset($_GET['id'])) {
  $nim = intval($_GET['id']);
  $result = mysqli_query($conn, "SELECT * FROM matakuliah WHERE id=$nim");
  $row = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Update Data Matakuliah</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container-sm mt-4">
  <h3>Update Data Matakuliah</h3>
  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Kode Matakuliah</label>
      <input type="text" class="form-control" name="kode_matakuliah" value="<?php echo $row['kode_matakuliah']; ?>" readonly>
    </div>

    <div class="mb-3">
      <label class="form-label">Nama Matakuliah</label>
      <input type="text" class="form-control" name="nama_matakuliah" value="<?php echo $row['nama_matakuliah']; ?>">
    </div>
    
    <div class="mb-3">
      <label class="form-label">Kelas</label>
      <input type="text" class="form-control" name="kelas" value="<?php echo $row['kelas']; ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">SKS</label>
      <input type="text" class="form-control" name="sks" value="<?php echo $row['sks']; ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">Semester</label>
      <input type="text" class="form-control" name="semester" value="<?php echo $row['semester']; ?>">
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="matakuliah.php" class="btn btn-secondary" style="text-decoration: none;">Kembali</a>
  </form>
</div>
</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode_matakuliah = $_POST['kode_matakuliah'];
    $nama_matakuliah = $_POST['nama_matakuliah'];
    $kelas = $_POST['kelas'];
    $sks = $_POST['sks'];
    $semester = $_POST['semester'];

    $update = "UPDATE matakuliah 
               SET kode_matakuliah='$kode_matakuliah', 
                   nama_matakuliah='$nama_matakuliah', 
                   kelas='$kelas', 
                   sks='$sks', 
                   semester='$semester' 
               WHERE id=$nim";

    if (mysqli_query($conn, $update)) {
        mysqli_close($conn);
        header("Location: matakuliah.php");
        exit;
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>
