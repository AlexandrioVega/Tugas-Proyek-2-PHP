<?php
namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table          = 'students';
    protected $primaryKey     = 'student_id';
    protected $allowedFields  = ['student_id', 'nim', 'entry_year', 'umur']; // Tambahkan 'umur' di sini
    
    // Method untuk mendapatkan data mahasiswa dengan join ke tabel users
    public function getMahasiswa() {
        return $this->join('users', 'students.student_id = users.user_id')
                    ->findAll();
    }

    // Method untuk mendapatkan data mahasiswa berdasarkan NIM
    public function getMahasiswaByNim($nim) {
        return $this->join('users', 'students.student_id = users.user_id')
                    ->where('students.nim', $nim)
                    ->first();
    }
}