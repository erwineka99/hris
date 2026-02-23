<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use App\Models\EmployeePositionModel;
use App\Models\UserModel;
use CodeIgniter\Shield\Entities\User;

class Employee extends BaseController
{
    public function index()
    {
        $employeeModel = new EmployeeModel();

        $data = [
            'title'     => 'Employee Management',
            'employees' => $employeeModel->getActiveEmployees(),
        ];

        return view('employee/index', $data);
    }

    public function create()
    {
        $positionModel = new EmployeePositionModel();

        $data = [
            'title'     => 'Add New Employee',
            'positions' => $positionModel->findAll(),
        ];

        return view('employee/create', $data);
    }

    public function store()
    {
        $employeeModel = new EmployeeModel();
        $userModel     = new UserModel();

        $rules = [
            'nik'         => 'required|is_unique[employees.nik]',
            'full_name'   => 'required|min_length[3]',
            'position_id' => 'required|is_natural_no_zero',
            'joined_date' => 'required|valid_date',
            'username'    => 'required|is_unique[users.username]|alpha_numeric_punct|min_length[3]',
            'email'       => 'required|valid_email|is_unique[auth_identities.secret]',
            'password'    => 'required|min_length[8]',
            'role'        => 'required|in_list[admin,manager,staff,owner]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 1. Create Employee
        $employeeData = [
            'nik'         => $this->request->getPost('nik'),
            'full_name'   => $this->request->getPost('full_name'),
            'phone'       => $this->request->getPost('phone'),
            'address'     => $this->request->getPost('address'),
            'position_id' => $this->request->getPost('position_id'),
            'joined_date' => $this->request->getPost('joined_date'),
        ];

        $employeeId = $employeeModel->insert($employeeData);

        if (!$employeeId) {
            return redirect()->back()->withInput()->with('error', 'Failed to create employee data.');
        }

        // 2. Create Shield User
        $user = new User([
            'username'    => $this->request->getPost('username'),
            'email'       => $this->request->getPost('email'),
            'password'    => $this->request->getPost('password'),
            'employee_id' => $employeeId,
        ]);

        $userModel->save($user);

        $user = $userModel->findById($userModel->getInsertID());
        $user->addGroup($this->request->getPost('role'));

        // Activate immediately
        $userModel->where('id', $user->id)->set(['active' => 1])->update();

        return redirect()->to('admin/employee')->with('message', 'Employee and Credential created successfully!');
    }

    /**
     * Show edit form for an employee
     */
    public function edit(int $id)
    {
        $employeeModel = new EmployeeModel();
        $positionModel = new EmployeePositionModel();
        $userModel     = new UserModel();

        $employee = $employeeModel->getEmployeeWithPosition($id);
        if (!$employee) {
            return redirect()->to('admin/employee')->with('error', 'Employee not found.');
        }

        // Get linked user account
        $user = $userModel->where('employee_id', $id)->first();

        // Get current role
        $role = null;
        if ($user) {
            $db    = \Config\Database::connect();
            $group = $db->table('auth_groups_users')->where('user_id', $user->id)->get()->getRowArray();
            $role  = $group['group'] ?? null;
        }

        $data = [
            'title'     => 'Edit Employee',
            'employee'  => $employee,
            'positions' => $positionModel->findAll(),
            'user'      => $user,
            'role'      => $role,
        ];

        return view('employee/edit', $data);
    }

    /**
     * Update employee master data and optionally update the user account
     */
    public function update(int $id)
    {
        $employeeModel = new EmployeeModel();
        $userModel     = new UserModel();

        $rules = [
            'nik'         => "required|is_unique[employees.nik,id,{$id}]",
            'full_name'   => 'required|min_length[3]',
            'position_id' => 'required|is_natural_no_zero',
            'joined_date' => 'required|valid_date',
            'role'        => 'required|in_list[admin,manager,staff,owner]',
        ];

        // Only validate password if filled
        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[8]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 1. Update employee data
        $employeeModel->update($id, [
            'nik'         => $this->request->getPost('nik'),
            'full_name'   => $this->request->getPost('full_name'),
            'phone'       => $this->request->getPost('phone'),
            'address'     => $this->request->getPost('address'),
            'position_id' => $this->request->getPost('position_id'),
            'joined_date' => $this->request->getPost('joined_date'),
        ]);

        // 2. Update linked user account
        $user = $userModel->where('employee_id', $id)->first();
        if ($user) {
            // Update username if provided and changed
            $newUsername = $this->request->getPost('username');
            if ($newUsername && $newUsername !== $user->username) {
                $userModel->update($user->id, ['username' => $newUsername]);
            }

            // Update password if provided
            $newPassword = $this->request->getPost('password');
            if ($newPassword) {
                $user->password = $newPassword;
                $userModel->save($user);
            }

            // Update role
            $newRole = $this->request->getPost('role');
            $db = \Config\Database::connect();
            $db->table('auth_groups_users')->where('user_id', $user->id)->delete();
            $user->addGroup($newRole);
        }

        return redirect()->to('admin/employee')->with('message', 'Employee updated successfully!');
    }
}
