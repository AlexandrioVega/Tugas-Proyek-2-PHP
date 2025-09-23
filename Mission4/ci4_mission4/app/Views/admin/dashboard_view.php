<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
Admin Dashboard
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="jumbotron">
    <h1 class="display-4">Selamat Datang, <?= session()->get('full_name') ?>!</h1>
    <p class="lead">Anda login sebagai <strong>Admin</strong>.</p>
    <hr class="my-4">
    <p>Gunakan menu navigasi di atas untuk mengelola data mahasiswa dan mata kuliah.</p>
</div>
<?= $this->endSection() ?>