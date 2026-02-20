<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array'; // or 'object'
    protected $useSoftDeletes   = false; // We use is_active boolean for users
    protected $allowedFields    = [
        'username',
        'password',
        'role',
        'employee_id',
        'is_active',
        'last_login_at'
    ];

    // Dates
    protected $useTimestamps = false;

    /**
     * Get user with their employee profile data
     */
    public function getUserWithProfile(int $userId)
    {
        return $this->select('users.*, employees.full_name, employees.nik, employee_positions.position_name')
            ->join('employees', 'employees.id = users.employee_id', 'left')
            ->join('employee_positions', 'employee_positions.id = employees.position_id', 'left')
            ->where('users.id', $userId)
            ->first();
    }

    /**
     * Verification for Login
     */
    public function verifyLogin($username, $password)
    {
        $user = $this->where('username', $username)
            ->where('is_active', true)
            ->first();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        return false;
    }
}
