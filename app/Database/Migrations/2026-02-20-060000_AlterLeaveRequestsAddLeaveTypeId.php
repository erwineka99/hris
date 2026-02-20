<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterLeaveRequestsAddLeaveTypeId extends Migration
{
    public function up()
    {
        // 1. Drop the old 'leave_type' column (VARCHAR)
        $this->forge->dropColumn('leave_requests', 'leave_type');

        // 2. Add the new 'leave_type_id' column (INT)
        $fields = [
            'leave_type_id' => [
                'type' => 'INT',
                'null' => true, // Set null initially to avoid errors with existing rows, or handle default
                'after' => 'employee_id'
            ],
        ];
        $this->forge->addColumn('leave_requests', $fields);

        // Use Forge to add FK
        $this->forge->addForeignKey('leave_type_id', 'leave_types', 'id', 'CASCADE', 'CASCADE');
        $this->forge->processIndexes('leave_requests');
    }

    public function down()
    {
        // 1. Drop Foreign Key
        $this->forge->dropForeignKey('leave_requests', 'leave_requests_leave_type_id_foreign');

        // 2. Drop 'leave_type_id'
        $this->forge->dropColumn('leave_requests', 'leave_type_id');

        // 3. Add 'leave_type' back
        $fields = [
            'leave_type' => [
                'type' => 'VARCHAR',
                'constraint' => 30,
                'after' => 'employee_id'
            ],
        ];
        $this->forge->addColumn('leave_requests', $fields);
    }
}
