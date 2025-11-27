<?php
include 'connection.php';

// Jalankan hanya jika POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Ambil input dan bersihkan
    $kode_matakuliah = trim($_POST['kode_matakuliah']);
    $nama_matakuliah = trim($_POST['nama_matakuliah']);
    $kelas = trim($_POST['kelas']);
    $sks = trim($_POST['sks']);
    $semester = trim($_POST['semester']);

    // -------------------------------
    // BACKEND VALIDATION
    // -------------------------------

    $errors = [];

    if (empty($kode_matakuliah)) {
        $errors[] = "Kode matakuliah wajib diisi.";
    }

    if (empty($nama_matakuliah)) {
        $errors[] = "Nama matakuliah wajib diisi.";
    }

    if (empty($kelas)) {
        $errors[] = "Kelas wajib diisi.";
    }

    if (!is_numeric($sks) || $sks < 1 || $sks > 6) {
        $errors[] = "SKS harus angka 1–6.";
    }

    if (!is_numeric($semester) || $semester < 1 || $semester > 8) {
        $errors[] = "Semester harus angka 1–8.";
    }

    // Jika ada error → tampilkan
    if (!empty($errors)) {
        echo "<h3>Gagal Menyimpan</h3><ul>";
        foreach ($errors as $e) {
            echo "<li>$e</li>";
        }
        echo "</ul><a href='matakuliah.php'>Kembali</a>";
        exit();
    }

    // ---------------------------------
    // Query dengan Prepared Statement
    // ---------------------------------
    $stmt = $conn->prepare(
        "INSERT INTO matakuliah (kode_matakuliah, nama_matakuliah, kelas, sks, semester)
         VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param("sssii", $kode_matakuliah, $nama_matakuliah, $kelas, $sks, $semester);

    if ($stmt->execute()) {
        header("Location: matakuliah.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
