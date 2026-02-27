<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\Shield\Models\UserModel;

class Impersonation extends BaseController
{
    public function index($userId)
    {
        // 1. Cek apakah yang akses memang Admin/Owner/Superadmin
        if (! auth()->user()->inGroup('admin', 'owner', 'superadmin')) {
            return redirect()->to('/admin/dashboard')->with('error', 'Akses ditolak!');
        }

        $userModel = new UserModel();
        $targetUser = $userModel->find($userId);
    
        if (! $targetUser) {
            return redirect()->back()->with('error', 'User tidak ditemukan.');
        }

        // 2. Simpan ID Admin asli ke variabel sebelum di-logout
        $adminId = auth()->id();

        // 3. Logout akun admin saat ini (akan menghapus seluruh session)
        auth()->logout();
        
        // 4. Login sebagai user target
        auth()->loginById($userId);
        
        // 5. Set session khusus impersonasi SESUDAH proses login selesai
        session()->set('admin_user_id', $adminId);
        session()->set('is_impersonating', true);

        return redirect()->to('/admin/dashboard')->with('message', 'Kamu sekarang masuk sebagai ' . $targetUser->username);
    }

    public function stop()
    {
        $adminId = session()->get('admin_user_id');

        if ($adminId) {
            // Logout dari akun user yang sedang di-impersonate
            auth()->logout();

            // Login kembali sebagai admin
            auth()->loginById($adminId);

            return redirect()->to('/admin/dashboard')->with('message', 'Kembali ke mode Admin.');
        }

        return redirect()->to('/admin/dashboard');
    }
}
