<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Mahasiswa</title>
    <style>
        /* Tambahkan gaya CSS sesuai kebutuhan Anda */
    </style>
</head>
<body>
    <h2>Delete Mahasiswa</h2>

    <?php
    // Sertakan file koneksi.php untuk menghubungkan ke database
    include 'koneksi.php';

    // Ambil NIM mahasiswa yang akan dihapus
    $nim = $_GET['nim'];

    // Query untuk menghapus data mahasiswa berdasarkan NIM
    $query = "DELETE FROM mahasiswa WHERE nim='$nim'";

    // Eksekusi query
    if (mysqli_query($koneksi, $query)) {
        echo "Data mahasiswa berhasil dihapus";
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
    }

    // Tutup koneksi database
    mysqli_close($koneksi);
    ?>

    <!-- Tombol kembali -->
    <a href="crudmahasiswa.php">Kembali</a>
</body>
</html>
