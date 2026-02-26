<?php

namespace App\Models;

use CodeIgniter\Model;
//thi is for score 
class KpiScoreModel extends Model
{
    protected $table = 'kpi_scores';
    protected $allowedFields = ['employee_id', 'indicator_id', 'period_year', 'period_month', 'score', 'created_by'];
    protected $useAutoIncrement = true;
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

    public function getKpiHistory($employeeId)
    {
        return $this->select('period_month, period_year, SUM(score * (kpi_indicators.weight_percentage / 100)) as total_score')
            ->join('kpi_indicators', 'kpi_indicators.id = kpi_scores.indicator_id')
            ->where('employee_id', $employeeId)
            ->groupBy('period_year, period_month')
            ->orderBy('period_year', 'DESC')
            ->orderBy('period_month', 'DESC')
            ->findAll();
    }

    public function getKpiTrendData($employeeId = null, $limit = 6)
    {
        $builder = $this->select('period_month, period_year, AVG(score * (kpi_indicators.weight_percentage / 100)) as avg_score')
            ->join('kpi_indicators', 'kpi_indicators.id = kpi_scores.indicator_id');

        if ($employeeId) {
            $builder->where('employee_id', $employeeId);
        }

        return $builder->groupBy('period_year, period_month')
            ->orderBy('period_year', 'DESC')
            ->orderBy('period_month', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}
