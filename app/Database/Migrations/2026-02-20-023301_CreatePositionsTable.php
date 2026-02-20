<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePositionsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'SERIAL'],
            'position_name'  => ['type' => 'VARCHAR', 'constraint' => 50],
            'department'     => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('employee_positions');
    }

    public function down()
    {
        $this->forge->dropTable('employee_positions');
    }
}
