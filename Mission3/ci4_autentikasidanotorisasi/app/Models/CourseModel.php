<?php
namespace App\Models;

use CodeIgniter\Model;

class CourseModel extends Model {
    protected $table          = 'courses';
    protected $primaryKey     = 'course_id';
    protected $allowedFields  = ['course_name', 'credits', 'description'];
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';

    public function getCourses() {
        return $this->findAll();
    }
    
    public function getCourseById($id) {
        return $this->find($id);
    }
}