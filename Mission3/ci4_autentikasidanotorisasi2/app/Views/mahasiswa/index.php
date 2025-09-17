<h2>Daftar Mahasiswa</h2>

<a href="<?= site_url('mahasiswa/create') ?>">Tambah Mahasiswa</a><br><br>

<?php if(session()->getFlashdata('success')): ?>
    <p style="color:green;"><?= session()->getFlashdata('success') ?></p>
<?php endif; ?>

<table border="1" cellpadding="8">
    <tr>
        <th>NIM</th>
        <th>Nama Lengkap</th>
        <th>Umur</th>
        <th>Angkatan</th>
        <th>Aksi</th>
    </tr>
    <?php foreach($mahasiswa as $m): ?>
    <tr>
        <td><?= $m['nim'] ?></td>
        <td><?= $m['full_name'] ?></td>
        <td><?= $m['umur'] ?></td>
        <td><?= $m['entry_year'] ?></td>
        <td>
            <a href="<?= site_url('mahasiswa/detail/'.$m['nim']) ?>">Detail</a> |
            <a href="<?= site_url('mahasiswa/edit/'.$m['nim']) ?>">Edit</a> |
            <a href="<?= site_url('mahasiswa/delete/'.$m['nim']) ?>" onclick="return confirm('Hapus data?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>