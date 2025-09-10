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
}
