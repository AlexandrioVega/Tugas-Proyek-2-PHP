<?php namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\CourseModel;
use App\Models\TakesModel;

class CoursesController extends BaseController
{
    public function index()
    {
        return view('mahasiswa/courses/index');
    }

    // API method untuk mengambil data courses untuk mahasiswa
    public function getCoursesData()
    {
        $courseModel = new CourseModel();
        $takesModel = new TakesModel();
        $student_id = session()->get('user_id');

        try {
            // Ambil semua mata kuliah
            $courses = $courseModel->findAll();

            // Ambil ID mata kuliah yang sudah diambil mahasiswa ini
            $enrolled_courses_ids = array_column(
                $takesModel->where('student_id', $student_id)->findAll(),
                'course_id'
            );

            return $this->response->setJSON([
                'status' => 'success',
                'courses' => $courses,
                'enrolled_ids' => array_map('intval', $enrolled_courses_ids)
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Gagal memuat data: ' . $e->getMessage()
            ], 500);
        }
    }

    // API method untuk enroll mata kuliah
    public function enroll()
    {
        if (!$this->request->isAJAX() && !$this->request->getHeaderLine('X-Requested-With') === 'XMLHttpRequest') {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid request method'
            ], 400);
        }

        $takesModel = new TakesModel();
        $student_id = session()->get('user_id');
        $course_id = $this->request->getPost('course_id');

        if (empty($course_id)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Course ID is required'
            ], 400);
        }

        // Check if already enrolled
        $existingEnrollment = $takesModel->where([
            'student_id' => $student_id,
            'course_id' => $course_id
        ])->first();

        if ($existingEnrollment) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Anda sudah mengambil mata kuliah ini'
            ], 400);
        }

        try {
            $data = [
                'student_id' => $student_id,
                'course_id'  => $course_id,
                'enroll_date'=> date('Y-m-d')
            ];

            if ($takesModel->save($data)) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Berhasil mengambil mata kuliah!'
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Gagal menyimpan data',
                    'errors' => $takesModel->errors()
                ], 400);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Database error: ' . $e->getMessage()
            ], 500);
        }
    }

    // Legacy method untuk backward compatibility
    public function enrollLegacy()
    {
        $takesModel = new TakesModel();
        $student_id = session()->get('user_id');
        $course_id = $this->request->getPost('course_id');

        $data = [
            'student_id' => $student_id,
            'course_id'  => $course_id,
            'enroll_date'=> date('Y-m-d')
        ];

        $takesModel->save($data);
        return redirect()->back()->with('message', 'Berhasil mengambil mata kuliah!');
    }
}