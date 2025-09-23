<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
Mata Kuliah
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Tambah Mata Kuliah Baru</h5>
            </div>
            <div class="card-body">
                <form id="courseForm">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="course_name" class="form-label">Nama Mata Kuliah</label>
                        <input type="text" class="form-control" id="course_name" name="course_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="credits" class="form-label">SKS</label>
                        <input type="number" class="form-control" id="credits" name="credits" min="1" max="6" required>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <span id="submitText">Simpan</span>
                        <span id="loadingSpinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                    </button>
                    <button type="button" class="btn btn-secondary d-none" id="cancelEdit">Batal</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Daftar Mata Kuliah</h5>
            </div>
            <div class="card-body">
                <div id="loadingTable" class="text-center py-4">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p>Memuat data...</p>
                </div>
                
                <div id="errorMessage" class="alert alert-danger d-none"></div>
                
                <div id="tableContainer" class="d-none">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nama Mata Kuliah</th>
                                <th>SKS</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="coursesTableBody">
                            <!-- Data akan dimuat via JavaScript -->
                        </tbody>
                    </table>
                </div>
                
                <div id="noDataMessage" class="text-center py-4 d-none">
                    <p class="text-muted">Belum ada mata kuliah yang tersedia.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Delete -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus mata kuliah <strong id="courseToDelete"></strong>?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Hapus</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('pageScripts') ?>
<script>
let editingCourseId = null;
let deleteModal;

document.addEventListener('DOMContentLoaded', function() {
    deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    loadCourses();
    
    // Handle form submit
    document.getElementById('courseForm').addEventListener('submit', handleFormSubmit);
    
    // Handle cancel edit
    document.getElementById('cancelEdit').addEventListener('click', cancelEdit);
    
    // Handle confirm delete
    document.getElementById('confirmDelete').addEventListener('click', confirmDelete);
});

async function loadCourses() {
    const loadingTable = document.getElementById('loadingTable');
    const errorMessage = document.getElementById('errorMessage');
    const tableContainer = document.getElementById('tableContainer');
    const noDataMessage = document.getElementById('noDataMessage');
    const tbody = document.getElementById('coursesTableBody');
    
    // Show loading
    loadingTable.classList.remove('d-none');
    errorMessage.classList.add('d-none');
    tableContainer.classList.add('d-none');
    noDataMessage.classList.add('d-none');
    
    try {
        const response = await fetch('/admin/api/courses');
        const result = await response.json();
        
        loadingTable.classList.add('d-none');
        
        if (result.status === 'success' && Array.isArray(result.data)) {
            const courses = result.data;
            
            if (courses.length > 0) {
                tbody.innerHTML = courses.map(course => `
                    <tr>
                        <td>${course.course_id}</td>
                        <td>${course.course_name}</td>
                        <td>${course.credits}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editCourse(${course.course_id}, '${course.course_name}', ${course.credits})">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteCourse(${course.course_id}, '${course.course_name}')">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </td>
                    </tr>
                `).join('');
                tableContainer.classList.remove('d-none');
            } else {
                noDataMessage.classList.remove('d-none');
            }
        } else {
            throw new Error(result.message || 'Format data tidak valid');
        }
    } catch (error) {
        console.error('Error loading courses:', error);
        loadingTable.classList.add('d-none');
        errorMessage.textContent = 'Gagal memuat data: ' + error.message;
        errorMessage.classList.remove('d-none');
    }
}

async function handleFormSubmit(e) {
    e.preventDefault();
    
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const submitText = document.getElementById('submitText');
    const loadingSpinner = document.getElementById('loadingSpinner');
    const formData = new FormData(e.target);
    
    // Show loading
    submitBtn.disabled = true;
    submitText.textContent = editingCourseId ? 'Memperbarui...' : 'Menyimpan...';
    loadingSpinner.classList.remove('d-none');
    
    try {
        const url = editingCourseId ? `/admin/api/courses/${editingCourseId}` : '/admin/api/courses';
        
        const response = await fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest' // Mark as AJAX request
            }
        });
        
        // Check if response is JSON
        const contentType = response.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            const textResponse = await response.text();
            console.error('Non-JSON response:', textResponse);
            throw new Error('Server mengembalikan response yang tidak valid. Check console untuk detail.');
        }
        
        const result = await response.json();
        
        if (result.status === 'success') {
            // Reset form
            e.target.reset();
            cancelEdit();
            
            // Show success message
            showAlert('success', editingCourseId ? 'Mata kuliah berhasil diperbarui!' : 'Mata kuliah berhasil ditambahkan!');
            
            // Reload table
            await loadCourses();
        } else {
            throw new Error(result.message || 'Gagal menyimpan data');
        }
    } catch (error) {
        console.error('Error saving course:', error);
        showAlert('danger', 'Error: ' + error.message);
    } finally {
        // Hide loading
        submitBtn.disabled = false;
        submitText.textContent = 'Simpan';
        loadingSpinner.classList.add('d-none');
    }
}

function editCourse(id, name, credits) {
    editingCourseId = id;
    
    document.getElementById('course_name').value = name;
    document.getElementById('credits').value = credits;
    document.getElementById('submitText').textContent = 'Update';
    document.getElementById('cancelEdit').classList.remove('d-none');
    
    // Scroll to form
    document.getElementById('courseForm').scrollIntoView({ behavior: 'smooth' });
}

function cancelEdit() {
    editingCourseId = null;
    
    document.getElementById('courseForm').reset();
    document.getElementById('submitText').textContent = 'Simpan';
    document.getElementById('cancelEdit').classList.add('d-none');
}

function deleteCourse(id, name) {
    document.getElementById('courseToDelete').textContent = name;
    document.getElementById('confirmDelete').dataset.courseId = id;
    deleteModal.show();
}

async function confirmDelete() {
    const courseId = document.getElementById('confirmDelete').dataset.courseId;
    const confirmBtn = document.getElementById('confirmDelete');
    
    confirmBtn.disabled = true;
    confirmBtn.textContent = 'Menghapus...';
    
    try {
        const response = await fetch(`/admin/api/courses/${courseId}`, {
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
            }
        });
        
        // Check if response is JSON
        const contentType = response.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            const textResponse = await response.text();
            console.error('Non-JSON response:', textResponse);
            throw new Error('Server mengembalikan response yang tidak valid. Check console untuk detail.');
        }
        
        const result = await response.json();
        
        if (result.status === 'success') {
            deleteModal.hide();
            showAlert('success', 'Mata kuliah berhasil dihapus!');
            await loadCourses();
        } else {
            throw new Error(result.message || 'Gagal menghapus data');
        }
    } catch (error) {
        console.error('Error deleting course:', error);
        showAlert('danger', 'Error: ' + error.message);
    } finally {
        confirmBtn.disabled = false;
        confirmBtn.textContent = 'Hapus';
    }
}

function showAlert(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Insert at top of content
    const content = document.querySelector('.container');
    content.insertBefore(alertDiv, content.firstChild);
    
    // Auto dismiss after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}
</script>
<?= $this->endSection() ?>