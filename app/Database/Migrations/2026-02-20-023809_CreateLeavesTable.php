<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateLeavesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'SERIAL'],
            'employee_id'     => ['type' => 'INT'],
            'leave_type'      => ['type' => 'VARCHAR', 'constraint' => 30],
            'start_date'      => ['type' => 'DATE'],
            'end_date'        => ['type' => 'DATE'],
            'total_days'      => ['type' => 'SMALLINT'],
            'reason'          => ['type' => 'TEXT', 'null' => true],
            'status'          => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
            'approved_by'     => ['type' => 'INT', 'null' => true],
            'created_at'      => ['type' => 'TIMESTAMP', 'default' => new RawSql('CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('employee_id', 'employees', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('approved_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('leave_requests');
    }

    public function down()
    {
        $this->forge->dropTable('leave_requests');
    }
}
