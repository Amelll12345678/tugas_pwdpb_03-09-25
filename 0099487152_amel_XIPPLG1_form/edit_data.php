<?php
include 'koneksi.php';

$id = $_GET['id'];
$query = "SELECT * FROM siswa WHERE id='$id'";
$result = $koneksi->query($query);
$row = $result->fetch_assoc();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Edit Data Siswa</title>
</head>
<body>
  <h2>Edit Data Siswa</h2>
  <form action="proses_edit.php" method="post">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">

    <label>Nama:</label><br>
    <input type="text" name="nama" value="<?= $row['nama'] ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?= $row['email'] ?>" required><br><br>

    <label>Alamat:</label><br>
    <textarea name="alamat" rows="3" cols="30" required><?= $row['alamat'] ?></textarea><br><br>

    <button type="submit">Update</button>
  </form>
  <br>
  <a href="tampil_data.php">Kembali</a>
</body>
</html>
