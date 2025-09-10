<?php
namespace App\Models;
use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table = 'biodata';      // ganti ke tabel biodata
    protected $primaryKey = 'nim';     // pastikan kolom nim sudah primary key
    protected $allowedFields = ['nim', 'nama', 'umur']; // sesuaikan dengan kolom yang ada

    public function getMahasiswa()
    {
        return $this->findAll();
    }

    public function getMahasiswaByNim($nim)
    {
        return $this->where(['nim' => $nim])->first();
    }

}
