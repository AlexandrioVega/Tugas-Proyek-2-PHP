<?php
namespace App\Controllers;
use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    protected $mahasiswaModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
    }

    private function checkLogin()
    {
        if (!session()->get('logged_in')) {
            redirect()->to('/login')->send();
            exit;
        }
    }

    public function index()
    {
        $this->checkLogin();

        $data = [
            'title' => 'Daftar Mahasiswa',
            'content' => view('mahasiswa/index', [
                'mahasiswa' => $this->mahasiswaModel->getMahasiswa()
            ])
        ];

        return view('template', $data);
    }

    public function detail($nim)
    {
        $this->checkLogin();

        $data = [
            'title' => 'Detail Mahasiswa',
            'content' => view('mahasiswa/detail', [
                'mhs' => $this->mahasiswaModel->getMahasiswaByNim($nim)
            ])
        ];

        return view('template', $data);
    }

    public function create()
    {
        $this->checkLogin();

        $data = [
            'title' => 'Tambah Mahasiswa',
            'content' => view('mahasiswa/form', [
                'action' => site_url('mahasiswa/store'),
                'validation' => \Config\Services::validation()
            ])
        ];

        return view('template', $data);
    }

    public function store()
    {
        $this->checkLogin();

        $validation = $this->validate([
            'nim' => 'required',
            'nama' => 'required',
            'umur' => 'required|numeric'
        ]);

        if(!$validation){
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $this->mahasiswaModel->insert([
            'nim' => $this->request->getPost('nim'),
            'nama' => $this->request->getPost('nama'),
            'umur' => $this->request->getPost('umur')
        ]);

        session()->setFlashdata('success', 'Data mahasiswa berhasil ditambahkan');
        return redirect()->to('/mahasiswa');
    }

    public function edit($nim)
    {
        $this->checkLogin();

        $mhs = $this->mahasiswaModel->getMahasiswaByNim($nim);

        $data = [
            'title' => 'Edit Mahasiswa',
            'content' => view('mahasiswa/form', [
                'action' => site_url('mahasiswa/update/'.$nim),
                'mhs' => $mhs,
                'validation' => \Config\Services::validation()
            ])
        ];

        return view('template', $data);
    }

    public function update($nim)
    {
        $this->checkLogin();

        $validation = $this->validate([
            'nama' => 'required',
            'umur' => 'required|numeric'
        ]);

        if(!$validation){
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $this->mahasiswaModel->update($nim, [
            'nama' => $this->request->getPost('nama'),
            'umur' => $this->request->getPost('umur')
        ]);

        session()->setFlashdata('success', 'Data mahasiswa berhasil diperbarui');
        return redirect()->to('/mahasiswa');
    }

    public function delete($nim)
    {
        $this->checkLogin();

        $this->mahasiswaModel->delete($nim);
        session()->setFlashdata('success', 'Data mahasiswa berhasil dihapus');
        return redirect()->to('/mahasiswa');
    }
}
