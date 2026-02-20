<?php

namespace App\Models;

use CodeIgniter\Model;

class LeaveRequestModel extends Model
{
    protected $table            = 'leave_requests';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'employee_id',
        'leave_type_id',
        'start_date',
        'end_date',
        'total_days',
        'reason',
        'status',
        'approved_by'
    ];

    // Dates
    protected $useTimestamps = true; // Jika Anda menambahkan created_at/updated_at di migration
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // --- Validation Rules ---
    protected $validationRules = [
        'employee_id'   => 'required|is_natural_no_zero',
        'leave_type_id' => 'required|is_natural_no_zero',
        'start_date'    => 'required|valid_date',
        'end_date'      => 'required|valid_date',
        'total_days'    => 'required|is_natural_no_zero',
        'reason'        => 'required|min_length[5]',
        'status'        => 'required|in_list[pending,approved,rejected]'
    ];

    /**
     * Get Leave Requests with complete Employee and Type details
     * Digunakan untuk halaman Manage Leave (Owner/Manager)
     */
    public function getFullDetails($status = null)
    {
        $builder = $this->select('leave_requests.*, employees.full_name, employees.nik, leave_types.type_name')
            ->join('employees', 'employees.id = leave_requests.employee_id')
            ->join('leave_types', 'leave_types.id = leave_requests.leave_type_id');

        if ($status) {
            $builder->where('leave_requests.status', $status);
        }

        return $builder->orderBy('leave_requests.created_at', 'DESC')->findAll();
    }

    /**
     * Get Leave History for specific Employee
     */
    public function getEmployeeHistory(int $employeeId)
    {
        return $this->select('leave_requests.*, leave_types.type_name')
            ->join('leave_types', 'leave_types.id = leave_requests.leave_type_id')
            ->where('employee_id', $employeeId)
            ->orderBy('start_date', 'DESC')
            ->findAll();
    }
}
