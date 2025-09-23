<?php namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table = 'students';
    protected $primaryKey = 'student_id';
    protected $allowedFields = ['student_id', 'nim', 'entry_year'];

    public function getStudents()
    {
        return $this->db->table('students')
            ->select('students.*, users.username, users.full_name, users.user_id') 
            ->join('users', 'users.user_id = students.student_id')
            ->get()->getResultArray();
    }

    public function getStudentDetail($id)
    {
        return $this->db->table('students')
            ->select('students.*, users.username, users.full_name, users.role')
            ->join('users', 'users.user_id = students.student_id')
            ->where('students.student_id', $id)
            ->get()->getRowArray();
    }
}