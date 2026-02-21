<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BonusServiceRuleSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'min_years'   => 0,
                'max_years'   => 1,
                'multiplier'  => 0.50,
                'description' => 'Junior / Probation (Pro-rata)',
            ],
            [
                'min_years'   => 1,
                'max_years'   => 3,
                'multiplier'  => 1.00,
                'description' => 'Standard Tenure',
            ],
            [
                'min_years'   => 3,
                'max_years'   => 5,
                'multiplier'  => 1.20,
                'description' => 'Senior Tenure (+20%)',
            ],
            [
                'min_years'   => 5,
                'max_years'   => null,
                'multiplier'  => 1.50,
                'description' => 'Loyalist / Expert (+50%)',
            ],
        ];

        // Using Query Builder
        $this->db->table('bonus_service_rules')->insertBatch($data);
    }
}
