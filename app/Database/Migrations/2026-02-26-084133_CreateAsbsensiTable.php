<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAsbsensiTable extends Migration
{
    public function up()
    {
        // 2. Attendance Table
        $this->forge->addField([
            'id'            => ['type' => 'SERIAL'],
            'employee_id'   => ['type' => 'INT'],
            'date'          => ['type' => 'DATE'],
            'clock_in'      => ['type' => 'TIME', 'null' => true],
            'clock_out'     => ['type' => 'TIME', 'null' => true],
            'latitude'      => ['type' => 'VARCHAR', 'constraint' => '100', 'null' => true],
            'longitude'     => ['type' => 'VARCHAR', 'constraint' => '100', 'null' => true],
            'status'        => ['type' => 'VARCHAR', 'constraint' => '50'], // e.g., 'On Time', 'Late', 'Sick'
            'created_at'    => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('attendances');
    }

    public function down()
    {
        $this->forge->dropTable('attendances');
    }
}
