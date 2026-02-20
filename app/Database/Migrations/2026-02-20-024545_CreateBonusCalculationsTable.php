<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBonusCalculationsTable extends Migration
{
    public function up()
    {
            $this->forge->addField([
            'id'                  => ['type' => 'SERIAL'],
            'employee_id'         => ['type' => 'INT'],
            'period_year'         => ['type' => 'SMALLINT'],
            'final_kpi_score'     => ['type' => 'DECIMAL', 'constraint' => '5,2'],
            'base_ceiling_amount' => ['type' => 'DECIMAL', 'constraint' => '15,2'],
            'amount_received'     => ['type' => 'DECIMAL', 'constraint' => '15,2'],
            'status'              => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
            'calculated_at'       => ['type' => 'TIMESTAMP', 'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP')],
            'approved_by'         => ['type' => 'INT', 'null' => true],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('employee_id', 'employees', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('approved_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('bonus_calculations');
    }

    public function down()
    {
        $this->forge->dropTable('bonus_calculations');
    }
}
