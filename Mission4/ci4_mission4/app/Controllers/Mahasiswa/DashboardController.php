<?php namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $student_id = session()->get('user_id');

        $builder = $db->table('takes');
        $builder->select('courses.course_name, courses.credits, takes.enroll_date');
        $builder->join('courses', 'courses.course_id = takes.course_id');
        $builder->where('takes.student_id', $student_id);
        $query = $builder->get();

        $data['enrolled_courses'] = $query->getResultArray();

        return view('mahasiswa/dashboard_view', $data);
    }
}