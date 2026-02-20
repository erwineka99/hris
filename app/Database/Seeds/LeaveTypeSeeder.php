<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LeaveTypeSeeder extends Seeder
{
    public function run()
    {
        // Inside MainSeeder.php
        $types = [
            ['type_name' => 'Annual Leave', 'default_quota' => 12],
            ['type_name' => 'Sick Leave',   'default_quota' => 30],
            ['type_name' => 'Maternity',    'default_quota' => 90],
            ['type_name' => 'Marriage',     'default_quota' => 3],
        ];
        $this->db->table('leave_types')->insertBatch($types);
    }
}
