<?= $this->extend('layout/template') ?>
<?= $this->section('title') ?>Kelola Mahasiswa<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-people"></i> Daftar Mahasiswa</h2>
    <a href="/admin/students/new" class="btn btn-primary">
        <i class="bi bi-person-plus"></i> Tambah Mahasiswa
    </a>
</div>

<?php if(session()->getFlashdata('message')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle"></i> <?= session()->getFlashdata('message') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle"></i> <?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <?php if(empty($students)): ?>
            <div class="text-center py-5">
                <i class="bi bi-people" style="font-size: 4rem; color: #dee2e6;"></i>
                <h5 class="text-muted mt-3">Belum Ada Mahasiswa</h5>
                <p class="text-muted">Silakan tambah mahasiswa baru untuk mulai mengelola data.</p>
                <a href="/admin/students/new" class="btn btn-primary">
                    <i class="bi bi-person-plus"></i> Tambah Mahasiswa Pertama
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>NIM</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>Tahun Masuk</th>
                            <th width="200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($students as $student): ?>
                        <tr>
                            <td>
                                <code><?= $student['nim'] ?></code>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-placeholder bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px; font-size: 14px;">
                                        <?= strtoupper(substr($student['full_name'], 0, 2)) ?>
                                    </div>
                                    <strong><?= esc($student['full_name']) ?></strong>
                                </div>
                            </td>
                            <td><?= esc($student['username']) ?></td>
                            <td>
                                <span class="badge bg-info"><?= $student['entry_year'] ?></span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="/admin/students/show/<?= $student['student_id'] ?>" 
                                       class="btn btn-sm btn-outline-info" 
                                       title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="/admin/students/edit/<?= $student['student_id'] ?>" 
                                       class="btn btn-sm btn-outline-warning" 
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button class="btn btn-sm btn-outline-danger" 
                                            title="Hapus"
                                            onclick="deleteStudent('<?= esc($student['full_name']) ?>', '<?= $student['nim'] ?>', <?= $student['student_id'] ?>)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3 text-muted">
                <small>Total: <?= count($students) ?> mahasiswa</small>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Konfirmasi Delete -->
<div class="modal fade" id="deleteStudentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle text-danger"></i>
                    Konfirmasi Hapus Mahasiswa
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <strong>Perhatian!</strong> Tindakan ini akan menghapus:
                    <ul class="mb-0 mt-2">
                        <li>Data mahasiswa</li>
                        <li>Akun login mahasiswa</li>
                        <li>Riwayat pengambilan mata kuliah</li>
                    </ul>
                </div>
                <p id="deleteStudentMessage">
                    Apakah Anda yakin ingin menghapus mahasiswa ini?
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x"></i> Batal
                </button>
                <button type="button" class="btn btn-danger" id="confirmDeleteStudent">
                    <i class="bi bi-trash"></i>
                    <span class="delete-text">Hapus Mahasiswa</span>
                    <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('pageScripts') ?>
<script>
let deleteStudentModal;
let currentStudentData = {};

document.addEventListener('DOMContentLoaded', function() {
    // Initialize delete modal
    deleteStudentModal = new bootstrap.Modal(document.getElementById('deleteStudentModal'));
    
    // Handle confirm delete
    document.getElementById('confirmDeleteStudent').addEventListener('click', handleDeleteConfirm);
});

function deleteStudent(name, nim, id) {
    currentStudentData = { id, name, nim };
    
    document.getElementById('deleteStudentMessage').innerHTML = `
        <strong>Mahasiswa yang akan dihapus:</strong><br>
        <div class="mt-2 p-2 bg-light rounded">
            <strong>Nama:</strong> ${name}<br>
            <strong>NIM:</strong> ${nim}
        </div>
    `;
    
    deleteStudentModal.show();
}

async function handleDeleteConfirm() {
    const btn = document.getElementById('confirmDeleteStudent');
    const deleteText = btn.querySelector('.delete-text');
    const spinner = btn.querySelector('.spinner-border');
    
    // Show loading
    btn.disabled = true;
    deleteText.textContent = 'Menghapus...';
    spinner.classList.remove('d-none');
    
    try {
        // Redirect to delete URL (using GET as per your current setup)
        window.location.href = `/admin/students/delete/${currentStudentData.id}`;
        
    } catch (error) {
        console.error('Error deleting student:', error);
        showToast('danger', 'Terjadi kesalahan saat menghapus mahasiswa');
        
        // Hide loading
        btn.disabled = false;
        deleteText.textContent = 'Hapus Mahasiswa';
        spinner.classList.add('d-none');
    }
}

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert:not(.alert-warning)');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});
</script>
<?= $this->endSection() ?>