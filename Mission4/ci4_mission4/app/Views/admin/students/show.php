<?= $this->extend('layout/template') ?>
<?= $this->section('title') ?>Detail Mahasiswa<?= $this->endSection() ?>
<?= $this->section('content') ?>
    <h2>Detail Mahasiswa: <?= $student['full_name'] ?></h2>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Informasi Pribadi</h5>
            <p><strong>Nama Lengkap:</strong> <?= $student['full_name'] ?></p>
            <p><strong>NIM:</strong> <?= $student['nim'] ?></p>
            <p><strong>Tahun Masuk:</strong> <?= $student['entry_year'] ?></p>
            <h5 class="card-title mt-4">Informasi Akun</h5>
            <p><strong>Username:</strong> <?= $student['username'] ?></p>
            <p><strong>Role:</strong> <?= ucfirst($student['role']) ?></p>
        </div>
    </div>
    <a href="/admin/students/edit/<?= $student['student_id'] ?>" class="btn btn-warning mt-3"><i class="bi bi-pencil"></i> Edit Mahasiswa</a>
    <a href="/admin/students" class="btn btn-secondary mt-3">Kembali</a>
<?= $this->endSection() ?>