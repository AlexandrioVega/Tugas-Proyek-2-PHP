<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?? 'Website SMA XYZ' ?></title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; }
        .container { width: 800px; margin: 0 auto; border: 1px solid #000; }
        .header, .footer { padding: 15px; border-bottom: 1px solid #000; }
        .footer { border-top: 1px solid #000; border-bottom: none; }
        .menu { border-bottom: 1px solid #000; padding: 10px; text-align: left; }
        .menu a { margin-right: 20px; text-decoration: none; }
        .content { padding: 30px; min-height: 200px; }
        table { margin: 0 auto; border-collapse: collapse; }
        table, th, td { border: 1px solid black; padding: 8px; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>WEBSITE SMA XYZ</h2>
    </div>

    <div class="menu">
        <a href="<?= site_url('home'); ?>">Home</a>

        <?php if (session()->get('role') === 'admin'): ?>
            <a href="<?= site_url('mahasiswa'); ?>">Tabel Mahasiswa</a>
            <a href="<?= site_url('courses'); ?>">Kelola Courses</a>
        <?php elseif (session()->get('role') === 'student'): ?>
            <a href="<?= site_url('courses'); ?>">Daftar Courses</a>
            <a href="<?= site_url('mycourses'); ?>">Mata Kuliah Saya</a> <?php endif; ?>

        <?php if (session()->get('logged_in')): ?>
            <a href="<?= site_url('logout'); ?>">Log out</a>
        <?php else: ?>
            <a href="<?= site_url('login'); ?>">Login</a>
            <a href="<?= site_url('register'); ?>">Register</a>
        <?php endif; ?>
    </div>


    <div class="content">
        <?= $content ?>
    </div>

    <div class="footer">
        <b>Bandung - Jawa Barat</b>
    </div>
</div>
</body>
</html>