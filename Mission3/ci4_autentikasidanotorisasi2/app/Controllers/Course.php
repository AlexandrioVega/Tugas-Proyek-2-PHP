<?php
namespace App\Controllers;
use App\Models\CourseModel;
use App\Models\TakesModel;

class Course extends BaseController
{
    protected $courseModel;
    protected $takesModel;

    public function __construct()
    {
        $this->courseModel = new CourseModel();
        $this->takesModel = new TakesModel();
    }

    private function checkLogin()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
    }

    // app/Controllers/Course.php

    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        // Variabel ini harus selalu didefinisikan
        $studentCourses = [];
        
        // Ambil data courses yang sudah diambil student
        if (session()->get('role') === 'student') {
            $studentId = session()->get('user_id');
            $studentCourses = array_column($this->takesModel->getStudentCourses($studentId), 'crs_taken');
        }

        $data = [
            'title' => 'Courses',
            'content' => view('courses/index', [
                'courses' => $this->courseModel->getCourses(),
                'studentCourses' => $studentCourses
            ])
        ];

        return view('template', $data);
    }

    public function create()
    {
        $this->checkLogin();
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/courses');
        }

        $data = [
            'title' => 'Tambah Course',
            'content' => view('courses/form', [
                'action' => site_url('courses/store'),
                'validation' => \Config\Services::validation()
            ])
        ];

        return view('template', $data);
    }

    public function store()
    {
        // Ambil data dari formulir
        $data = [
            'course_name' => $this->request->getPost('course_name'),
            'description' => $this->request->getPost('description'), // Perbaikan di sini
            'credits'     => $this->request->getPost('credits')
        ];

        // Simpan data ke database
        $this->courseModel->insert($data);
        
        // Redirect kembali ke halaman daftar courses
        session()->setFlashdata('success', 'Course berhasil ditambahkan!');
        return redirect()->to('/courses');
    }

    // app/Controllers/Course.php
    // app/Controllers/Course.php
    public function edit($id)
    {
        // Cek peran admin
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/courses');
        }

        $data = [
            'title' => 'Edit Course',
            'content' => view('courses/form', [  // Gunakan form.php yang sudah ada
                'action' => site_url('courses/update/'.$id), // Set action URL yang benar
                'course' => $this->courseModel->find($id)
            ])
        ];
        return view('template', $data);
    }

    public function update($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/courses');
        }

        $this->courseModel->update($id, [
            'course_name' => $this->request->getPost('course_name'),
            'description' => $this->request->getPost('description'),
            'credits'     => $this->request->getPost('credits')
        ]);

        session()->setFlashdata('success', 'Course berhasil diperbarui');
        return redirect()->to('/courses');
    }

    public function delete($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/courses');
        }

        $this->courseModel->delete($id);
        session()->setFlashdata('success', 'Course berhasil dihapus');
        return redirect()->to('/courses');
    }

    // app/Controllers/Course.php

    public function enroll($courseId)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        if (session()->get('role') !== 'student') {
            return redirect()->to('/courses');
        }

        $studentId = session()->get('user_id');
        $semester = 'Ganjil'; // Contoh, bisa dibuat dinamis

        // Cek apakah mahasiswa sudah mengambil course ini
        $isEnrolled = $this->takesModel
                            ->where('std_takes', $studentId)
                            ->where('crs_taken', $courseId)
                            ->first();
        
        if ($isEnrolled) {
            session()->setFlashdata('error', 'Anda sudah mengambil mata kuliah ini.');
            return redirect()->to('/courses');
        }

        $this->takesModel->enrollCourse($studentId, $courseId, $semester);

        session()->setFlashdata('success', 'Berhasil mengambil mata kuliah!');
        return redirect()->to('/courses');
    }

      
    public function myCourses()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        if (session()->get('role') !== 'student') {
            return redirect()->to('/home');
        }

        $studentId = session()->get('user_id');
        $data = [
            'title' => 'Mata Kuliah Saya',
            'content' => view('courses/mycourses', [
                'my_courses' => $this->takesModel->getStudentCourses($studentId)
            ])
        ];

        return view('template', $data);
    }
 
}