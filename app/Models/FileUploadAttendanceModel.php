<?php

namespace App\Models;

use CodeIgniter\Model;

class FileUploadAttendanceModel extends Model
{
    protected $table            = 'file_upload_attendance';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    // Field yang diizinkan sesuai dengan struktur migrasi kita
    protected $allowedFields    = [
        'file_path',
        'file_name',
        'file_type',
        'is_fake_gps',
        'face_match_score',
        'file_size',
        'file_extension',
        'device_info',
        'uploaded_by',
        'created_at'
    ];

    // Kita isi created_at secara manual di Controller agar sinkron dengan waktu absen
    protected $useTimestamps = false;

    /**
     * Mengambil URL lengkap untuk ditampilkan di View
     * Contoh penggunaan di View: <img src="<?= $model->getPhotoUrl($id) ?>">
     */
    public function getPhotoUrl($id)
    {
        $data = $this->find($id);
        if ($data && !empty($data['file_path'])) {
            // base_url akan mengarah ke public/ folder
            return base_url($data['file_path']);
        }

        // Return placeholder jika foto tidak ada
        return base_url('assets/images/no-photo.png');
    }

    /**
     * Callback setelah hapus data di database untuk menghapus file fisik
     * Agar storage server kamu tidak penuh dengan file sampah
     */
    protected $afterDelete = ['deletePhysicalFile'];

    protected function deletePhysicalFile(array $data)
    {
        if (!isset($data['id'])) return;

        foreach ($data['id'] as $id) {
            $fileRecord = $this->find($id);
            if ($fileRecord) {
                $fullPath = ROOTPATH . 'public/' . $fileRecord['file_path'];
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
            }
        }
    }
}
