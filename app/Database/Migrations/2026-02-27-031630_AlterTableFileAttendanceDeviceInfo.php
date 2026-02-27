<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterTableFileAttendanceDeviceInfo extends Migration
{
    public function up()
    {
        $this->forge->addColumn('file_uploads_attendance', [
            'device_info' => ['type' => 'VARCHAR', 'constraint' => '255', 'null' => true],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('file_uploads_attendance', 'device_info');
    }
}
