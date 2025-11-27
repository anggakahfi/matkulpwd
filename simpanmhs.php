<?php

include "connection.php";

// Ambil input
$nim    = trim($_POST['nim']);
$nama   = trim($_POST['nama']);
$alamat = trim($_POST['alamat']);
$nohp   = trim($_POST['nohp']);
$email  = trim($_POST['email']);

$errors = [];

// ===============================
// VALIDASI BACKEND
// ===============================

// NIM: harus angka 8 digit
if (!preg_match("/^[0-9]{8}$/", $nim)) {
    $errors[] = "NIM harus 8 digit angka.";
}

// Nama minimal 3 karakter
if (strlen($nama) < 3) {
    $errors[] = "Nama minimal 3 karakter.";
}

// Alamat wajib
if (empty($alamat)) {
    $errors[] = "Alamat tidak boleh kosong.";
}

// HP hanya angka 10–13 digit
if (!preg_match("/^[0-9]{10,13}$/", $nohp)) {
    $errors[] = "Nomor HP harus 10–13 digit angka.";
}

// Validasi Email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid.";
}

// Jika ada error → tampilkan ke user
if (!empty($errors)) {
    echo "<h2>Validasi Gagal</h2>";
    foreach ($errors as $e) {
        echo "<p>- $e</p>";
    }
    echo "<br><a href='mahasiswa.php'>Kembali</a>";
    exit();
}

// ===============================
// INSERT (AMAN MENGGUNAKAN PREPARED STATEMENT)
// ===============================

$stmt = $conn->prepare("
    INSERT INTO mahasiswa (nim, nama, alamat, nohp, email)
    VALUES (?, ?, ?, ?, ?)
");

$stmt->bind_param("issss", $nim, $nama, $alamat, $nohp, $email);
$stmt->execute();

// Tutup koneksi
$stmt->close();
$conn->close();

// Redirect kembali
header("Location: mahasiswa.php");
exit();

?>
