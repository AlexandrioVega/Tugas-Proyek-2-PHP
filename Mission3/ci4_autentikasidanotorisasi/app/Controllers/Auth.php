<?php
namespace App\Controllers;

use App\Models\UserModel;
use App\Models\StudentModel;
use CodeIgniter\Controller;

class Auth extends Controller {
    public function register() {
        return view('register');
    }

   // app/Controllers/Auth.php

    // app/Controllers/Auth.php
// app/Controllers/Auth.php
    public function saveRegister() {
        $userModel = new UserModel();
        $studentModel = new StudentModel();

        $password    = $this->request->getPost('password');
        $full_name   = $this->request->getPost('full_name');
        $nim         = $this->request->getPost('nim');
        $umur        = $this->request->getPost('umur'); // Ambil umur dari form
        $entry_year  = $this->request->getPost('entry_year');

        // Validasi input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nim'        => 'required|is_unique[users.username]|is_unique[students.nim]',
            'password'   => 'required|min_length[5]',
            'full_name'  => 'required',
            'umur'       => 'required|numeric', // Validasi umur
            'entry_year' => 'required|numeric'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Hash password dengan algoritma modern
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // Simpan data pengguna ke tabel users, gunakan NIM sebagai username
        $userId = $userModel->insert([
            'username'  => $nim,
            'password'  => $hashed,
            'role'      => 'student',
            'full_name' => $full_name
        ]);

        // Simpan data mahasiswa ke tabel students
        if ($userId) {
            $studentModel->insert([
                'student_id' => $userId,
                'nim'        => $nim,
                'umur'       => $umur, // Simpan umur di tabel students
                'entry_year' => $entry_year
            ]);
        }
        
        return redirect()->to('/login')->with('success', 'Registrasi berhasil, silakan login.');
    }
}