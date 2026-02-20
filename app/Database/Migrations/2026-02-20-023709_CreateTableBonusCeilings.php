<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableBonusCeilings extends Migration
{
    public function up()
    {
        // Bonus Ceilings (Plafon)
        $this->forge->addField([
            'id'           => ['type' => 'SERIAL'],
            'position_id'  => ['type' => 'INT'],
            'period_year'  => ['type' => 'SMALLINT'],
            'amount'       => ['type' => 'DECIMAL', 'constraint' => '15,2'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('position_id', 'employee_positions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('bonus_ceilings');
    }

    public function down()
    {
        $this->forge->dropTable('bonus_ceilings');
    }
}
