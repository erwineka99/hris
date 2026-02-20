<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index(): string
    {
        return view('auth/login');
    }

    public function login()
    {
        $userModel = new UserModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $userModel->verifyLogin($username, $password);

        if ($user) {
            // Set Session
            session()->set([
                'user_id'     => $user['id'],
                'username'    => $user['username'],
                'role'        => $user['role'],
                'employee_id' => $user['employee_id'],
                'is_logged_in' => true,
            ]);

            return $this->response->setJSON(['status' => 'success', 'message' => 'Login Successful']);
        }

        return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid credentials'])->setStatusCode(401);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }
}
