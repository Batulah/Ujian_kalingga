<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM siswa WHERE id=$id");
$siswa = mysqli_fetch_assoc($data);

if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];
    $nis = $_POST['nis'];

    mysqli_query($conn, "UPDATE siswa SET nama='$nama', kelas='$kelas', jurusan='$jurusan', nis='$nis' WHERE id=$id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Siswa</title>
</head>
<body>
    <h2>Edit Siswa</h2>
    <form method="post" action="">
        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?= $siswa['nama'] ?>" required><br>
        <label>Kelas:</label><br>
        <input type="text" name="kelas" value="<?= $siswa['kelas'] ?>" required><br>
        <label>Jurusan:</label><br>
        <input type="text" name="jurusan" value="<?= $siswa['jurusan'] ?>" required><br>
        <label>NIS:</label><br>
        <input type="text" name="nis" value="<?= $siswa['nis'] ?>" required><br><br>
        <input type="submit" name="submit" value="Update">
    </form>
</body>
</html>
