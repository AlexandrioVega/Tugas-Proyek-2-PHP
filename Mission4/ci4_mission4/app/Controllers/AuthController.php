<?php namespace App\Controllers;

use App\Models\UserModel;
use App\Models\StudentModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('login');
    }

    public function auth()
    {
        $session = session();
        $model = new UserModel();
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        $data = $model->where('username', $username)->first();

        if($data){
            $pass = $data['password'];
            $verify_pass = password_verify($password, $pass);
            if($verify_pass){
                $ses_data = [
                    'user_id'       => $data['user_id'],
                    'full_name'     => $data['full_name'],
                    'username'      => $data['username'],
                    'role'          => $data['role'],
                    'isLoggedIn'    => TRUE
                ];
                $session->set($ses_data);
                
                if($data['role'] == 'admin'){
                    return redirect()->to('/admin/dashboard');
                } else {
                    return redirect()->to('/mahasiswa/dashboard');
                }
            } else {
                $session->setFlashdata('error', 'Password Salah');
                return redirect()->to('/login');
            }
        } else {
            $session->setFlashdata('error', 'Username Tidak Ditemukan');
            return redirect()->to('/login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function register()
    {
        return view('register');
    }

    public function saveRegister()
    {
        // Menggunakan transaction agar data konsisten
        $db = \Config\Database::connect();
        $db->transStart();

        $userModel = new UserModel();
        $studentModel = new StudentModel();

        // 1. Simpan data ke tabel 'users'
        $userData = [
            'username'  => $this->request->getVar('username'),
            'password'  => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
            'full_name' => $this->request->getVar('full_name'),
            'role'      => 'mahasiswa' // Role otomatis mahasiswa
        ];
        $userModel->insert($userData);

        // 2. Ambil user_id yang baru saja dibuat
        $newUserId = $userModel->getInsertID();

        // 3. Simpan data ke tabel 'students' menggunakan user_id tersebut
        $studentData = [
            'student_id' => $newUserId,
            'nim'        => $this->request->getVar('nim'),
            'entry_year' => $this->request->getVar('entry_year')
        ];
        $studentModel->insert($studentData);

        $db->transComplete();
        
        if ($db->transStatus() === FALSE) {
            session()->setFlashdata('error', 'Gagal melakukan registrasi.');
            return redirect()->to('/register');
        }

        session()->setFlashdata('success', 'Registrasi berhasil! Silakan login.');
        return redirect()->to('/login');
    }
}