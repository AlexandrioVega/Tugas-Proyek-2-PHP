<h2>Detail Mahasiswa</h2>
<p><b>NIM:</b> <?= $mhs['nim'] ?></p>
<p><b>Nama:</b> <?= $mhs['full_name'] ?></p>
<p><b>Umur:</b> <?= $mhs['umur'] ?></p>
<p><b>Angkatan:</b> <?= $mhs['entry_year'] ?></p>

<a href="<?= site_url('mahasiswa') ?>">Kembali ke daftar</a>