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
        $role = session()->get('role');


        $data['user_profile'] = $userModel->getUserWithProfile(session()->get('user_id'));
        $data['title'] = 'HRIS Dashboard';

        if ($role != 'owner') {
            // Ambil ringkasan kuota untuk widget dashboard
            $data['leave_summary'] = $allowanceModel->getSummaryByEmployee($employeeId, $currentYear);
        }


        // --- Load Real KPI Trend Data ---
        $kpiScoreModel = new \App\Models\KpiScoreModel();
        // Jika owner, ambil rata-rata semua karyawan. Jika staff/manager, ambil data pribadinya.
        $targetEmployeeId = ($role === 'owner') ? null : $employeeId;
        $trendRaw = $kpiScoreModel->getKpiTrendData($targetEmployeeId);

        // Balik urutan agar dari bulan lama ke baru (untuk grafik)
        $trendRaw = array_reverse($trendRaw ?: []);

        $kpiLabels = [];
        $kpiScores = [];

        foreach ($trendRaw as $t) {
            $monthName = date('M', mktime(0, 0, 0, $t['period_month'], 1));
            $kpiLabels[] = $monthName . ' ' . $t['period_year'];
            $kpiScores[] = round($t['avg_score'] ?? 0, 2);
        }

        $data['kpi_labels'] = $kpiLabels;
        $data['kpi_scores'] = array_map('floatval', $kpiScores);
        $data['current_year'] = $currentYear;
        // --- End KPI Data ---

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
