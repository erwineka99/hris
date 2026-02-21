<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class AuditLog extends BaseController
{
    public function index()
    {
        if (!auth()->user()->inGroup('owner')) {
            return redirect()->to('/admin/dashboard');
        }

        $logModel = new \App\Models\AuditLogModel();

        $data = [
            'title' => 'System Audit Logs',
            'logs'  => $logModel->getLogsWithUsers(200) // Show last 200 logs
        ];

        return view('audit_log/index', $data);
    }
}
