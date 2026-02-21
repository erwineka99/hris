<?php

namespace App\Models;

use CodeIgniter\Model;

class BonusServiceRuleModel extends Model
{
    protected $table            = 'bonus_service_rules';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['min_years', 'max_years', 'multiplier', 'description'];

    protected $validationRules = [
        'min_years'  => 'required|is_natural',
        'multiplier' => 'required|decimal',
        'description' => 'required'
    ];
}
