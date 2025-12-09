<?php
include 'koneksi.php';

if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];
    $nis = $_POST['nis'];

    mysqli_query($conn, "INSERT INTO siswa (nama, kelas, jurusan, nis) VALUES ('$nama','$kelas','$jurusan','$nis')");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Siswa</title>
</head>
<body>
    <h2>Tambah Siswa</h2>
    <form method="post" action="">
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br>
        <label>Kelas:</label><br>
        <input type="text" name="kelas" required><br>
        <label>Jurusan:</label><br>
        <input type="text" name="jurusan" required><br>
        <label>NIS:</label><br>
        <input type="text" name="nis" required><br><br>
        <input type="submit" name="submit" value="Simpan">
    </form>
</body>
</html>
    