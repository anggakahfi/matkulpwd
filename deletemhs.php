<?php
include "connection.php";

if (isset($_GET['id'])) {
  $nim = $_GET['id'];
  mysqli_query($conn, "DELETE FROM mahasiswa WHERE nim=$nim");
  mysqli_close($conn);
}

header("location:mahasiswa.php");
?>
