<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table            = 'employees';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    // Soft Delete Configuration
    protected $useSoftDeletes   = true;
    protected $deletedField     = 'deleted_at';

    // Fields that can be set during Insert/Update
    protected $allowedFields    = [
        'nik',
        'full_name',
        'position_id',
        'joined_date',
        'deleted_at'
    ];

    // Dates (Optional: if you add created_at/updated_at to your migration)
    protected $useTimestamps = false;

    // --- Validation Rules ---
    protected $validationRules = [
        'nik'         => 'required|is_unique[employees.nik,id,{id}]|min_length[5]',
        'full_name'   => 'required|min_length[3]|max_length[100]',
        'position_id' => 'required|is_natural_no_zero',
        'joined_date' => 'required|valid_date'
    ];

    protected $validationMessages = [
        'nik' => [
            'is_unique' => 'This NIK is already registered to another employee.'
        ]
    ];

    /**
     * Custom Method: Get all active employees with their position names
     */
    public function getActiveEmployees($search = null, $role = null)
    {
        $builder = $this->select('employees.*, employee_positions.position_name, employee_positions.department')
            ->join('employee_positions', 'employee_positions.id = employees.position_id')
            ->where('employees.deleted_at', null);

        // Jika login sebagai Manager, beri proteksi hanya bisa melihat/evaluasi 'Staff'
        if ($role === 'manager') {
            $builder->like('employee_positions.position_name', 'Staff');
        }

        if ($role === 'owner') {
            $builder->like('employee_positions.position_name', 'Manager');
        }

        if (!empty($search)) {
            $builder->groupStart()
                ->like('employees.full_name', $search)
                ->orLike('employee_positions.position_name', $search)
                ->orLike('employee_positions.department', $search)
                ->groupEnd();
        }

        return $builder->findAll();
    }

    public function getEmployeeWithPosition($id)
    {
        return $this->select('employees.*, employee_positions.position_name, employee_positions.department')
            ->join('employee_positions', 'employee_positions.id = employees.position_id')
            ->find($id);
    }
}
