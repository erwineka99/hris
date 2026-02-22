<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEmployePositionIdOnKpiIndicators extends Migration
{
    public function up()
    {
        $this->forge->addColumn('kpi_indicators', [
            'position_id' => [
                'type'       => 'INT',
                'unsigned'   => true, // Using INT for serial compatibility if needed, but employee_positions used SERIAL
                'null'       => true,  // Allow null if there are global KPIs, or set false if strictly per position
                'after'      => 'id'
            ],
        ]);

        // Add foreign key
        $this->forge->addForeignKey('position_id', 'employee_positions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->processIndexes('kpi_indicators');
    }

    public function down()
    {
        $this->forge->dropForeignKey('kpi_indicators', 'kpi_indicators_position_id_foreign');
        $this->forge->dropColumn('kpi_indicators', 'position_id');
    }
}
