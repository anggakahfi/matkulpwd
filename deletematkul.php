<?php
include "connection.php";

if (isset($_GET['id'])) {
  $nim = $_GET['id'];
  mysqli_query($conn, "DELETE FROM matakuliah WHERE id=$nim");
  mysqli_close($conn);
}

header("location:matakuliah.php");
?>