<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "mahasiswa";
$conn = new mysqli($host, $user, $pass, $db);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim  = $_POST['nim'];
    $nama = $_POST['nama'];
    $jk   = $_POST['jenis_kelamin'];
    $tgl  = $_POST['tanggal_lahir'];

    $sql = "INSERT INTO biodata (nim, nama, jenis_kelamin, tanggal_lahir) VALUES ('$nim','$nama','$jk','$tgl')";
    if ($conn->query($sql)) {
        header("Location: index.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Tambah Mahasiswa</title></head>
<body>
    <h2>Tambah Mahasiswa</h2>
    <form method="post">
        <p>NIM: <input type="text" name="nim" required></p>
        <p>Nama: <input type="text" name="nama" required></p>
        <p>Jenis Kelamin: 
            <select name="jenis_kelamin">
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </p>
        <p>Tanggal Lahir: <input type="date" name="tanggal_lahir" required></p>
        <p><button type="submit">Simpan</button></p>
    </form>
    <p><a href="index.php">Kembali</a></p>
</body>
</html>
