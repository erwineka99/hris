<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LeaveBalanceSeeder extends Seeder
{
    public function run()
    {
        // Di dalam MainSeeder.php
        $allowances = [
            [
                'employee_id' => 2, // Adi Wijaya
                'period_year' => 2026,
                'quota' => 12,
                'taken' => 0,
                'remaining' => 12
            ],
            [
                'employee_id' => 3, // Anda
                'period_year' => 2026,
                'quota' => 12,
                'taken' => 0,
                'remaining' => 12
            ],
        ];
        $this->db->table('leave_allowances')->insertBatch($allowances);
    }
}
