<?php

namespace App\Controllers;

use App\Models\KpiScoreModel;

class Kpi extends BaseController
{
    public function index()
    {
        return view('kpi/index');
    }

    public function store()
    {
        $kpiModel = new KpiScoreModel();
        $scores = $this->request->getPost('scores'); // Array: [indicator_id => score]
        $employeeId = $this->request->getPost('employee_id');
        $month = date('m');
        $year = date('Y');

        foreach ($scores as $indicatorId => $scoreValue) {
            $kpiModel->save([
                'employee_id'  => $employeeId,
                'indicator_id' => $indicatorId,
                'period_month' => $month,
                'period_year'  => $year,
                'score'        => $scoreValue,
                'created_by'   => session()->get('user_id')
            ]);
        }

        return $this->response->setJSON(['status' => 'success', 'message' => 'KPI Scores saved!']);
    }
}
