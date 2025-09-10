<?php
namespace App\Controllers;
use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    public function index()
    {
        $model = new MahasiswaModel();

        $data = [
            'title'   => 'Daftar Mahasiswa',
            'content' => view('mahasiswa/index', [
                'mahasiswa' => $model->getMahasiswa()
            ])
        ];

        return view('template', $data); // <-- selalu lewat template
    }

    public function detail($nim)
    {   
        $model = new MahasiswaModel();

        $data = [
            'title'   => 'Detail Mahasiswa',
            'content' => view('mahasiswa/detail', [
                'mhs' => $model->getMahasiswaByNim($nim)
            ])
        ];

        return view('template', $data); // <-- tetap lewat template
    }
}
