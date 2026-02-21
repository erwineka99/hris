<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBonusServiceRulesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'SERIAL'],
            'min_years'   => ['type' => 'SMALLINT'],
            'max_years'   => ['type' => 'SMALLINT', 'null' => true],
            'multiplier'  => ['type' => 'DECIMAL', 'constraint' => '4,2'], // e.g. 0.50, 1.00, 1.25
            'description' => ['type' => 'VARCHAR', 'constraint' => 100],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('bonus_service_rules');
    }

    public function down()
    {
        $this->forge->dropTable('bonus_service_rules');
    }
}
