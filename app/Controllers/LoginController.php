<?php 
namespace App\Controllers;
use App\Models\UserModel;

class LoginController extends BaseController {

    public function index() {
        return view('login');
    }

    public function auth() {
        $session = session();
        $model = new UserModel();
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        $user = $model->where('username', $username)->first();

        if($user) {
            if(password_verify($password, $user['password'])){
                $session_data = [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'role' => $user['role'],
                    'isLoggedIn' => true
                ];
                $session->set($session_data);
                return redirect()->to('/dashboard');
            } else {
                $session->setFlashdata('msg','Password salah');
                return redirect()->to('/login');
            }
        } else {
            $session->setFlashdata('msg','Username tidak ditemukan');
            return redirect()->to('/login');
        }
    }

    public function logout() {
        session()->destroy();
        return redirect()->to('/login');
    }
}
