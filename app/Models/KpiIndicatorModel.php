<?php

namespace App\Models;

use CodeIgniter\Model;

class KpiIndicatorModel extends Model
{
    protected $table            = 'kpi_indicators';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['indicator_name', 'weight_percentage', 'position_id'];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules      = [
        'indicator_name'    => 'required|min_length[3]|max_length[100]',
        'weight_percentage' => 'required|decimal',
        'position_id'       => 'permit_empty|integer'
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;
}
