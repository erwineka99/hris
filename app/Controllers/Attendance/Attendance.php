<?php

namespace App\Controllers\Attendance;

use App\Controllers\BaseController;
use App\Models\AttendanceModel;
use App\Models\FileUploadAttendanceModel;
use App\Models\SettingModel;
use CodeIgniter\API\ResponseTrait;
use Config\Services;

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
        $config = $this->settingModel->get_config();

        $employeeId = auth()->user()->employee_id;
        $todayRecord = $this->attendanceModel->checkTodayAttendance($employeeId);

        $data = [
            'config'      => $config,
            'todayRecord' => $todayRecord
        ];

        return view('attendance/index', $data);
    }

    public function save_attendance()
    {

        // 1. Get Application Configuration from Master Settings
        $config = $this->settingModel->get_config();
        // 2. Get Input from AJAX (jQuery)
        $userLat  = $this->request->getPost('lat');
        $userLong = $this->request->getPost('long');
        $img = $this->request->getFile('photo_file');
        $fileId = null;


        // Use session for employee_id (hardcoded for now as 1)
        $employeeId = auth()->user()->employee_id;

        // 3. Geofencing Validation
        if (isset($config->ATTENDANCE_USING_GPS) && $config->ATTENDANCE_USING_GPS == '1') {
            if (!$userLat || !$userLong) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'GPS coordinates are required for attendance.'
                ]);
            }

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
        }

        if (isset($config->ATTENDANCE_USING_FACE_RECOGNITION) && $config->ATTENDANCE_USING_FACE_RECOGNITION == '1') {
            if (!$img) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Face recognition image is required for attendance.'
                ]);
            }

            if ($img->isValid() && !$img->hasMoved()) {

                // Get file info before moving, as the temp file is removed after move()
                $clientMimeType = $img->getClientMimeType();
                $clientSize = $img->getSize();
                $clientExtension = $img->getExtension();
                $newName = $img->getRandomName();

                // 1. Tentukan nama folder berdasarkan tanggal hari ini (Format: YYYY-MM-DD)
                $dateFolder = date('Y-m-d');
                $targetPath = ROOTPATH . 'public/uploads/attendance/' . $dateFolder;

                // 2. Cek apakah folder sudah ada, jika belum buat foldernya
                if (!is_dir($targetPath)) {
                    mkdir($targetPath, 0777, true);
                }

                // 3. Generate nama unik dan pindahkan ke folder tanggal tersebut
                $img->move($targetPath, $newName);

                $fullPath = $targetPath . '/' . $newName;

                // 3. PROSES KOMPRESI MENGGUNAKAN LIBRARY CI4
                // Kita gunakan library \Config\Services::image()
                Services::image()
                    ->withFile($fullPath)
                    ->resize(800, 800, true, 'height') // Resize max height 800px (proporsional)
                    ->save($fullPath, 60);  

                // 4. Simpan ke Database
                $fileModel = new FileUploadAttendanceModel();
                $fileData = [
                    'filepath'   => 'uploads/attendance/' . $dateFolder . '/' . $newName,
                    'filename'   => $newName,
                    'file_type'   => $clientMimeType,
                    'file_size'   => $clientSize,
                    'file_extension' => $clientExtension,
                    'uploaded_by' => auth()->user()->id,
                    'device_info' => $this->request->getUserAgent()->getPlatform(),
                    'created_at'  => date('Y-m-d H:i:s')
                ];

                $fileId = $fileModel->insert($fileData);
            } else {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Failed to upload face recognition image.'
                ]);
            }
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
                'clock_in_file_id' => isset($fileId) ? $fileId : null,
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
                'clock_out' => $currentTime,
                'clock_out_file_id' => isset($fileId) ? $fileId : null,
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
