<?php
include 'koneksi.php';

$kodemtk = $_POST['kodemtk'];
$namamtk = $_POST['namamtk'];
$sks = $_POST['sks'];
$semester = $_POST['semester'];

$query = "INSERT INTO matakuliah (kodemtk, namamtk, sks, semester) 
          VALUES ('$kodemtk', '$namamtk', '$sks', '$semester')";

if (mysqli_query($koneksi, $query)) {
    echo "Data matakuliah berhasil ditambahkan";
    echo "<br><br>";
    echo "<a href='crudmatakuliah.php'>Kembali</a>";
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>
