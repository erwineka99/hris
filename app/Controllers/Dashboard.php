<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\EmployeeModel;
use App\Models\LeaveAllowanceModel;
use Config\Database as db;

class Dashboard extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $allowanceModel = new LeaveAllowanceModel();
        $employeeId = session()->get('employee_id');
        $currentYear = date('Y');


        $data['user_profile'] = $userModel->getUserWithProfile(session()->get('user_id'));
        $data['title'] = 'HRIS Dashboard';

        // Ambil ringkasan kuota untuk widget dashboard
        $data['leave_summary'] = $allowanceModel->getSummaryByEmployee($employeeId, $currentYear);

        // --- Data fiktif untuk Chart.js ---
        // Bulan-bulan untuk sumbu X
        $data['kpi_labels'] = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'];
        // Contoh skor KPI untuk user yang login
        $data['kpi_scores'] = [85, 88, 90, 87, 92, 95];

        $data['current_year'] = date('Y');
        // --- Akhir Data Fiktif ---

        return view('dashboard/index', $data);
    }

    public function get_stats()
    {
        $db = db::connect();
        $pendingLeave = $db->table('leave_requests')->where('status', 'pending')->countAllResults();

        return $this->response->setJSON([
            'pending_leave' => $pendingLeave,
            'current_year'  => date('Y')
        ]);
    }
}
