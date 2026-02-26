<?php

namespace App\Controllers;

use App\Models\AttendanceModel;
use App\Models\SettingModel;
use CodeIgniter\API\ResponseTrait;

class Attendance extends BaseController
{
    use ResponseTrait;

    protected $attendanceModel;
    protected $settingModel;

    public function __construct()
    {
        $this->attendanceModel = new AttendanceModel();
        $this->settingModel = new SettingModel();
    }

    public function index()
    {
        return view('attendance/index');
    }

    public function save_attendance()
    {
        // 1. Get Application Configuration from Master Settings
        $config = $this->settingModel->get_config();

        // 2. Get Input from AJAX (jQuery)
        $userLat  = $this->request->getPost('lat');
        $userLong = $this->request->getPost('long');

        // Use session for employee_id (hardcoded for now as 1)
        $employeeId = 1;

        // 3. Geofencing Validation
        $distance = $this->calculateDistance(
            (float)$userLat,
            (float)$userLong,
            (float)$config->OFFICE_LAT,
            (float)$config->OFFICE_LONG
        );

        if ($distance > (int)$config->OFFICE_RADIUS) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => 'You are outside the office radius! (Distance: ' . round($distance) . 'm)'
            ]);
        }

        // 4. Check Existing Record for Today
        $todayRecord = $this->attendanceModel->checkTodayAttendance($employeeId);
        $currentTime = date('H:i:s');
        $todayDate   = date('Y-m-d');

        if (!$todayRecord) {
            // --- CLOCK-IN LOGIC ---
            $status = 'On Time';

            // Calculate Late Status
            $referenceTime = $config->WORK_START_TIME;
            $gracePeriod   = (int)$config->GRACE_PERIOD;
            $lateLimit     = strtotime($referenceTime . " + " . $gracePeriod . " minutes");

            if (strtotime($currentTime) > $lateLimit) {
                $status = 'Late';
            }

            $data = [
                'employee_id' => $employeeId,
                'date'        => $todayDate,
                'clock_in'    => $currentTime,
                'latitude'    => $userLat,
                'longitude'   => $userLong,
                'status'      => $status,
                'created_at'  => date('Y-m-d H:i:s')
            ];

            if ($this->attendanceModel->save($data)) {
                return $this->response->setJSON(['status' => 'success', 'msg' => 'Clock-in successful! Status: ' . $status]);
            }
        } else {
            // --- CLOCK-OUT LOGIC ---
            if ($todayRecord['clock_out'] !== null) {
                return $this->response->setJSON(['status' => 'error', 'msg' => 'You have already clocked out for today.']);
            }

            $updateData = [
                'clock_out' => $currentTime
            ];

            if ($this->attendanceModel->update($todayRecord['id'], $updateData)) {
                return $this->response->setJSON(['status' => 'success', 'msg' => 'Clock-out successful!']);
            }
        }

        return $this->response->setJSON(['status' => 'error', 'msg' => 'Something went wrong.']);
    }

    /**
     * Haversine Formula to calculate distance between coordinates
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // in meters

        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo   = deg2rad($lat2);
        $lonTo   = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));

        return $angle * $earthRadius;
    }
}
