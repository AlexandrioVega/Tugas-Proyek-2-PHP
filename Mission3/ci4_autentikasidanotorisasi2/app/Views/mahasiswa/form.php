<h2><?= isset($mhs) ? 'Edit Mahasiswa' : 'Tambah Mahasiswa' ?></h2>

<?php if(session()->getFlashdata('validation')): ?>
    <ul style="color:red;">
        <?php foreach(session()->getFlashdata('validation')->getErrors() as $err): ?>
            <li><?= $err ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" action="<?= $action ?>">
    <?php if(!isset($mhs)): ?>
        <label>NIM:</label>
        <input type="text" name="nim" value="<?= old('nim') ?>"><br><br>
    <?php else: ?>
        <p><b>NIM:</b> <?= $mhs['nim'] ?></p>
    <?php endif; ?>

    <label>Full Name:</label>
    <input type="text" name="full_name" value="<?= isset($mhs) ? $mhs['full_name'] : old('full_name') ?>"><br><br>

    <label>Umur:</label>
    <input type="text" name="umur" value="<?= isset($mhs) ? $mhs['umur'] : old('umur') ?>"><br><br>

    <?php if(!isset($mhs)): ?>
        <label>Angkatan (Entry Year):</label><br>
        <input type="text" name="entry_year" value="<?= old('entry_year') ?>"><br><br>
        
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
    <?php else: ?>
        <p><b>Angkatan:</b> <?= $mhs['entry_year'] ?></p>
    <?php endif; ?>

    <button type="submit">Simpan</button>
</form>

<a href="<?= site_url('mahasiswa') ?>">Kembali ke daftar</a>