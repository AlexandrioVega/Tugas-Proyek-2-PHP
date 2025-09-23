<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
Dashboard Mahasiswa
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="jumbotron">
    <h1 class="display-4">Halo, <?= session()->get('full_name') ?>!</h1>
    <p class="lead">Ini adalah halaman dashboard Anda.</p>
    <hr class="my-4">
</div>

<h4>Mata Kuliah yang Anda Ambil:</h4>
<?php if(empty($enrolled_courses)): ?>
    <div class="alert alert-info">Anda belum mengambil mata kuliah apapun.</div>
<?php else: ?>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Tanggal Ambil</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($enrolled_courses as $course): ?>
        <tr>
            <td><?= $course['course_name'] ?></td>
            <td><?= $course['credits'] ?></td>
            <td><?= $course['enroll_date'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
<?= $this->endSection() ?>