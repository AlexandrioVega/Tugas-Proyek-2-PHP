<?php
namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table = 'admin';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'password'];

    public function getAdmin($nama, $password)
    {
        $admin = $this->where('nama', $nama)->first();

        if ($admin && password_verify($password, $admin['password'])) {
            return $admin;
        }

        return null;
    }
}
