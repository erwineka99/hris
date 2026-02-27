<?php

namespace App\Controllers\Attendance;

use App\Controllers\BaseController;

class AttendanceDashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $today = date('Y-m-d');

        // 1. Ambil Setting Kantor (Untuk Center Point Peta)
        $config = $db->table('master_settings')->get()->getResultArray();
        $settings = [];
        foreach ($config as $row) {
            $settings[$row['code']] = $row['value'];
        }

        // 2. Ringkasan Statistik Hari Ini
        $totalEmployees = $db->table('employees')->countAll(); // Sesuaikan nama tabel user kamu
        $presentCount   = $db->table('attendances')->where('date', $today)->countAllResults();
        $lateCount      = $db->table('attendances')->where('date', $today)->where('status', 'Late')->countAllResults();

        // 3. Aktivitas Terbaru (Join dengan Foto & Nama Karyawan)
        $recentActivities = $db->table('attendances as a')
            ->select('a.*, e.full_name as emp_name, f.filepath')
            ->join('employees as e', 'e.id = a.employee_id')
            ->join('file_uploads_attendance as f', 'f.id = a.clock_in_file_id', 'left')
            ->where('a.date', $today)
            ->orderBy('a.clock_in', 'DESC')
            ->limit(10)
            ->get()->getResultArray();

        $data = [
            'title'      => 'Owner Dashboard',
            'stats'      => [
                'total'   => $totalEmployees,
                'present' => $presentCount,
                'late'    => $lateCount,
                'absent'  => $totalEmployees - $presentCount,
                'percent' => ($totalEmployees > 0) ? round(($presentCount / $totalEmployees) * 100) : 0
            ],
            'recent'     => $recentActivities,
            'office'     => $settings // Berisi OFFICE_LAT, OFFICE_LONG, dll
        ];

        return view('attendance/dashboard', $data);
    }
}