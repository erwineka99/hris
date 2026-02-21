<?php

namespace App\Controllers;

use App\Models\LeaveAllowanceModel;
use App\Models\LeaveRequestModel;
use App\Models\LeaveTypeModel;
use CodeIgniter\Controller;

use Config\Database as db;

class Leave extends BaseController
{
    public function index()
    {
        $leaveTypeModel = new LeaveTypeModel();

        $data['user_profile'] = auth()->user();
        $data['title'] = 'Apply Leave';
        $data['leave_types'] = $leaveTypeModel->getForDropdown();

        return view('leave/index', $data);
    }

    public function store()
    {
        $db = db::connect();
        $employeeId  = auth()->user()->employee_id;
        $leaveTypeId = $this->request->getPost('leave_type_id');
        $totalDaysRequested = (int)$this->request->getPost('total_days');
        $year = date('Y');

        if (!$employeeId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Employee ID not found in session.']);
        }

        // Get Leave Type Name for the text column in leave_requests
        $leaveTypeModel = new LeaveTypeModel();
        $leaveTypeData = $leaveTypeModel->find($leaveTypeId);

        if (!$leaveTypeData) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid leave type.']);
        }
        $leaveTypeName = $leaveTypeData['type_name'];


        // Check specific quota for this employee and this leave type
        $allowance = $db->table('leave_allowances')
            ->where([
                'employee_id'   => $employeeId,
                'leave_type_id' => $leaveTypeId,
                'period_year'   => $year
            ])->get()->getRow();

        if (!$allowance) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Quota not found for this leave type. Please contact HR to assign quota.']);
        }

        if ($totalDaysRequested > $allowance->remaining) {
            return $this->response->setJSON(['status' => 'error', 'message' => "Limit exceeded! Remaining: {$allowance->remaining} days."]);
        }

        // 4. Jika oke, insert ke table leave_requests
        $data = [
            'employee_id' => $employeeId,
            'leave_type_id' => $leaveTypeId,
            'start_date'  => $this->request->getPost('start_date'),
            'end_date'    => $this->request->getPost('end_date'),
            'total_days'  => $totalDaysRequested,
            'reason'      => $this->request->getPost('reason'),
            'status'      => 'pending'
        ];

        // However, updateStatus (Line 126) relies on $request->leave_type_id.
        // We must fix updateStatus too if we don't have that column.

        $requestId = $db->insertID();
        $this->recordLog('SUBMIT_LEAVE', 'leave_requests', $requestId, "Submitted {$totalDaysRequested} days of {$leaveTypeName}");

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Leave request submitted. Please wait for approval.'
        ]);
    }

    public function manage()
    {
        // Cek Role (Hanya Manager/Owner yang boleh masuk)
        if (auth()->user()->inGroup('staff')) {
            return redirect()->to('/admin/dashboard')->with('error', 'Akses ditolak.');
        }

        $db = db::connect();

        $data['user_profile'] = auth()->user();
        $data['title'] = 'Manage Leave Requests';

        // Ambil semua data cuti yang statusnya 'pending'
        $data['requests'] = $db->table('leave_requests')
            ->select('leave_requests.*, leave_types.type_name as leave_type_name, employees.full_name, employees.nik')
            ->join('employees', 'employees.id = leave_requests.employee_id')
            ->join('leave_types', 'leave_types.id = leave_requests.leave_type_id')
            ->where('leave_requests.status', 'pending')
            ->get()->getResultArray();

        return view('leave/manage', $data);
    }

    public function updateStatus()
    {
        $db = db::connect();
        $id = $this->request->getPost('id');
        $status = $this->request->getPost('status'); // 'approved' atau 'rejected'

        $db->transStart(); // Gunakan Transaction agar data konsisten

        // Update status request
        $leaveRequestModel = new LeaveRequestModel();
        $leaveRequestModel->update($id, [
            'status'      => $status,
            'approved_by' => auth()->id() // Mencatat siapa yang menyetujui
        ]);

        // Jika disetujui, potong sisa cuti di table leave_allowances
        if ($status === 'approved') {
            $request = $db->table('leave_requests')->where('id', $id)->get()->getRow();
            $year = date('Y', strtotime($request->start_date));

            $allowanceModel = new LeaveAllowanceModel();

            // Ambil data allowance saat ini
            $current = $allowanceModel->where([
                'employee_id'   => $request->employee_id,
                'leave_type_id' => $request->leave_type_id,
                'period_year'   => $year
            ])->first();

            // Update angka
            $allowanceModel->update($current['id'], [
                'taken'     => $current['taken'] + $request->total_days,
                'remaining' => $current['remaining'] - $request->total_days
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === FALSE) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Transaction failed.']);
        }

        $this->recordLog(strtoupper($status) . '_LEAVE', 'leave_requests', $id, "Leave request {$id} marked as {$status}");

        return $this->response->setJSON(['status' => 'success', 'message' => 'Status updated successfully.']);
    }
}
