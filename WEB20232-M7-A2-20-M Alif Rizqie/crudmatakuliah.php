<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Matakuliah</title>
    <style>
        /* Tambahkan CSS sesuai kebutuhan */
    </style>
</head>
<body>
    <h2>CRUD Matakuliah</h2>

    <!-- Form untuk menambahkan Matakuliah -->
    <table>
        <form action="create_matakuliah.php" method="POST">
            <tr>
                <td>Kode Matakuliah:</td>
                <td><input type="text" name="kodemtk" required></td>
            </tr>
            <tr>
                <td>Nama Matakuliah:</td>
                <td><input type="text" name="namamtk" required></td>
            </tr>
            <tr>
                <td>SKS:</td>
                <td><input type="number" name="sks" min="1" max="5" required></td>
            </tr>
            <tr>
                <td>Semester:</td>
                <td><input type="text" name="semester" required></td>
            </tr>
            <tr>
                <td colspan="2"><button type="submit">Tambah</button></td>
            </tr>
        </form>
    </table>

    <hr>

    <h3>Data Matakuliah</h3>
    <table border="1">
        <thead>
            <tr>
                <th>Kode Matakuliah</th>
                <th>Nama Matakuliah</th>
                <th>SKS</th>
                <th>Semester</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <!-- Tampilkan data Matakuliah dari database -->
            <?php
                include 'koneksi.php';

                $query = "SELECT * FROM matakuliah";
                $result = mysqli_query($koneksi, $query);

                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $row['kodemtk'] . "</td>";
                    echo "<td>" . $row['namamtk'] . "</td>";
                    echo "<td>" . $row['sks'] . "</td>";
                    echo "<td>" . $row['semester'] . "</td>";
                    echo "<td><a href='edit_matakuliah.php?kodemtk=" . $row['kodemtk'] . "'>Edit</a> | <a href='delete_matakuliah.php?kodemtk=" . $row['kodemtk'] . "'>Hapus</a></td>";
                    echo "</tr>";
                }

                mysqli_close($koneksi);
            ?>
        </tbody>
    </table>
</body>
</html>
