<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEmployeesTable extends Migration
{
    public function up()
    {
       $this->forge->addField([
            'id'            => ['type' => 'SERIAL'],
            'nik'           => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true],
            'full_name'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'position_id'   => ['type' => 'INT'],
            'joined_date'   => ['type' => 'DATE'],
            'deleted_at'    => ['type' => 'TIMESTAMP', 'null' => true], // NULL = Active, NOT NULL = Inactive
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('position_id', 'employee_positions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('employees');
    }

    public function down()
    {
        $this->forge->dropTable('employees');
    }
}
