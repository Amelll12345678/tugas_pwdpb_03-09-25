<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id     = $_POST['id'];
    $nama   = $_POST['nama'];
    $email  = $_POST['email'];
    $alamat = $_POST['alamat'];

    $query = "INSERT INTO siswa (id, nama, email, alamat) 
              VALUES ('$id', '$nama', '$email', '$alamat')";

    if ($koneksi->query($query) === TRUE) {
        echo "✅ Data berhasil disimpan! <br>";
        echo "<a href='tampil_data.php'>Lihat Data</a>";
    } else {
        echo "❌ Error: " . $koneksi->error;
    }
}
?>
