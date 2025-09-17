<?php
namespace App\Controllers;
use App\Models\StudentModel;
use App\Models\UserModel;

class Mahasiswa extends BaseController
{
    protected $studentModel;
    protected $userModel;

    public function __construct()
    {
        $this->studentModel = new StudentModel();
        $this->userModel = new UserModel();
    }

    private function checkLoginAndRole()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/home'); // Alihkan ke halaman lain jika bukan admin
        }
    }

    public function index()
    {
        if ($redirect = $this->checkLoginAndRole()) return $redirect;

        $data = [
            'title' => 'Daftar Mahasiswa',
            'content' => view('mahasiswa/index', [
                'mahasiswa' => $this->studentModel->getMahasiswa()
            ])
        ];
        return view('template', $data);
    }

    public function detail($nim)
    {
        if ($redirect = $this->checkLoginAndRole()) return $redirect;

        $data = [
            'title' => 'Detail Mahasiswa',
            'content' => view('mahasiswa/detail', [
                'mhs' => $this->studentModel->getMahasiswaByNim($nim)
            ])
        ];
        return view('template', $data);
    }

    public function create()
    {
        if ($redirect = $this->checkLoginAndRole()) return $redirect;

        $data = [
            'title' => 'Tambah Mahasiswa',
            'content' => view('mahasiswa/form', [
                'action' => site_url('mahasiswa/store'),
                'validation' => \Config\Services::validation()
            ])
        ];
        return view('template', $data);
    }

   // app/Controllers/Mahasiswa.php
    // app/Controllers/Mahasiswa.php
    public function store()
    {
        if ($redirect = $this->checkLoginAndRole()) return $redirect;

        // Perbarui validasi, hapus validasi 'nama'
        $validation = $this->validate([
            'nim'        => 'required|is_unique[students.nim]',
            'full_name'  => 'required', // Tetap validasi full_name
            'umur'       => 'required|numeric',
            'entry_year' => 'required|numeric',
            'password'   => 'required|min_length[5]'
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $password = $this->request->getPost('password');
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $userId = $this->userModel->insert([
            'username'  => $this->request->getPost('nim'),
            'password'  => $hashed_password,
            'role'      => 'student',
            'full_name' => $this->request->getPost('full_name')
        ]);
        
        $this->studentModel->insert([
            'student_id' => $userId,
            'nim'        => $this->request->getPost('nim'),
            'umur'       => $this->request->getPost('umur'),
            'entry_year' => $this->request->getPost('entry_year')
        ]);

        session()->setFlashdata('success', 'Data mahasiswa berhasil ditambahkan');
        return redirect()->to('/mahasiswa');
    }

    public function edit($nim)
    {
        if ($redirect = $this->checkLoginAndRole()) return $redirect;

        $mhs = $this->studentModel->getMahasiswaByNim($nim);

        $data = [
            'title' => 'Edit Mahasiswa',
            'content' => view('mahasiswa/form', [
                'action' => site_url('mahasiswa/update/'.$mhs['nim']),
                'mhs' => $mhs,
                'validation' => \Config\Services::validation()
            ])
        ];
        return view('template', $data);
    }

    public function update($nim)
    {
        if ($redirect = $this->checkLoginAndRole()) return $redirect;

        $newFullNama = $this->request->getPost('full_name'); // Perubahan di sini
        $newUmur = $this->request->getPost('umur');

        $mhs = $this->studentModel->getMahasiswaByNim($nim);

        $hasChanges = false;
        
        if ($newFullNama !== $mhs['full_name']) {
            $this->userModel->set('full_name', $newFullNama)->where('user_id', $mhs['user_id'])->update();
            $hasChanges = true;
        }

        if ((int)$newUmur !== (int)$mhs['umur']) {
            $this->studentModel->set('umur', (int)$newUmur)->where('student_id', $mhs['student_id'])->update();
            $hasChanges = true;
        }

        if (!$hasChanges) {
            session()->setFlashdata('info', 'Tidak ada perubahan yang disimpan.');
            return redirect()->to('/mahasiswa');
        }

        session()->setFlashdata('success', 'Data mahasiswa berhasil diperbarui.');
        return redirect()->to('/mahasiswa');
    }
    
    public function delete($nim)
    {
        if ($redirect = $this->checkLoginAndRole()) return $redirect;
    
        $mhs = $this->studentModel->getMahasiswaByNim($nim);
        $userId = $mhs['user_id'];
    
        $this->userModel->delete($userId);
        
        session()->setFlashdata('success', 'Data mahasiswa berhasil dihapus.');
        return redirect()->to('/mahasiswa');
    }
}