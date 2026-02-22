<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use App\Models\KpiIndicatorModel;
use App\Models\KpiScoreModel;

class Kpi extends BaseController
{
    public function index()
    {
        $employeeModel = new EmployeeModel();
        $search = $this->request->getGet('search');
        $role = auth()->user()->getGroups()[0] ?? 'staff';

        $data = [
            'title'     => 'KPI Management',
            'employees' => $employeeModel->getActiveEmployees($search, $role),
            'search'    => $search
        ];

        return view('kpi/index', $data);
    }

    public function store()
    {
        $kpiModel = new KpiScoreModel();
        $scores = $this->request->getPost('scores'); // Array: [indicator_id => score]
        $employeeId = $this->request->getPost('employee_id');
        $month = $this->request->getPost('period_month');
        $year = $this->request->getPost('period_year');

        // Pengecekan Duplikasi: Apakah KPI untuk karyawan, bulan, dan tahun ini sudah ada?
        $existing = $kpiModel->where([
            'employee_id'  => $employeeId,
            'period_month' => $month,
            'period_year'  => $year
        ])->first();

        if ($existing) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'KPI for this employee in ' . date('F', mktime(0, 0, 0, $month, 1)) . ' ' . $year . ' has already been submitted.'
            ])->setStatusCode(400);
        }

        foreach ($scores as $indicatorId => $scoreValue) {
            $kpiModel->save([
                'employee_id'  => $employeeId,
                'indicator_id' => $indicatorId,
                'period_month' => $month,
                'period_year'  => $year,
                'score'        => $scoreValue,
                'created_by'   => auth()->id()
            ]);
        }

        $monthName = date('F', mktime(0, 0, 0, $month, 1));
        $this->recordLog('SUBMIT_KPI', 'kpi_scores', null, "Submitted KPI scores for Employee ID {$employeeId} for {$monthName} {$year}");

        return $this->response->setJSON(['status' => 'success', 'message' => 'KPI Scores saved successfully!']);
    }

    public function input($employeeId)
    {
        $employeeModel = new EmployeeModel();
        $indicatorModel = new KpiIndicatorModel();

        $employee = $employeeModel->getEmployeeWithPosition($employeeId);

        if (!$employee) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Employee not found.");
        }

        $data = [
            'title'      => 'Input KPI Score',
            'employee'   => $employee,
            'indicators' => $indicatorModel->where('position_id', $employee['position_id'])->findAll(),
        ];

        return view('kpi/input', $data);
    }

    public function history($employeeId)
    {
        $employeeModel = new EmployeeModel();
        $kpiModel = new KpiScoreModel();

        $data = [
            'title'    => 'KPI History',
            'employee' => $employeeModel->find($employeeId),
            'history'  => $kpiModel->getKpiHistory($employeeId)
        ];

        return view('kpi/history', $data);
    }
}
