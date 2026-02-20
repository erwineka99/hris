<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterLeaveRequestsAddUpdatedAt extends Migration
{
    public function up()
    {
        $fields = [
            'updated_at' => [
                'type'    => 'TIMESTAMP',
                'null'    => true,
                'default' => null,
                'after'   => 'created_at'
            ],
        ];
        $this->forge->addColumn('leave_requests', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('leave_requests', 'updated_at');
    }
}
