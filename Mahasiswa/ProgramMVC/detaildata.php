<?php
$host = "localhost";
$user = "root";   
$pass = "";       
$db   = "mahasiswa"; 

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if (isset($_GET['nim'])) {
    $nim = $conn->real_escape_string($_GET['nim']);
    $sql = "SELECT * FROM biodata WHERE nim='$nim'"; 
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $mhs = $result->fetch_assoc();
    } else {
        $mhs = null;
    }
} else {
    $mhs = null;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Mahasiswa</title>
</head>
<body>
    <h2>Detail Mahasiswa</h2>

    <?php if ($mhs): ?>
        <p><strong>NIM:</strong> <?= $mhs['nim']; ?></p>
        <p><strong>Nama:</strong> <?= $mhs['nama']; ?></p>
        <p><strong>Jenis Kelamin:</strong> <?= $mhs['jenis_kelamin']; ?></p>
        <p><strong>Tanggal Lahir:</strong> <?= $mhs['tanggal_lahir']; ?></p>
    <?php else: ?>
        <p>Data tidak ditemukan.</p>
    <?php endif; ?>

    <p><a href="display_dan_view_detail.php">Kembali ke Daftar</a></p>
</body>
</html>
<?php
$conn->close();
?>
