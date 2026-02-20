<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableKpiBonusTables extends Migration
{
    public function up()
    {
        // KPI Indicators
        $this->forge->addField([
            'id'                 => ['type' => 'SERIAL'],
            'indicator_name'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'weight_percentage'  => ['type' => 'DECIMAL', 'constraint' => '5,2'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('kpi_indicators');
    }

    public function down()
    {
        $this->forge->dropTable('kpi_indicators');
    }
}
