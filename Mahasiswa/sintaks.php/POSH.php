<!DOCTYPE html>
<html>
<head><title>Belajar POST</title></head>
<body>
    <form method="POST" action="">
        Username: <input type="text" name="username"><br>
        Password: <input type="password" name="password"><br>
        <button type="submit">Login</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "Username: " . $_POST['username'] . "<br>";
        echo "Password: " . $_POST['password'];
    }
    ?>
</body>
</html>
