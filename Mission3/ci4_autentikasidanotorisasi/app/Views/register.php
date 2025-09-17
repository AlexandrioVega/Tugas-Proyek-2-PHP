<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
    <h2>Form Register</h2>

    <?php if(session()->getFlashdata('errors')): ?>
        <ul style="color:red;">
            <?php foreach(session()->getFlashdata('errors') as $err): ?>
                <li><?= $err ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="<?= site_url('auth/saveRegister') ?>" method="post">
        <label>NIM (Username):</label><br>
        <input type="text" name="nim" value="<?= old('nim') ?>" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <label>Nama Lengkap:</label><br>
        <input type="text" name="full_name" value="<?= old('full_name') ?>" required><br><br>

        <label>Umur:</label><br>
        <input type="text" name="umur" value="<?= old('umur') ?>" required><br><br>

        <label>Angkatan (Entry Year):</label><br>
        <input type="text" name="entry_year" value="<?= old('entry_year') ?>" required><br><br>

        <button type="submit">Daftar</button>
    </form>
</body>
</html>     