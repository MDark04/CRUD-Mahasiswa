<?php
// Sertakan file koneksi.php untuk menghubungkan ke database
include 'koneksi.php';

// Ambil data dari form tambah mahasiswa
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jk = $_POST['jk'];
$alamat = $_POST['alamat'];
$telepon = $_POST['telepon'];
$kota = $_POST['kota'];
$kode_pos = $_POST['kode_pos'];
$hoby = $_POST['hoby'];
$email = $_POST['email'];
$foto = $_POST['foto']; // Perlu direvisi untuk menghandle file foto

// Query untuk menyimpan data mahasiswa ke database
$query = "INSERT INTO mahasiswa (nim, nama, jk, alamat, telepon, kota, kode_pos, hoby, email, foto) 
          VALUES ('$nim', '$nama', '$jk', '$alamat', '$telepon', '$kota', '$kode_pos', '$hoby', '$email', '$foto')";

// Eksekusi query
if (mysqli_query($koneksi, $query)) {
?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>CRUD Mahasiswa</title>
        <style>
            table {
                border-collapse: collapse;
                width: 50%;
            }
            th, td {
                border: 1px solid black;
                padding: 8px;
                text-align: left;
            }
        </style>
    </head>
    <body>
        <h2>Data Mahasiswa Telah Ditambahkan</h2>
        <table>
            <tr>
                <td>NIM:</td>
                <td><?php echo $nim; ?></td>
            </tr>
            <tr>
                <td>Nama:</td>
                <td><?php echo $nama; ?></td>
            </tr>
            <tr>
                <td>Jenis Kelamin:</td>
                <td><?php echo $jk; ?></td>
            </tr>
            <tr>
                <td>Alamat:</td>
                <td><?php echo $alamat; ?></td>
            </tr>
            <tr>
                <td>Telepon:</td>
                <td><?php echo $telepon; ?></td>
            </tr>
            <tr>
                <td>Kota:</td>
                <td><?php echo $kota; ?></td>
            </tr>
            <tr>
                <td>Kode_pos:</td>
                <td><?php echo $kode_pos; ?></td>
            </tr>
            <tr>
                <td>Hoby:</td>
                <td><?php echo $hoby; ?></td>
            </tr>
            <tr>
                <td>Email:</td>
                <td><?php echo $email; ?></td>
            </tr>
            <tr>
                <td>Foto:</td>
                <td><?php echo $foto; ?></td>
            </tr>
        </table>
        
        <!-- Tombol kembali -->
        <a href="crudmahasiswa.php">Kembali</a>
    </body>
    </html>
<?php
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
}

// Tutup koneksi database
mysqli_close($koneksi);
?>
