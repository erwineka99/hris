<?php

namespace App\Controllers;

use App\Models\AttendanceModel;
use App\Models\FileUploadAttendanceModel;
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

        $validationRule = [
            'photo_file' => [
                'label' => 'Image File',
                'rules' => 'uploaded[photo_file]|is_image[photo_file]|mime_in[photo_file,image/jpg,image/jpeg,image/png]|max_size[photo_file,2048]',
            ],
        ];

        if (!$this->validate($validationRule)) {
            return $this->response->setJSON(['status' => 'error', 'msg' => 'File tidak valid atau terlalu besar.']);
        }

        // 1. Get Application Configuration from Master Settings
        $config = $this->settingModel->get_config();
        // 2. Get Input from AJAX (jQuery)
        $userLat  = $this->request->getPost('lat');
        $userLong = $this->request->getPost('long');
        $img = $this->request->getFile('photo_file');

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

                // 1. Tentukan nama folder berdasarkan tanggal hari ini (Format: YYYY-MM-DD)
                $dateFolder = date('Y-m-d');
                $targetPath = ROOTPATH . 'public/uploads/attendance/' . $dateFolder;

                // 2. Cek apakah folder sudah ada, jika belum buat foldernya
                if (!is_dir($targetPath)) {
                    mkdir($targetPath, 0777, true);
                }

                // 3. Generate nama unik dan pindahkan ke folder tanggal tersebut
                $newName = $img->getRandomName();
                $img->move($targetPath, $newName);

                // 4. Simpan ke Database
                $fileModel = new FileUploadAttendanceModel();
                $fileData = [
                    'file_path'   => 'uploads/attendance/' . $dateFolder . '/' . $newName,
                    'file_name'   => $newName,
                    'file_type'   => $img->getClientMimeType(),
                    'file_size'   => $img->getSize(),
                    'file_extension' => $img->getExtension(),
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
