<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\AdminModel;

class UpdateAdminPasswords extends Seeder
{
    public function run()
    {
        $adminModel = new AdminModel();

        // Get all admins
        $admins = $adminModel->findAll();

        foreach ($admins as $admin) {
            // If password is still MD5 (32 characters, hexadecimal), update it
            if (strlen($admin['password']) === 32 && ctype_xdigit($admin['password'])) {
                $hashedPassword = password_hash($admin['password'], PASSWORD_DEFAULT);

                $adminModel->update($admin['id'], [
                    'password' => $hashedPassword
                ]);

                echo "Updated password for admin: {$admin['nama']}\n";
            }
        }

        echo "Admin password update completed.\n";
    }
}
