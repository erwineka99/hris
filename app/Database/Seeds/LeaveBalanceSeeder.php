<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LeaveBalanceSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // Get all employees
        $employees = $db->table('employees')->get()->getResultArray();

        // Get "Annual Leave" type
        $annualLeave = $db->table('leave_types')->where('type_name', 'Annual Leave')->get()->getRowArray();

        if (!$annualLeave) {
            return;
        }

        $currentYear = 2026;
        $allowances = [];

        foreach ($employees as $employee) {
            $allowances[] = [
                'employee_id'   => $employee['id'],
                'leave_type_id' => $annualLeave['id'],
                'period_year'   => $currentYear,
                'quota'         => $annualLeave['default_quota'],
                'taken'         => 0,
                'remaining'     => $annualLeave['default_quota']
            ];
        }

        if (!empty($allowances)) {
            $db->table('leave_allowances')->insertBatch($allowances);
        }
    }
}
