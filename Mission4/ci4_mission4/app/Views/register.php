<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
Register
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
             <div class="card-header text-center bg-secondary text-white">
                <h4>REGISTER AKUN MAHASISWA</h4>
            </div>
            <div class="card-body">
                <form action="/register" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="full_name" class="form-label">Nama Lengkap</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                     <div class="mb-3">
                        <label for="nim" class="form-label">NIM (Nomor Induk Mahasiswa)</label>
                        <input type="text" name="nim" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="entry_year" class="form-label">Tahun Masuk</label>
                        <input type="number" name="entry_year" class="form-control" min="2000" max="2025" required>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Register</button>
                        <a href="/login" class="btn btn-outline-secondary">Sudah Punya Akun? Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>