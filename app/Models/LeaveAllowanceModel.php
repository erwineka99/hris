<?php

namespace App\Models;

use CodeIgniter\Model;

class LeaveAllowanceModel extends Model
{
    protected $table            = 'leave_allowances';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'employee_id',
        'leave_type_id',
        'period_year',
        'quota',
        'taken',
        'remaining'
    ];

    // --- Validation Rules ---
    protected $validationRules = [
        'employee_id'   => 'required|is_natural_no_zero',
        'leave_type_id' => 'required|is_natural_no_zero',
        'period_year'   => 'required|exact_length[4]',
        'quota'         => 'required|is_natural',
        'taken'         => 'required|is_natural',
        'remaining'     => 'required|is_natural'
    ];

    /**
     * Mengambil sisa kuota karyawan untuk tipe cuti tertentu di tahun berjalan
     */
    public function getRemainingQuota(int $employeeId, int $leaveTypeId, int $year)
    {
        return $this->where([
            'employee_id'   => $employeeId,
            'leave_type_id' => $leaveTypeId,
            'period_year'   => $year
        ])->first();
    }

    /**
     * Menampilkan ringkasan seluruh kuota cuti user di dashboard
     */
    public function getSummaryByEmployee(int $employeeId, int $year)
    {
        return $this->select('leave_allowances.*, leave_types.type_name')
            ->join('leave_types', 'leave_types.id = leave_allowances.leave_type_id')
            ->where('employee_id', $employeeId)
            ->where('period_year', $year)
            ->findAll();
    }
}
