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

    <label>Nama:</label>
    <input type="text" name="nama" value="<?= isset($mhs) ? $mhs['nama'] : old('nama') ?>"><br><br>

    <label>Umur:</label>
    <input type="text" name="umur" value="<?= isset($mhs) ? $mhs['umur'] : old('umur') ?>"><br><br>

    <button type="submit">Simpan</button>
</form>

<a href="<?= site_url('mahasiswa') ?>">Kembali ke daftar</a>
