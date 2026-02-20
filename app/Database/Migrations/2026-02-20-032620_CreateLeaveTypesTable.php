<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLeaveTypesTable extends Migration
{
    // php spark make:migration CreateLeaveTypesTable
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'SERIAL'],
            'type_name'   => ['type' => 'VARCHAR', 'constraint' => 50], // e.g., 'Annual', 'Sick', 'Maternity'
            'default_quota' => ['type' => 'SMALLINT'], // e.g., 12, 90, 3
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('leave_types');
    }

    public function down()
    {
        $this->forge->dropTable('leave_types');
    }
}
