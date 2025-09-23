<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
Pilih Mata Kuliah
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-12">
        <h2>Pilih Mata Kuliah</h2>
        <p class="text-muted">Centang mata kuliah yang ingin Anda ambil semester ini.</p>
        
        <?php if(session()->getFlashdata('message')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= session()->getFlashdata('message') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div id="loadingCourses" class="text-center py-4">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p>Memuat mata kuliah...</p>
        </div>
        
        <div id="errorMessage" class="alert alert-danger d-none"></div>
        
        <div id="coursesContainer" class="d-none">
            <form id="enrollForm">
                <?= csrf_field() ?>
                <div class="card">
                    <div class="card-body">
                        <div id="coursesList">
                            <!-- Courses akan dimuat via AJAX -->
                        </div>
                        
                        <div class="mt-4 border-top pt-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Total SKS yang Dipilih: <span id="totalCredits">0</span></strong>
                                    <small class="text-muted d-block">Maksimal 24 SKS per semester</small>
                                </div>
                                <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                                    <span id="submitText">Submit Pilihan</span>
                                    <span id="submitSpinner" class="spinner-border spinner-border-sm d-none"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        
        <div id="noCoursesMessage" class="alert alert-info d-none">
            <h5>Tidak ada mata kuliah tersedia</h5>
            <p>Saat ini belum ada mata kuliah yang bisa diambil.</p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('pageScripts') ?>
<script>
let availableCourses = [];
let enrolledCourseIds = [];

document.addEventListener('DOMContentLoaded', function() {
    loadCourses();
    
    // Handle form submit
    document.getElementById('enrollForm').addEventListener('submit', handleEnrollSubmit);
});

async function loadCourses() {
    const loadingDiv = document.getElementById('loadingCourses');
    const errorDiv = document.getElementById('errorMessage');
    const containerDiv = document.getElementById('coursesContainer');
    const noCoursesDiv = document.getElementById('noCoursesMessage');
    
    // Show loading
    loadingDiv.classList.remove('d-none');
    errorDiv.classList.add('d-none');
    containerDiv.classList.add('d-none');
    noCoursesDiv.classList.add('d-none');
    
    try {
        const response = await fetch('/mahasiswa/api/courses');
        const result = await response.json();
        
        loadingDiv.classList.add('d-none');
        
        if (result.status === 'success') {
            availableCourses = result.courses || [];
            enrolledCourseIds = result.enrolled_ids || [];
            
            if (availableCourses.length > 0) {
                renderCourses();
                containerDiv.classList.remove('d-none');
            } else {
                noCoursesDiv.classList.remove('d-none');
            }
        } else {
            throw new Error(result.message || 'Gagal memuat data');
        }
    } catch (error) {
        console.error('Error loading courses:', error);
        loadingDiv.classList.add('d-none');
        errorDiv.textContent = 'Gagal memuat mata kuliah: ' + error.message;
        errorDiv.classList.remove('d-none');
    }
}

function renderCourses() {
    const coursesList = document.getElementById('coursesList');
    
    coursesList.innerHTML = availableCourses.map(course => {
        const isEnrolled = enrolledCourseIds.includes(parseInt(course.course_id));
        const checkboxId = `course_${course.course_id}`;
        
        return `
            <div class="form-check mb-3 p-3 border rounded ${isEnrolled ? 'bg-light' : ''}">
                <input 
                    class="form-check-input course-checkbox" 
                    type="checkbox" 
                    value="${course.course_id}" 
                    id="${checkboxId}"
                    data-credits="${course.credits}"
                    ${isEnrolled ? 'checked disabled' : ''}
                    onchange="updateTotalCredits()"
                >
                <label class="form-check-label w-100" for="${checkboxId}">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">${course.course_name}</h6>
                            <small class="text-muted">${course.credits} SKS</small>
                        </div>
                        ${isEnrolled ? '<span class="badge bg-success">Sudah Diambil</span>' : ''}
                    </div>
                </label>
            </div>
        `;
    }).join('');
    
    updateTotalCredits();
}

function updateTotalCredits() {
    const checkboxes = document.querySelectorAll('.course-checkbox:checked:not(:disabled)');
    const totalCredits = Array.from(checkboxes).reduce((sum, checkbox) => {
        return sum + parseInt(checkbox.dataset.credits);
    }, 0);
    
    document.getElementById('totalCredits').textContent = totalCredits;
    
    // Enable/disable submit button
    const submitBtn = document.getElementById('submitBtn');
    const hasSelection = checkboxes.length > 0;
    const withinLimit = totalCredits <= 24;
    
    submitBtn.disabled = !hasSelection || !withinLimit;
    
    // Update button style based on credit limit
    if (totalCredits > 24) {
        submitBtn.className = 'btn btn-danger';
        document.getElementById('submitText').textContent = 'Melebihi Batas SKS (24)';
    } else if (hasSelection) {
        submitBtn.className = 'btn btn-primary';
        document.getElementById('submitText').textContent = 'Submit Pilihan';
    } else {
        submitBtn.className = 'btn btn-primary';
        document.getElementById('submitText').textContent = 'Submit Pilihan';
    }
}

async function handleEnrollSubmit(e) {
    e.preventDefault();
    
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');
    const submitSpinner = document.getElementById('submitSpinner');
    
    const selectedCourses = Array.from(document.querySelectorAll('.course-checkbox:checked:not(:disabled)')).map(cb => cb.value);
    
    if (selectedCourses.length === 0) {
        showAlert('warning', 'Pilih minimal satu mata kuliah!');
        return;
    }
    
    // Show loading
    submitBtn.disabled = true;
    submitText.textContent = 'Memproses...';
    submitSpinner.classList.remove('d-none');
    
    try {
        const promises = selectedCourses.map(courseId => {
            const formData = new FormData();
            formData.append('course_id', courseId);
            
            return fetch('/mahasiswa/api/enroll', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
        });
        
        const responses = await Promise.all(promises);
        const results = await Promise.all(responses.map(r => r.json()));
        
        const successCount = results.filter(r => r.status === 'success').length;
        const errorCount = results.length - successCount;
        
        if (successCount > 0) {
            showAlert('success', `Berhasil mengambil ${successCount} mata kuliah!`);
            await loadCourses(); // Reload courses
        }
        
        if (errorCount > 0) {
            showAlert('warning', `${errorCount} mata kuliah gagal diambil.`);
        }
        
    } catch (error) {
        console.error('Error enrolling courses:', error);
        showAlert('danger', 'Error: ' + error.message);
    } finally {
        // Hide loading
        submitBtn.disabled = false;
        submitText.textContent = 'Submit Pilihan';
        submitSpinner.classList.add('d-none');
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