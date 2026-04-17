<?php namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController {
    
    public function register() {
        return view('auth/register');
    }

    public function store() {
        $userModel = new UserModel();
        $data = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ];
        $userModel->save($data);
        return redirect()->to('/login')->with('success', 'Account created successfully!');
    }

    public function login() {
        return view('auth/login');
    }

    public function loginAuth() {
        $session = session();
        $userModel = new UserModel();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        
        $user = $userModel->where('email', $email)->first();

        if($user && password_verify($password, $user['password'])){
            $ses_data = [
                'user_id' => $user['id'],
                'user_name' => $user['name'],
                'isLoggedIn' => TRUE
            ];
            $session->set($ses_data);
            return redirect()->to('/admin/dashboard');
        } else {
            return redirect()->to('/login')->with('error', 'Invalid Credentials');
        }
    }

    public function logout() {
        session()->destroy();
        return redirect()->to('/login');
    }
}