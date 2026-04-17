<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseController
{
    // Private helper to check login status manually
    private function checkAuth()
    {
        if (!session()->get('isLoggedIn')) {
            return false;
        }
        return true;
    }

    public function index()
    {
        if (!$this->checkAuth()) return redirect()->to('/login');

        $userModel = new UserModel();
        // Get all users, sorted by latest created
        $data['users'] = $userModel->orderBy('id', 'DESC')->findAll();
        
        return view('admin/users/index', $data);
    }

    public function create()
    {
        if (!$this->checkAuth()) return redirect()->to('/login');

        return view('admin/users/create');
    }

    public function store()
    {
        if (!$this->checkAuth()) return redirect()->to('/login');

        $userModel = new UserModel();

        // 1. Manually validate that password is provided for NEW users
        // (Since the Model now allows 'permit_empty' for editing)
        $password = $this->request->getPost('password');
        if (empty($password)) {
            return redirect()->back()->withInput()->with('error', 'Password is required for new accounts.');
        }

        $data = [
            'name'       => $this->request->getPost('name'),
            'email'      => $this->request->getPost('email'),
            'password'   => $password, // Model will hash this automatically
            'created_at' => date('Y-m-d H:i:s'),
        ];

        // 2. Attempt to Insert
        try {
            if ($userModel->insert($data)) {
                return redirect()->to('/admin/users')->with('success', 'User added successfully!');
            } else {
                // If Model validation fails (e.g., duplicate email)
                $errorMsg = implode('<br>', $userModel->errors());
                return redirect()->back()->withInput()->with('error', $errorMsg);
            }
        } catch (\Exception $e) {
            // Catches database crashes (like missing columns)
            return redirect()->back()->withInput()->with('error', 'Database Error: ' . $e->getMessage());
        }
    }

    public function edit($id = null)
    {
        if (!$this->checkAuth()) return redirect()->to('/login');

        $userModel = new UserModel();
        $data['user'] = $userModel->find($id);

        if (!$data['user']) {
            return redirect()->to('/admin/users')->with('error', 'User not found!');
        }

        return view('admin/users/edit', $data);
    }

    public function update($id = null)
    {
        if (!$this->checkAuth()) return redirect()->to('/login');

        $userModel = new UserModel();
        
        $data = [
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
        ];

        // Only include password if the user actually typed a new one
        $newPass = $this->request->getPost('password');
        if (!empty($newPass)) {
            $data['password'] = $newPass;
        }

        // 3. Attempt to Update
        try {
            if ($userModel->update($id, $data)) {
                return redirect()->to('/admin/users')->with('success', 'User updated successfully!');
            } else {
                // Catches validation errors like email being taken by someone else
                $errorMsg = implode('<br>', $userModel->errors());
                return redirect()->back()->with('error', 'Update Failed: ' . $errorMsg);
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'System Error: ' . $e->getMessage());
        }
    }

    public function delete($id = null)
    {
        if (!$this->checkAuth()) return redirect()->to('/login');

        $userModel = new UserModel();
        
        if ($userModel->find($id)) {
            $userModel->delete($id);
            return redirect()->to('/admin/users')->with('success', 'User deleted.');
        }

        return redirect()->to('/admin/users')->with('error', 'User not found.');
    }
}