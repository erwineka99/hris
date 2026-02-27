<?php

namespace App\Models;

use CodeIgniter\Model;

class AttendanceModel extends Model
{
    protected $table            = 'attendances';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'employee_id',
        'date',
        'clock_in',
        'clock_out',
        'latitude',
        'longitude',
        'status',
        'created_at',
        'clock_in_file_id',
        'clock_out_file_id'
    ];

    // Dates
    protected $useTimestamps = false; // We handle created_at manually or via DB default

    /**
     * Check if the employee has already clocked in today
     */
    public function checkTodayAttendance($employeeId)
    {
        return $this->where('employee_id', $employeeId)
            ->where('date', date('Y-m-d'))
            ->first();
    }

    /**
     * Get monthly summary for Payroll
     * Count late arrivals for deduction logic
     */
    public function getMonthlySummary($employeeId, $month, $year)
    {
        return $this->where('employee_id', $employeeId)
            ->where('EXTRACT(MONTH FROM date) =', $month)
            ->where('EXTRACT(YEAR FROM date) =', $year)
            ->select('status, COUNT(*) as total')
            ->groupBy('status')
            ->findAll();
    }
}
