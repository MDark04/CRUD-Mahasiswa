<?php
include 'koneksi.php';

$kodemtk = $_GET['kodemtk'];

$query = "SELECT * FROM matakuliah WHERE kodemtk='$kodemtk'";
$result = mysqli_query($koneksi, $query);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Matakuliah</title>
</head>
<body>
    <h2>Edit Matakuliah</h2>

    <form action="crudmatakuliah.php" method="POST">
        <input type="hidden" name="kodemtk" value="<?php echo $row['kodemtk']; ?>">
        Kode Matakuliah: <input type="text" name="kodemtk" value="<?php echo $row['kodemtk']; ?>" readonly><br>
        Nama Matakuliah: <input type="text" name="namamtk" value="<?php echo $row['namamtk']; ?>" required><br>
        SKS: <input type="number" name="sks" value="<?php echo $row['sks']; ?>" min="1" max="5" required><br>
        Semester: <input type="text" name="semester" value="<?php echo $row['semester']; ?>" required><br>
        <button type="submit">Simpan</button>
    </form>

    <a href="crudmatakuliah.php">Kembali</a>
</body>
</html>
