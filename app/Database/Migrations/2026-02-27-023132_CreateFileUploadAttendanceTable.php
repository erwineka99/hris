<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFileUploadAttendanceTable extends Migration
{
    // app/Database/Migrations/[Timestamp]_CreateFileUploadsTable.php
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'SERIAL'],
            'filename'        => ['type' => 'VARCHAR', 'constraint' => '255'],
            'filepath'        => ['type' => 'VARCHAR', 'constraint' => '255'], // Link folder
            'file_type'       => ['type' => 'VARCHAR', 'constraint' => '50'], // image/jpeg, etc
            'file_size'       => ['type' => 'BIGINT'],
            'file_extension'  => ['type' => 'VARCHAR', 'constraint' => '10'],
            'uploaded_by'     => ['type' => 'INT'], //user_id
            'is_fake_gps'     => ['type' => 'BOOLEAN', 'default' => false], // Flag GPS Palsu
            'face_match_score' => ['type' => 'DECIMAL', 'constraint' => '3,2', 'null' => true], // Skor AI (0.00 - 1.00)
            'created_at'      => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('file_uploads_attendance');
    }

    public function down()
    {
        $this->forge->dropTable('file_uploads_attendance');
    }
}
