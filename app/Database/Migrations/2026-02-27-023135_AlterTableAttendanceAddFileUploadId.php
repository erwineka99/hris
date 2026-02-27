<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterTableAttendanceAddFileUploadId extends Migration
{
    public function up()
    {
        $this->forge->addColumn('attendances', [
            'clock_in_file_id'  => ['type' => 'INT', 'null' => true, 'after' => 'clock_in'],
            'clock_out_file_id' => ['type' => 'INT', 'null' => true, 'after' => 'clock_out'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('attendances', 'clock_in_file_id');
        $this->forge->dropColumn('attendances', 'clock_out_file_id');
    }
}
