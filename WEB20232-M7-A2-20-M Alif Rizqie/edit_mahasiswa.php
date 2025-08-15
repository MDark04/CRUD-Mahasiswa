<?php
// Sertakan file koneksi.php untuk menghubungkan ke database
include 'koneksi.php';

// Ambil NIM mahasiswa yang akan diubah
$nim = $_GET['nim'];

// Ambil data mahasiswa berdasarkan NIM
$query = "SELECT * FROM mahasiswa WHERE nim='$nim'";
$result = mysqli_query($koneksi, $query);
$row = mysqli_fetch_assoc($result);

// Cek apakah data mahasiswa ditemukan
if (!$row) {
    echo "Data mahasiswa tidak ditemukan";
    exit();
}

// Jika form disubmit, lakukan update data mahasiswa
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form edit mahasiswa
    $nama = $_POST['nama'];
    $jk = $_POST['jk'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];
    $kota = $_POST['kota'];
    $kode_pos = $_POST['kode_pos'];
    $hoby = $_POST['hoby'];
    $email = $_POST['email'];
    $foto = $_POST['foto']; // Perlu direvisi untuk menghandle file foto

    // Query untuk update data mahasiswa
    $query = "UPDATE mahasiswa SET 
                nama='$nama', 
                jk='$jk', 
                alamat='$alamat', 
                telepon='$telepon', 
                kota='$kota', 
                kode_pos='$kode_pos', 
                hoby='$hoby', 
                email='$email', 
                foto='$foto' 
              WHERE nim='$nim'";

    // Eksekusi query
    if (mysqli_query($koneksi, $query)) {
        echo "Data mahasiswa berhasil diupdate";
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
    }

    // Tutup koneksi database
    mysqli_close($koneksi);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
    <style>
        /* Tambahkan CSS sesuai kebutuhan */
    </style>
</head>
<body>
    <h2>Edit Mahasiswa</h2>

    <!-- Form untuk mengedit Mahasiswa -->
    <form action="" method="POST">
        <!-- Tampilkan data mahasiswa yang akan diubah -->
        NIM: <?php echo $nim; ?><br>
        Nama: <input type="text" name="nama" value="<?php echo $row['nama']; ?>" required><br>
        Jenis Kelamin: 
        <select name="jk" required>
            <option value="L" <?php if ($row['jk'] == 'L') echo 'selected'; ?>>Laki-laki</option>
            <option value="P" <?php if ($row['jk'] == 'P') echo 'selected'; ?>>Perempuan</option>
        </select><br>
        Alamat: <input type="text" name="alamat" value="<?php echo $row['alamat']; ?>" required><br>
        Telepon: <input type="tel" name="telepon" value="<?php echo $row['telepon']; ?>" required><br>
        Kota: <input type="text" name="kota" value="<?php echo $row['kota']; ?>" required><br>
        Kode_pos: <input type="text" name="kode_pos" value="<?php echo $row['kode_pos']; ?>" required><br>
        Hoby: <input type="text" name="hoby" value="<?php echo $row['hoby']; ?>" required><br>
        Email: <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br>
        Foto: <input type="file" name="foto" value="<?php echo $row['foto']; ?>"><br>
        <button type="submit">Simpan</button>
    </form>
    <!-- Tombol kembali -->
    <a href="crudmahasiswa.php">Kembali</a>
</body>
</html>
