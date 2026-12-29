<?php

include "Koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Akses tidak diizinkan.");
}

$nama = trim($_POST["nama"] ?? "");
$alamat = trim($_POST["alamat"] ?? "");
$jenis_kelamin = $_POST["jenis_kelamin"] ?? "";
$agama = $_POST["agama"] ?? "";

if (
    $nama === "" ||
    $alamat === "" ||
    $jenis_kelamin === "" ||
    $agama === ""
) {
    die("Semua data wajib diisi!");
}

$sql = "INSERT INTO calon_siswa
        (nama, alamat, jenis_kelamin, agama)
        VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Query gagal: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "ssss",
    $nama,
    $alamat,
    $jenis_kelamin,
    $agama
);

if (mysqli_stmt_execute($stmt)) {
    echo "<h2>Pendaftaran Berhasil!</h2>";
    echo "<p>Data siswa berhasil disimpan.</p>";
    echo '<a href="Form-daftar.php">Kembali ke Formulir</a>';
} else {
    echo "Gagal menyimpan data: " .
         mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

?>