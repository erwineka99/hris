<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEmployeeIdToShieldUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'employee_id' => [
                'type' => 'INT',
                'null' => true,
                'after' => 'id'
            ]
        ]);
        $this->forge->addForeignKey('employee_id', 'employees', 'id', 'SET NULL', 'CASCADE');
        // Unfortunately forge->addColumn doesn't support adding foreign keys directly on some DBs easily without raw query or separate call if it fails.
        // But for PGSQL it might need raw query if forge doesn't handle it in addColumn phase.
    }

    public function down()
    {
        try {
            $this->forge->dropForeignKey('users', 'users_employee_id_foreign');
        } catch (\Throwable $e) {
            // Ignore if constraint doesn't exist
        }
        $this->forge->dropColumn('users', 'employee_id');
    }
}
