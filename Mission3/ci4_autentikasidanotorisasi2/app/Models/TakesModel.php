<?php
namespace App\Models;

use CodeIgniter\Model;

class TakesModel extends Model {
    protected $table          = 'takes';
    protected $primaryKey     = 'id';
    protected $allowedFields  = ['std_takes', 'crs_taken', 'enroll_date', 'semester'];
    
    // Metode untuk menambahkan data enroll course
    public function enrollCourse($studentId, $courseId, $semester) {
        return $this->insert([
            'std_takes'   => $studentId,
            'crs_taken'   => $courseId,
            'enroll_date' => date('Y-m-d'),
            'semester'    => $semester
        ]);
    }

    // Metode untuk mendapatkan courses yang diambil oleh student
    public function getStudentCourses($studentId) {
        return $this->join('courses', 'takes.crs_taken = courses.course_id')
                    ->where('takes.std_takes', $studentId)
                    ->findAll();
    }
}