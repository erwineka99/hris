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
            ['position_name' => 'Sales Staff', 'department' => 'Sales'],
            ['position_name' => 'Sales Manager', 'department' => 'Sales'], // ID 6
        ];
        $this->db->table('employee_positions')->insertBatch($positions);

        // 2. Seed Employees (Except Owner)
        $employees = [
            [
                'nik'         => 'EMP001',
                'full_name'   => 'Budi Santoso Owner', // Let's say this is the IT Manager
                'position_id' => 1,
                'joined_date' => '2020-01-15',
            ],
            [
                'nik'         => 'EMP002',
                'full_name'   => 'Adi Wijaya IT Manager', // This is your friend (Asst Manager)
                'position_id' => 2,
                'joined_date' => '2021-03-10',
            ],
            [
                'nik'         => 'EMP003',
                'full_name'   => 'Me Staff', // This is you (Staff IT)
                'position_id' => 4,
                'joined_date' => '2026-02-20',
            ],
            [
                'nik'         => 'EMP004',
                'full_name'   => 'Sales Staff', // This is you (Staff IT)
                'position_id' => 5,
                'joined_date' => '2026-02-20',
            ],
            [
                'nik'         => 'EMP005',
                'full_name'   => 'Sales Manager',
                'position_id' => 6,
                'joined_date' => '2022-05-20',
            ],
        ];
        $this->db->table('employees')->insertBatch($employees);

        // 3. Seed Users (Shield)
        $userModel = new \App\Models\UserModel();
        $defaultPassword = env('SEED_DEFAULT_PASSWORD') ?: '123456';

        $users = [
            [
                'username'    => 'owner',
                'email'       => 'owner@hris.local',
                'password'    => $defaultPassword,
                'role'        => 'owner',
                'employee_id' => 1,
            ],
            [
                'username'    => 'it_manager',
                'email'       => 'manager@hris.local',
                'password'    => $defaultPassword,
                'role'        => 'manager',
                'employee_id' => 2,
            ],
            [
                'username'    => 'me_staff',
                'email'       => 'staff@hris.local',
                'password'    => $defaultPassword,
                'role'        => 'staff',
                'employee_id' => 3,
            ],
            [
                'username'    => 'sales_staff',
                'email'       => 'sales_staff@hris.local',
                'password'    => $defaultPassword,
                'role'        => 'staff',
                'employee_id' => 4,
            ],
            [
                'username'    => 'sales_manager',
                'email'       => 'salesmgr@hris.local',
                'password'    => $defaultPassword,
                'role'        => 'manager',
                'employee_id' => 5,
            ],
        ];

        foreach ($users as $userData) {
            $user = new \CodeIgniter\Shield\Entities\User([
                'username'    => $userData['username'],
                'email'       => $userData['email'],
                'password'    => $userData['password'],
                'employee_id' => $userData['employee_id'],
            ]);
            $userModel->save($user);

            // Fetch the user again to ensure we have the ID and handle groups
            $user = $userModel->findById($userModel->getInsertID());

            // Add to group
            $user->addGroup($userData['role']);

            // Activate the user so they can log in immediately
            $userModel->where('id', $user->id)->set(['active' => 1])->update();
        }

        // 4. Seed Bonus Ceilings (Plafon per Position for 2026)
        $ceilings = [
            ['position_id' => 2, 'period_year' => 2026, 'amount' => 25000000.00], // IT Manager
            ['position_id' => 3, 'period_year' => 2026, 'amount' => 15000000.00], // Asst Manager
            ['position_id' => 4, 'period_year' => 2026, 'amount' => 8000000.00],  // IT Staff
            ['position_id' => 5, 'period_year' => 2026, 'amount' => 8000000.00],  // Sales Staff
            ['position_id' => 6, 'period_year' => 2026, 'amount' => 20000000.00], // Sales Manager
        ];
        $this->db->table('bonus_ceilings')->insertBatch($ceilings);

        // 5. Seed KPI Indicators
        $indicators = [
            // Indicators for IT Manager (ID 2)
            ['indicator_name' => 'Leadership', 'weight_percentage' => 30.00, 'position_id' => 2],
            ['indicator_name' => 'Project Management', 'weight_percentage' => 40.00, 'position_id' => 2],
            ['indicator_name' => 'Team Development', 'weight_percentage' => 30.00, 'position_id' => 2],

            // Indicators for IT Staff (ID 4)
            ['indicator_name' => 'Technical Skills', 'weight_percentage' => 50.00, 'position_id' => 4],
            ['indicator_name' => 'Task Completion Rate', 'weight_percentage' => 30.00, 'position_id' => 4],
            ['indicator_name' => 'Code Quality', 'weight_percentage' => 20.00, 'position_id' => 4],

            // Indicators for Sales Staff (ID 5)
            ['indicator_name' => 'Sales Target', 'weight_percentage' => 60.00, 'position_id' => 5],
            ['indicator_name' => 'Client Retention', 'weight_percentage' => 20.00, 'position_id' => 5],
            ['indicator_name' => 'Proactive Communication', 'weight_percentage' => 20.00, 'position_id' => 5],

            // Indicators for Sales Manager (ID 6)
            ['indicator_name' => 'Team Sales Growth', 'weight_percentage' => 40.00, 'position_id' => 6],
            ['indicator_name' => 'Lead Conversion Rate', 'weight_percentage' => 30.00, 'position_id' => 6],
            ['indicator_name' => 'Sales Strategy & Planning', 'weight_percentage' => 30.00, 'position_id' => 6],
        ];
        $this->db->table('kpi_indicators')->insertBatch($indicators);


        // 6. Seed Leave Type
        $this->call('LeaveTypeSeeder');

        // 7. Seed Bonus Service Rules
        $this->call('BonusServiceRuleSeeder');

        // // 8. Seed Leave Balance
        // $this->call('LeaveBalanceSeeder');
    }
}
