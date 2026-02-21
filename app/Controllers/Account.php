<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Shield\Models\UserModel;

class Account extends BaseController
{
    public function profile()
    {
        $user = auth()->user();
        $employeeData = null;

        if ($user->employee_id) {
            $employeeModel = new \App\Models\EmployeeModel();
            $employeeData = $employeeModel->getEmployeeWithPosition($user->employee_id);
        }

        $data = [
            'title'    => 'My Profile',
            'user'     => $user,
            'employee' => $employeeData
        ];

        return view('account/profile', $data);
    }

    public function updatePassword()
    {
        $rules = [
            'password'         => 'required|strong_password',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $this->validator->getErrors()
            ])->setStatusCode(400);
        }

        $user = auth()->user();
        $user->fill([
            'password' => $this->request->getPost('password'),
        ]);

        $userModel = new UserModel();
        if ($userModel->save($user)) {
            $this->recordLog('CHANGE_PASSWORD', 'users', $user->id, "User changed their password");
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Password updated successfully!'
            ]);
        }

        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Failed to update password.'
        ])->setStatusCode(500);
    }
}
