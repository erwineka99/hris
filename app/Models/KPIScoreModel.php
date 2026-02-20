<?php

namespace App\Models;

use CodeIgniter\Model;

class KpiScoreModel extends Model
{
    protected $table = 'kpi_scores';
    protected $allowedFields = ['employee_id', 'indicator_id', 'period_year', 'period_month', 'score', 'created_by'];

    /**
     * Menghitung total skor akhir berdasarkan bobot
     */
    public function calculateFinalScore($employeeId, $month, $year)
    {
        return $this->select('SUM(kpi_scores.score * (kpi_indicators.weight_percentage / 100)) as final_score')
            ->join('kpi_indicators', 'kpi_indicators.id = kpi_scores.indicator_id')
            ->where([
                'employee_id'  => $employeeId,
                'period_month' => $month,
                'period_year'  => $year
            ])->get()->getRow()->final_score;
    }

    public function getEmployeeKpiDetails($employeeId, $month, $year)
    {
        return $this->select('kpi_scores.*, kpi_indicators.indicator_name, kpi_indicators.weight_percentage')
            ->join('kpi_indicators', 'kpi_indicators.id = kpi_scores.indicator_id')
            ->where([
                'employee_id'  => $employeeId,
                'period_month' => $month,
                'period_year'  => $year
            ])
            ->findAll();
    }
}
