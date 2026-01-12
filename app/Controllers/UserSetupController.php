<?php 
namespace App\Controllers;

use App\Models\UserModel;

class UserSetupController extends BaseController {

    // Method ini buat insert user baru
    public function addUser($username = null, $password = null, $role = 'user') {
        if(!$username || !$password) {
            echo "Gunakan URL: /usersetup/addUser/{username}/{password}/{role}";
            return;
        }

        $model = new UserModel();

        // Cek apakah username sudah ada
        $existing = $model->where('username', $username)->first();
        if($existing) {
            echo "Username sudah ada!";
            return;
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Simpan ke database
        $model->save([
            'username' => $username,
            'password' => $hashedPassword,
            'role' => $role
        ]);

        echo "User berhasil ditambahkan: $username dengan role $role";
    }
}
