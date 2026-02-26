<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMasterSettings extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'    => ['type' => 'SERIAL'], // Auto-increment untuk Postgres
            'code'  => ['type' => 'VARCHAR', 'constraint' => '100', 'unique' => true],
            'value' => ['type' => 'TEXT', 'null' => true],
            'notes' => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('master_settings');
    }

    public function down()
    {
        $this->forge->dropTable('master_settings');
    }
}
