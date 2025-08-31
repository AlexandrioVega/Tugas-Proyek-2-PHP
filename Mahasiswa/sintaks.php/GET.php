<!DOCTYPE html>
<html>
<head><title>Belajar GET</title></head>
<body>

    <?php
    if (isset($_GET['nama']) && isset($_GET['umur'])) {
        echo "Halo, " . $_GET['nama'] . ". Umur kamu " . $_GET['umur'] . " tahun.";
    }
    ?>
</body>
</html>
