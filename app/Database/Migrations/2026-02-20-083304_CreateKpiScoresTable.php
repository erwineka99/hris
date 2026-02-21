<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateKpiScoresTable extends Migration
{
    // php spark make:migration CreateKpiScoresTable
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'SERIAL'],
            'employee_id'  => ['type' => 'INT'],
            'indicator_id' => ['type' => 'INT'], // FK ke kpi_indicators
            'period_year'  => ['type' => 'SMALLINT'],
            'period_month' => ['type' => 'SMALLINT'], // Tambahkan bulan agar bisa dinilai tiap bulan
            'score'        => ['type' => 'DECIMAL', 'constraint' => '5,2'], // Nilai 0-100
            'created_by'   => ['type' => 'INT'], // ID Manager yang menilai
            'created_at'   => ['type' => 'TIMESTAMP', 'default' => new RawSql('CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('employee_id', 'employees', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('indicator_id', 'kpi_indicators', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('kpi_scores');
    }

    public function down()
    {
        $this->forge->dropTable('kpi_scores');
    }
}
