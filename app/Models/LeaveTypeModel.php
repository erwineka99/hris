<?php

namespace App\Models;

use CodeIgniter\Model;

class LeaveTypeModel extends Model
{
    protected $table            = 'leave_types';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['type_name', 'default_quota'];
    protected $returnType       = 'array';

    // --- Automatic Validation Rules ---
    protected $validationRules = [
        'type_name'     => 'required|alpha_numeric_space|min_length[3]|is_unique[leave_types.type_name,id,{id}]',
        'default_quota' => 'required|is_natural_no_zero|less_than[366]'
    ];

    protected $validationMessages = [
        'type_name' => [
            'is_unique' => 'This leave type name already exists.',
        ],
        'default_quota' => [
            'is_natural_no_zero' => 'Quota must be a positive number greater than zero.',
            'less_than'          => 'Quota cannot exceed one year (365 days).'
        ]
    ];

    // This setting tells the model to throw an exception if validation fails
    protected $skipValidation = false;

    public function getForDropdown()
    {
        return $this->findAll();
    }
}
