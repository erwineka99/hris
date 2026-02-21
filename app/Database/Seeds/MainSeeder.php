<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    public function run()
    {
        // 1. Seed Positions
        $positions = [
            ['position_name' => 'Owner', 'department' => 'Executive'],
            ['position_name' => 'IT Manager', 'department' => 'IT'],
            ['position_name' => 'Assistant IT Manager', 'department' => 'IT'],
            ['position_name' => 'IT Staff', 'department' => 'IT'],
        ];
        $this->db->table('employee_positions')->insertBatch($positions);

        // 2. Seed Employees (Except Owner)
        $employees = [
            [
                'nik'         => 'EMP001',
                'full_name'   => 'Budi Santoso Owner', // Let's say this is the IT Manager
                'position_id' => 2,
                'joined_date' => '2020-01-15',
            ],
            [
                'nik'         => 'EMP002',
                'full_name'   => 'Adi Wijaya Manager', // This is your friend (Asst Manager)
                'position_id' => 3,
                'joined_date' => '2021-03-10',
            ],
            [
                'nik'         => 'EMP003',
                'full_name'   => 'Me Staff', // This is you (Staff IT)
                'position_id' => 4,
                'joined_date' => '2026-02-20',
            ],
        ];
        $this->db->table('employees')->insertBatch($employees);

        // 3. Seed Users (Authentication)
        $defaultPassword = env('SEED_DEFAULT_PASSWORD') ?: '123456';

        $users = [
            [
                'username'    => 'owner',
                'password'    => password_hash($defaultPassword, PASSWORD_DEFAULT),
                'role'        => 'owner',
                'employee_id' => null, // Owner is not in employees table
            ],
            [
                'username'    => 'adi_manager',
                'password'    => password_hash($defaultPassword, PASSWORD_DEFAULT),
                'role'        => 'manager',
                'employee_id' => 2,
            ],
            [
                'username'    => 'me_staff',
                'password'    => password_hash($defaultPassword, PASSWORD_DEFAULT),
                'role'        => 'staff',
                'employee_id' => 3,
            ],
        ];
        $this->db->table('users')->insertBatch($users);

        // 4. Seed Bonus Ceilings (Plafon per Position for 2026)
        $ceilings = [
            ['position_id' => 2, 'period_year' => 2026, 'amount' => 25000000.00], // IT Manager
            ['position_id' => 3, 'period_year' => 2026, 'amount' => 15000000.00], // Asst Manager
            ['position_id' => 4, 'period_year' => 2026, 'amount' => 8000000.00],  // IT Staff
        ];
        $this->db->table('bonus_ceilings')->insertBatch($ceilings);

        // 5. Seed KPI Indicators
        $indicators = [
            ['indicator_name' => 'Technical Skills', 'weight_percentage' => 40.00],
            ['indicator_name' => 'Discipline & Attendance', 'weight_percentage' => 30.00],
            ['indicator_name' => 'Teamwork', 'weight_percentage' => 30.00],
        ];
        $this->db->table('kpi_indicators')->insertBatch($indicators);


        // 6. Seed Leave Type
        $this->call('LeaveTypeSeeder');

        // 7. Seed Bonus Service Rules
        $this->call('BonusServiceRuleSeeder');
    }
}
