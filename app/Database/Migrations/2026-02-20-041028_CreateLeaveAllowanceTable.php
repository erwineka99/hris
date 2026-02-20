<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLeaveBalanceTable extends Migration
{
    // php spark make:migration CreateLeaveAllowancesTable
    public function up()
    {
        // Updated fields for leave_allowances
        $this->forge->addField([
            'id'            => ['type' => 'SERIAL'],
            'employee_id'   => ['type' => 'INT'],
            'leave_type_id' => ['type' => 'INT'], // FK to leave_types
            'period_year'   => ['type' => 'SMALLINT'],
            'quota'         => ['type' => 'SMALLINT'],
            'taken'         => ['type' => 'SMALLINT', 'default' => 0],
            'remaining'     => ['type' => 'SMALLINT'],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('leave_type_id', 'leave_types', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('employee_id', 'employees', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('leave_allowances');
    }

    public function down()
    {
        $this->forge->dropTable('leave_allowances');
    }
}
