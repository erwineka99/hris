<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ActivateUsersSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('users')->update(['active' => 1]);
        echo "All users have been activated.\n";
    }
}
