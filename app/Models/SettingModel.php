<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table            = 'master_settings';
    protected $primaryKey       = 'id';
    protected $returnType       = 'object'; // Returning as object for easier $settings->field access
    protected $allowedFields    = [
        'code',
        'value',
        'notes'
    ];

    public function get_config()
    {
        $settings = $this->findAll();
        $config = [];
        foreach ($settings as $row) {
            $config[$row['code']] = $row['value'];
        }
        return (object) $config; // Mengembalikan object agar mudah diakses
    }
}
