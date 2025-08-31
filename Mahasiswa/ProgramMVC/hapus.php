<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "mahasiswa";
$conn = new mysqli($host, $user, $pass, $db);

$nim = $_GET['nim'];
$sql = "DELETE FROM biodata WHERE nim='$nim'";

if ($conn->query($sql)) {
    header("Location: index.php");
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>
