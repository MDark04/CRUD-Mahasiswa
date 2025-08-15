<?php
include 'koneksi.php';

$kodemtk = $_GET['kodemtk'];

$query = "DELETE FROM matakuliah WHERE kodemtk='$kodemtk'";

if (mysqli_query($koneksi, $query)) {
    echo "Data matakuliah berhasil dihapus"; "<br>";
    echo "<a href='crudmatakuliah.php'>Kembali</a>";
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
    echo "<a href='crudmatakuliah.php'>Kembali</a>";
}

mysqli_close($koneksi);
?>
