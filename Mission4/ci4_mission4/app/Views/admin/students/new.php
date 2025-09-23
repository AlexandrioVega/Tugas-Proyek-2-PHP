<?= $this->extend('layout/template') ?>
<?= $this->section('title') ?>Tambah Mahasiswa<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-person-plus"></i> Form Tambah Mahasiswa</h4>
            </div>
            <div class="card-body form-container">
                
                <?php if(session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger">
                        <h6><i class="bi bi-exclamation-triangle"></i> Terdapat kesalahan:</h6>
                        <ul class="mb-0">
                            <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                                <li><?= $error ?></li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle"></i> <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>
                
                <form id="studentForm" action="/admin/students" method="post" novalidate>
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <h6 class="text-muted border-bottom pb-2 mb-3">Informasi Pribadi</h6>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="full_name" class="form-label required-field">Nama Lengkap</label>
                                <input type="text" 
                                       name="full_name" 
                                       id="full_name"
                                       class="form-control" 
                                       value="<?= old('full_name') ?>" 
                                       required 
                                       minlength="3" 
                                       maxlength="100">
                                <div class="invalid-feedback"></div>
                                <div class="valid-feedback">Nama lengkap sudah valid</div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nim" class="form-label required-field">NIM</label>
                                <input type="text" 
                                       name="nim" 
                                       id="nim"
                                       class="form-control" 
                                       value="<?= old('nim') ?>" 
                                       required
                                       minlength="8" 
                                       maxlength="15" 
                                       pattern="[0-9]+">
                                <div class="invalid-feedback"></div>
                                <div class="valid-feedback">NIM sudah valid</div>
                                <small class="form-text text-muted">8-15 digit angka</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="entry_year" class="form-label required-field">Tahun Masuk</label>
                                <input type="number" 
                                       name="entry_year" 
                                       id="entry_year"
                                       class="form-control" 
                                       value="<?= old('entry_year', date('Y')) ?>" 
                                       min="2000" 
                                       max="2025" 
                                       required>
                                <div class="invalid-feedback"></div>
                                <div class="valid-feedback">Tahun masuk sudah valid</div>
                            </div>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="row">
                        <div class="col-md-12">
                            <h6 class="text-muted border-bottom pb-2 mb-3">Informasi Akun</h6>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="username" class="form-label required-field">Username</label>
                                <input type="text" 
                                       name="username" 
                                       id="username"
                                       class="form-control" 
                                       value="<?= old('username') ?>" 
                                       required
                                       minlength="3" 
                                       maxlength="50">
                                <div class="invalid-feedback"></div>
                                <div class="valid-feedback">Username sudah valid</div>
                                <small class="form-text text-muted">Minimal 3 karakter, hanya huruf, angka, dan underscore</small>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password" class="form-label required-field">Password</label>
                                <input type="password" 
                                       name="password" 
                                       id="password"
                                       class="form-control" 
                                       required
                                       minlength="6">
                                <div class="invalid-feedback"></div>
                                <div class="valid-feedback">Password sudah valid</div>
                                <small class="form-text text-muted">Minimal 6 karakter</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="/admin/students" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i>
                            <span class="submit-text">Simpan Mahasiswa</span>
                            <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('pageScripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize form validator
    const studentValidator = new FormValidator('studentForm', {
        submitCallback: function(e) {
            e.preventDefault();
            handleFormSubmit();
        }
    });
    
    async function handleFormSubmit() {
        studentValidator.showLoading(true);
        
        try {
            const formData = new FormData(document.getElementById('studentForm'));
            
            // Submit form normally (not AJAX in this case since we want server-side validation)
            document.getElementById('studentForm').removeEventListener('submit', function() {});
            document.getElementById('studentForm').submit();
            
        } catch (error) {
            console.error('Error:', error);
            showToast('danger', 'Terjadi kesalahan saat menyimpan data');
            studentValidator.showLoading(false);
        }
    }
});
</script>
<?= $this->endSection() ?>