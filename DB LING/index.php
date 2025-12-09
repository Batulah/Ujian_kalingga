<?php
include 'koneksi.php';

// Untuk Delete
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM siswa WHERE id=$id");
    header("Location: index.php");
}

// Ambil data siswa
$result = mysqli_query($conn, "SELECT * FROM siswa");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Siswa</title>
    <style>
        table { border-collapse: collapse; width: 70%; margin: 20px auto; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        a.button { padding: 5px 10px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 4px; }
        a.delete { background-color: #f44336; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Daftar Siswa</h2>
    <div style="text-align:center; margin-bottom:10px;">
        <a href="tambah.php" class="button">Tambah Siswa</a>
    </div>
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Jurusan</th>
            <th>NIS</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>
                    <td>".$no++."</td>
                    <td>".$row['nama']."</td>
                    <td>".$row['kelas']."</td>
                    <td>".$row['jurusan']."</td>
                    <td>".$row['nis']."</td>
                    <td>
                        <a href='edit.php?id=".$row['id']."' class='button'>Edit</a>
                        <a href='index.php?delete=".$row['id']."' class='button delete' onclick=\"return confirm('Yakin ingin hapus?')\">Hapus</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>

