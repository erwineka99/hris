<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MasterSettingsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'code'  => 'OFFICE_LAT',
                'value' => '-7.9835', // Ganti dengan koordinat kantor kamu
                'notes' => 'Latitude koordinat pusat kantor'
            ],
            [
                'code'  => 'OFFICE_LONG',
                'value' => '112.6214', // Ganti dengan koordinat kantor kamu
                'notes' => 'Longitude koordinat pusat kantor'
            ],
            [
                'code'  => 'OFFICE_RADIUS',
                'value' => '50',
                'notes' => 'Radius toleransi jarak absen dalam meter'
            ],
            [
                'code'  => 'WORK_START_TIME',
                'value' => '08:00:00',
                'notes' => 'Jam masuk standar karyawan'
            ],
            [
                'code'  => 'GRACE_PERIOD',
                'value' => '15',
                'notes' => 'Toleransi keterlambatan dalam menit'
            ],
            [
                'code'  => 'ATTENDANCE_USING_GPS',
                'value' => '0',
                'notes' => '1 = Menggunakan GPS, 0 = Tidak menggunakan GPS'
            ],
            [
                'code'  => 'ATTENDANCE_USING_FACE_RECOGNITION',
                'value' => '1',
                'notes' => '1 = Menggunakan Face Recognition, 0 = Tidak menggunakan Face Recognition'
            ],
        ];

        $builder = $this->db->table('master_settings');

        foreach ($data as $item) {
            $exists = $builder->where('code', $item['code'])->countAllResults();
            if ($exists === 0) {
                $builder->insert($item);
            }
        }
    }
}
