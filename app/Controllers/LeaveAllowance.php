<?php

namespace App\Controllers;

use App\Models\LeaveAllowanceModel;
use App\Models\EmployeeModel;
use App\Models\LeaveTypeModel;
use App\Models\UserModel;

class LeaveAllowance extends BaseController
{
    public function index()
    {
        if (session()->get('role') !== 'owner') {
            return redirect()->to('/admin/dashboard');
        }

        $allowanceModel = new LeaveAllowanceModel();
        $employeeModel = new EmployeeModel();
        $leaveTypeModel = new LeaveTypeModel();
        $userModel = new UserModel();

        $data = [
            'title'         => 'Manage Employee Leave Quota',
            'user_profile'  => $userModel->getUserWithProfile(session()->get('user_id')),
            'employees'     => $employeeModel->findAll(),
            'leave_types'   => $leaveTypeModel->findAll(),
            'allowances'    => $allowanceModel->select('leave_allowances.*, employees.full_name, leave_types.type_name')
                ->join('employees', 'employees.id = leave_allowances.employee_id')
                ->join('leave_types', 'leave_types.id = leave_allowances.leave_type_id')
                ->orderBy('period_year', 'DESC')
                ->findAll()
        ];

        return view('leave_allowance/index', $data);
    }

    public function store()
    {
        $allowanceModel = new LeaveAllowanceModel();

        $quota = $this->request->getPost('quota');
        $data = [
            'employee_id'   => $this->request->getPost('employee_id'),
            'leave_type_id' => $this->request->getPost('leave_type_id'),
            'period_year'   => $this->request->getPost('period_year'),
            'quota'         => $quota,
            'taken'         => 0,
            'remaining'     => $quota
        ];

        if ($allowanceModel->save($data)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Quota assigned successfully!']);
        }

        return $this->response->setJSON(['status' => 'error', 'errors' => $allowanceModel->errors()])->setStatusCode(400);
    }
}
