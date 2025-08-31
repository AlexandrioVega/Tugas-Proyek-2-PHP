<?php

$host = "localhost";
$user = "root";   
$pass = "";       
$db   = "mahasiswa";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}



$keyword = isset($_GET['cari']) ? $conn->real_escape_string($_GET['cari']) : '';
$sql = "SELECT * FROM biodata";
if ($keyword != '') {
    $sql .= " WHERE nim LIKE '%$keyword%' OR nama LIKE '%$keyword%'";
}
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mahasiswa</title>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>

    
    <form method="GET" action="">
        <input type="text" name="cari" placeholder="Cari NIM / Nama..." value="<?= $keyword ?>">
        <button type="submit">Cari</button>
    </form>
    <br>

    <a href="tambah.php">+ Tambah Data</a>
    <br><br>

    <table border="1" cellpadding="8">
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['nim'] ?></td>
            <td><?= $row['nama'] ?></td>
            <td>
                <a href="detaildata.php?nim=<?= $row['nim'] ?>">Detail</a> | 
                <a href="edit.php?nim=<?= $row['nim'] ?>">Edit</a> | 
                <a href="hapus.php?nim=<?= $row['nim'] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
