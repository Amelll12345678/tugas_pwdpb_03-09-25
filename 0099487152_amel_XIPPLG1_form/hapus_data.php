<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "DELETE FROM siswa WHERE id='$id'";

    if ($koneksi->query($query) === TRUE) {
        echo "✅ Data berhasil dihapus! <br>";
        echo "<a href='tampil_data.php'>Lihat Data</a>";
    } else {
        echo "❌ Error: " . $koneksi->error;
    }
}
?>
