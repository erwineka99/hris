<?php

namespace App\Models;

use CodeIgniter\Model;

class BonusCalculationModel extends Model
{
    protected $table            = 'bonus_calculations';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'employee_id',
        'period_year',
        'final_kpi_score',
        'base_ceiling_amount',
        'amount_received',
        'status',
        'approved_by'
    ];

    public function getCalculationsWithDetails($year)
    {
        return $this->select('bonus_calculations.*, employees.full_name, employee_positions.position_name, employee_positions.department')
            ->join('employees', 'employees.id = bonus_calculations.employee_id')
            ->join('employee_positions', 'employee_positions.id = employees.position_id')
            ->where('period_year', $year)
            ->findAll();
    }
}
