<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Tambah Data Siswa</title>
</head>
<body>
  <h2>Form Tambah Data Siswa</h2>
  <form action="proses_tambah.php" method="post">
    <label>ID:</label><br>
    <input type="text" name="id" required><br><br>

    <label>Nama:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Alamat:</label><br>
    <textarea name="alamat" rows="3" cols="30" required></textarea><br><br>

    <button type="submit">Simpan</button>
  </form>
  <br>
  <a href="tampil_data.php">Lihat Data Siswa</a>
</body>
</html>
