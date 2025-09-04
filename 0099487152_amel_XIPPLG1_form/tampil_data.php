<?php
include 'koneksi.php';

$query  = "SELECT * FROM siswa";
$result = $koneksi->query($query);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Data Siswa</title>
</head>
<body>
  <h2>Data Siswa</h2>
  <a href="tambah_data.php">+ Tambah Data</a>
  <br><br>
  <?php if ($result && $result->num_rows > 0): ?>
    <table border="1" cellpadding="6" cellspacing="0">
      <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Alamat</th>
        <th>Aksi</th>
      </tr>

      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['id']) ?></td>
          <td><?= htmlspecialchars($row['nama']) ?></td>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= htmlspecialchars($row['alamat']) ?></td>
          <td>
            <a href="edit_data.php?id=<?= urlencode($row['id']) ?>">Edit</a> | 
            <a href="hapus_data.php?id=<?= urlencode($row['id']) ?>" 
               onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  <?php else: ?>
    <p>Tidak ada data siswa.</p>
  <?php endif; ?>
</body>
</html>
