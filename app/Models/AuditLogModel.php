<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditLogModel extends Model
{
    protected $table            = 'audit_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['user_id', 'action', 'table_name', 'record_id', 'details', 'ip_address', 'created_at'];

    public function getLogsWithUsers($limit = 100)
    {
        return $this->select('audit_logs.*, users.username, employees.full_name')
            ->join('users', 'users.id = audit_logs.user_id', 'left')
            ->join('employees', 'employees.id = users.employee_id', 'left')
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}
