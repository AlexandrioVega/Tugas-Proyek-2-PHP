<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "mahasiswa";
$conn = new mysqli($host, $user, $pass, $db);

$nim = $_GET['nim'];
$sql = "SELECT * FROM biodata WHERE nim='$nim'";
$result = $conn->query($sql);
$mhs = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $jk   = $_POST['jenis_kelamin'];
    $tgl  = $_POST['tanggal_lahir'];

    $sql = "UPDATE biodata SET nama='$nama', jenis_kelamin='$jk', tanggal_lahir='$tgl' WHERE nim='$nim'";
    if ($conn->query($sql)) {
        header("Location: index.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Mahasiswa</title></head>
<body>
    <h2>Edit Mahasiswa</h2>
    <form method="post">
        <p>NIM: <?= $mhs['nim']; ?></p>
        <p>Nama: <input type="text" name="nama" value="<?= $mhs['nama']; ?>" required></p>
        <p>Jenis Kelamin: 
            <select name="jenis_kelamin">
                <option <?= $mhs['jenis_kelamin']=='Laki-laki'?'selected':''; ?>>Laki-laki</option>
                <option <?= $mhs['jenis_kelamin']=='Perempuan'?'selected':''; ?>>Perempuan</option>
            </select>
        </p>
        <p>Tanggal Lahir: <input type="date" name="tanggal_lahir" value="<?= $mhs['tanggal_lahir']; ?>" required></p>
        <p><button type="submit">Update</button></p>
    </form>
    <p><a href="index.php">Kembali</a></p>
</body>
</html>
