<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\StudentModel;
use App\Models\UserModel;

class StudentsController extends BaseController
{
    protected $userModel;
    protected $studentModel;

    public function __construct(){
        $this->userModel = new UserModel();
        $this->studentModel = new StudentModel();
    }
   
    public function index()
    {
        $data['students'] = $this->studentModel->getStudents();
        return view('admin/students/index', $data);
    }

    public function new()
    {
        return view('admin/students/new');
    }

    public function create()
    {
        if (!$this->validate([
            'full_name' => 'required',
            'nim'       => 'required|is_unique[students.nim]',
            'entry_year'=> 'required|numeric|min_length[4]|max_length[4]',
            'username'  => 'required|is_unique[users.username]',
            'password'  => 'required|min_length[6]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $userData = [
            'username'  => $this->request->getPost('username'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'full_name' => $this->request->getPost('full_name'),
            'role'      => 'mahasiswa'
        ];
        $this->userModel->insert($userData);

        $newUserId = $this->userModel->getInsertID();

        $studentData = [
            'student_id' => $newUserId,
            'nim'        => $this->request->getPost('nim'),
            'entry_year' => $this->request->getPost('entry_year')
        ];
        $this->studentModel->insert($studentData);

        $db->transComplete();
        
        if ($db->transStatus() === FALSE) {
            session()->setFlashdata('error', 'Gagal menambahkan mahasiswa.');
            return redirect()->to('/admin/students/new');
        }

        session()->setFlashdata('message', 'Mahasiswa berhasil ditambahkan.');
        return redirect()->to('/admin/students');
    }

    public function show($id = null)
    {
        $data['student'] = $this->studentModel->getStudentDetail($id);
        if (empty($data['student'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Mahasiswa dengan ID ' . $id . ' tidak ditemukan.');
        }
        return view('admin/students/show', $data);
    }

    public function edit($id = null)
    {
        $data['student'] = $this->studentModel->getStudentDetail($id);
        
        if (empty($data['student'])) {
            session()->setFlashdata('error', 'Mahasiswa dengan ID ' . $id . ' tidak ditemukan.');
            return redirect()->to('/admin/students');
        }
        
        return view('admin/students/edit', $data);
    }

    public function update($id = null)
    {
        $old_student_data = $this->studentModel->getStudentDetail($id);

        $nim_rules = 'required';
        if ($this->request->getPost('nim') != $old_student_data['nim']) {
            $nim_rules .= '|is_unique[students.nim]';
        }
        
        $username_rules = 'required';
        if ($this->request->getPost('username') != $old_student_data['username']) {
            $username_rules .= '|is_unique[users.username]';
        }

        if (!$this->validate([
            'full_name' => 'required',
            'nim'       => $nim_rules,
            'entry_year'=> 'required|numeric|min_length[4]|max_length[4]',
            'username'  => $username_rules,
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $userData = [
            'full_name' => $this->request->getPost('full_name'),
            'username'  => $this->request->getPost('username'),
        ];
        
        if (!empty($this->request->getPost('password'))) {
            $userData['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }
        
        $this->userModel->update($id, $userData);

        $studentData = [
            'nim'        => $this->request->getPost('nim'),
            'entry_year' => $this->request->getPost('entry_year')
        ];
        $this->studentModel->update($id, $studentData);

        $db->transComplete();

        if ($db->transStatus() === FALSE) {
            session()->setFlashdata('error', 'Gagal memperbarui mahasiswa.');
            return redirect()->to('/admin/students/edit/' . $id);
        }

        session()->setFlashdata('message', 'Mahasiswa berhasil diperbarui.');
        return redirect()->to('/admin/students');
    }

    public function delete($id = null)
    {
        $this->userModel->delete($id);
        session()->setFlashdata('message', 'Mahasiswa berhasil dihapus.');
        return redirect()->to('/admin/students');
    }
}