<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeePositionModel extends Model
{
    protected $table            = 'employee_positions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    // Karena tabel ini adalah Master Data, biasanya kita tidak perlu Soft Deletes,
    // tapi kita izinkan field ini untuk dimanipulasi melalui Model.
    protected $allowedFields    = [
        'position_name',
        'department'
    ];

    // --- Validation Rules ---
    // Memastikan nama jabatan tidak duplikat di departemen yang sama
    protected $validationRules = [
        'position_name' => 'required|min_length[2]|max_length[50]|is_unique[employee_positions.position_name,id,{id}]',
        'department'    => 'required|min_length[2]|max_length[50]'
    ];

    protected $validationMessages = [
        'position_name' => [
            'is_unique' => 'Nama jabatan ini sudah ada di dalam sistem.'
        ]
    ];

    /**
     * Custom Method: Mengambil semua jabatan dikelompokkan berdasarkan Departemen
     * Berguna untuk tampilan dropdown yang rapi (Optgroup)
     */
    public function getGroupedByDepartment()
    {
        return $this->orderBy('department', 'ASC')
            ->orderBy('position_name', 'ASC')
            ->findAll();
    }
}
