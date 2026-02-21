<?php

namespace App\Models;

use CodeIgniter\Model;

class BonusCeilingModel extends Model
{
    protected $table            = 'bonus_ceilings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['position_id', 'period_year', 'amount'];

    // Validation
    protected $validationRules      = [
        'position_id' => 'required|is_natural_no_zero',
        'period_year' => 'required|numeric',
        'amount'      => 'required|decimal'
    ];

    public function getCeilingsWithPositions($year)
    {
        return $this->select('bonus_ceilings.*, employee_positions.position_name, employee_positions.department')
            ->join('employee_positions', 'employee_positions.id = bonus_ceilings.position_id')
            ->where('period_year', $year)
            ->findAll();
    }
}
