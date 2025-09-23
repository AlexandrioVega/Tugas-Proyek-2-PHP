<?= $this->extend('layout/template') ?>
<?= $this->section('title') ?>Edit Mata Kuliah<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0"><i class="bi bi-book-half"></i> Form Edit Mata Kuliah</h4>
            </div>
            <div class="card-body form-container">
                
                <form id="courseEditForm" action="/admin/courses/update/<?= $course['course_id'] ?>" method="post" novalidate>
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="course_name" class="form-label required-field">Nama Mata Kuliah</label>
                        <input type="text" 
                               name="course_name" 
                               id="course_name"
                               class="form-control" 
                               value="<?= esc($course['course_name']) ?>"
                               required 
                               minlength="3" 
                               maxlength="100">
                        <div class="invalid-feedback"></div>
                        <div class="valid-feedback">Nama mata kuliah sudah valid</div>
                        <small class="form-text text-muted">3-100 karakter</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="credits" class="form-label required-field">SKS (Sistem Kredit Semester)</label>
                        <input type="number" 
                               name="credits" 
                               id="credits"
                               class="form-control" 
                               value="<?= esc($course['credits']) ?>"
                               min="1" 
                               max="6" 
                               required>
                        <div class="invalid-feedback"></div>
                        <div class="valid-feedback">SKS sudah valid</div>
                        <small class="form-text text-muted">1-6 SKS</small>
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="/admin/courses" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save"></i>
                            <span class="submit-text">Update Mata Kuliah</span>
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
    const courseEditValidator = new FormValidator('courseEditForm', {
        submitCallback: function(e) {
            e.preventDefault();
            handleFormSubmit();
        }
    });
    
    async function handleFormSubmit() {
        courseEditValidator.showLoading(true);
        
        try {
            // Submit form normally
            document.getElementById('courseEditForm').removeEventListener('submit', function() {});
            document.getElementById('courseEditForm').submit();
            
        } catch (error) {
            console.error('Error:', error);
            showToast('danger', 'Terjadi kesalahan saat menyimpan data');
            courseEditValidator.showLoading(false);
        }
    }
});
</script>
<?= $this->endSection() ?>