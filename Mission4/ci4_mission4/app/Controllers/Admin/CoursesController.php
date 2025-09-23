<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CourseModel;

class CoursesController extends BaseController
{
    public function index()
    {
        return view('admin/courses/index');
    }

    // API method untuk mengambil semua data courses dalam format JSON
    public function getAllCourses()
    {
        $model = new CourseModel();
        $courses = $model->findAll();
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $courses
        ]);
    }

    // API method untuk mengambil satu course berdasarkan ID
    public function getCourse($id)
    {
        $model = new CourseModel();
        $course = $model->find($id);
        
        if ($course) {
            return $this->response->setJSON([
                'status' => 'success',
                'data' => $course
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Course not found'
            ], 404);
        }
    }

    public function new()
    {
        return view('admin/courses/new');
    }

    public function create()
    {
        $model = new CourseModel();
        
        // Deteksi AJAX lebih robust
        if ($this->request->isAJAX() || $this->request->getHeaderLine('X-Requested-With') === 'XMLHttpRequest') {
            // Validasi dengan rules yang benar
            $validation = \Config\Services::validation();
            $validation->setRules([
                'course_name' => 'required|min_length[3]|max_length[100]',
                'credits' => 'required|numeric|greater_than[0]|less_than_equal_to[6]'
            ]);
            
            if (!$validation->run($this->request->getPost())) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Data tidak valid',
                    'errors' => $validation->getErrors()
                ], 400);
            }
            
            $data = [
                'course_name' => $this->request->getPost('course_name'),
                'credits'     => $this->request->getPost('credits'),
            ];
            
            if ($model->save($data)) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Course created successfully',
                    'data' => $model->find($model->getInsertID())
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to create course',
                    'errors' => $model->errors()
                ], 400);
            }
        }
        
        // Form biasa
        $data = [
            'course_name' => $this->request->getPost('course_name'),
            'credits'     => $this->request->getPost('credits'),
        ];
        $model->save($data);
        return redirect()->to('/admin/courses');
    }

    public function edit($id = null)
    {
        $model = new CourseModel();
        $data['course'] = $model->find($id);
        return view('admin/courses/edit', $data);
    }

    public function update($id = null)
    {
        $model = new CourseModel();
        
        // Deteksi AJAX lebih robust  
        if ($this->request->isAJAX() || $this->request->getHeaderLine('X-Requested-With') === 'XMLHttpRequest') {
            // Validasi dengan rules yang benar
            $validation = \Config\Services::validation();
            $validation->setRules([
                'course_name' => 'required|min_length[3]|max_length[100]',
                'credits' => 'required|numeric|greater_than[0]|less_than_equal_to[6]'
            ]);
            
            if (!$validation->run($this->request->getPost())) {
                return $this->response->setJSON([
                    'status' => 'error', 
                    'message' => 'Data tidak valid',
                    'errors' => $validation->getErrors()
                ], 400);
            }
            
            $data = [
                'course_name' => $this->request->getPost('course_name'),
                'credits'     => $this->request->getPost('credits'),
            ];
            
            if ($model->update($id, $data)) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Course updated successfully',
                    'data' => $model->find($id)
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to update course',
                    'errors' => $model->errors()
                ], 400);
            }
        }
        
        // Form biasa
        $data = [
            'course_name' => $this->request->getPost('course_name'),
            'credits'     => $this->request->getPost('credits'),
        ];
        $model->update($id, $data);
        return redirect()->to('/admin/courses');
    }

    public function delete($id = null)
    {
        $model = new CourseModel();
        
        // Jika request dari API (AJAX) - enhanced detection
        if ($this->request->isAJAX() || 
            $this->request->getMethod() === 'delete' || 
            $this->request->getHeaderLine('X-Requested-With') === 'XMLHttpRequest') {
            
            if ($model->delete($id)) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Course deleted successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to delete course'
                ], 400);
            }
        }
        
        // Jika request dari link biasa
        $model->delete($id);
        session()->setFlashdata('message', 'Mata kuliah berhasil dihapus.');
        return redirect()->to('/admin/courses');
    }
}