<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Mahasiswa</title>
</head>
<body>
    <h2 style="border: none;">CRUD Mahasiswa</h2>

    <form action="create_mahasiswa.php" method="POST">
        <table class="crud-header">
            <tr>
                <td>NIM:</td>
                <td><input type="text" name="nim" required></td>
            </tr>
            <tr>
                <td>Nama:</td>
                <td><input type="text" name="nama" pattern="[A-Za-z\s]+" required></td>
            </tr>
            <tr>
                <td>Jenis Kelamin:</td>
                <td>
                    <select name="jk" required>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Alamat:</td>
                <td><input type="text" name="alamat" required></td>
            </tr>
            <tr>
                <td>Telepon:</td>
                <td><input type="tel" name="telepon" required></td>
            </tr>
            <tr>
                <td>Kota:</td>
                <td><input type="text" name="kota" required></td>
            </tr>
            <tr>
                <td>Kode_pos:</td>
                <td><input type="text" name="kode_pos" required></td>
            </tr>
            <tr>
                <td>Hoby:</td>
                <td><input type="text" name="hoby" required></td>
            </tr>
            <tr>
                <td>Email:</td>
                <td><input type="email" name="email" required></td>
            </tr>
            <tr>
                <td>Foto:</td>
                <td><input type="file" name="foto"></td>
            </tr>
            <tr>
                <td colspan="2"><button type="submit">Tambah</button></td>
            </tr>
        </table>
    </form>

    <hr>

    <h3>Data Mahasiswa</h3>
    <table>
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Kota</th>
                <th>Kodepos</th>
                <th>Hoby</th>
                <th>Email</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <!-- Tampilkan data Mahasiswa dari database -->
            <?php
                // Sertakan file koneksi ke database
                include 'koneksi.php';

                // Query untuk menampilkan data Mahasiswa
                $query = "SELECT * FROM mahasiswa";
                $result = mysqli_query($koneksi, $query);

                // Loop untuk menampilkan setiap baris data
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $row['nim'] . "</td>";
                    echo "<td>" . $row['nama'] . "</td>";
                    echo "<td>" . $row['jk'] . "</td>";
                    echo "<td>" . $row['alamat'] . "</td>";
                    echo "<td>" . $row['telepon'] . "</td>";
                    echo "<td>" . $row['kota'] . "</td>";
                    echo "<td>" . $row['kodepos'] . "</td>";
                    echo "<td>" . $row['hoby'] . "</td>";
                    echo "<td>" . $row['email'] . "</td>";
                    echo "<td>" . $row['foto'] . "</td>";
                    echo "<td><a href='edit_mahasiswa.php?nim=" . $row['nim'] . "'>Edit</a> | <a href='delete_mahasiswa.php?nim=" . $row['nim'] . "'>Hapus</a></td>";
                    echo "</tr>";
                }

                // Tutup koneksi database
                mysqli_close($koneksi);
            ?>
        </tbody>
    </table>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        form {
            width: 50%;
            margin-bottom: 20px;
        }
        form input, select, button {
            width: 100%;
            margin-bottom: 10px;
        }
        .crud-header {
            border: none;
        }
    </style>
</body>
</html>
