<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\KsmProfileModel;

class UserManagement extends BaseController
{
    protected $userModel;
    protected $ksmModel;
    protected $session;
    
    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->ksmModel = new KsmProfileModel();
        $this->session = \Config\Services::session();
    }
    
    /**
     * Check if user is admin
     */
    private function checkAdmin()
    {
        $userId = $this->session->get('user_id');
        if (!$userId) {
            return false;
        }
        
        $user = $this->userModel->find($userId);
        return $user && $user['role'] === 'admin';
    }
    
    /**
     * Get all users (API)
     */
    public function getUsers()
    {
        if (!$this->checkAdmin()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(403);
        }
        
        $users = $this->userModel->findAll();
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $users
        ]);
    }
    
    /**
     * Get single user (API)
     */
    public function getUser($id)
    {
        if (!$this->checkAdmin()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(403);
        }
        
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ])->setStatusCode(404);
        }
        
        // If KSM, get profile
        if ($user['role'] === 'ksm') {
            $user['ksm_profile'] = $this->ksmModel->where('user_id', $id)->first();
        }
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $user
        ]);
    }
    
    /**
     * Create user (API)
     */
    public function createUser()
    {
        if (!$this->checkAdmin()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(403);
        }
        
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'password' => 'required|min_length[6]',
            'nama_lengkap' => 'required|max_length[100]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'role' => 'required|in_list[admin,staf,ksm,kabid]',
        ];
        
        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ])->setStatusCode(400);
        }
        
        $data = [
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'email' => $this->request->getPost('email'),
            'role' => $this->request->getPost('role'),
            'status_aktif' => $this->request->getPost('status_aktif') ?? 1,
        ];
        
        $userId = $this->userModel->insert($data);
        
        if (!$userId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal membuat user'
            ])->setStatusCode(500);
        }
        
        // Log activity
        $this->logActivity('create_user', "Membuat user baru: {$data['username']}");
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'User berhasil dibuat',
            'data' => ['id' => $userId]
        ]);
    }
    
    /**
     * Update user (API)
     */
    public function updateUser($id)
    {
        if (!$this->checkAdmin()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(403);
        }
        
        $user = $this->userModel->find($id);
        if (!$user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ])->setStatusCode(404);
        }
        
        $rules = [
            'username' => "required|min_length[3]|max_length[50]|is_unique[users.username,id,{$id}]",
            'nama_lengkap' => 'required|max_length[100]',
            'email' => "required|valid_email|is_unique[users.email,id,{$id}]",
            'role' => 'required|in_list[admin,staf,ksm,kabid]',
        ];
        
        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ])->setStatusCode(400);
        }
        
        $data = [
            'username' => $this->request->getPost('username'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'email' => $this->request->getPost('email'),
            'role' => $this->request->getPost('role'),
            'status_aktif' => $this->request->getPost('status_aktif') ?? 1,
        ];
        
        // Update password if provided
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        
        $this->userModel->update($id, $data);
        
        // Log activity
        $this->logActivity('update_user', "Mengupdate user: {$data['username']}");
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'User berhasil diupdate'
        ]);
    }
    
    /**
     * Delete user (API)
     */
    public function deleteUser($id)
    {
        if (!$this->checkAdmin()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(403);
        }
        
        $user = $this->userModel->find($id);
        if (!$user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ])->setStatusCode(404);
        }
        
        // Prevent deleting self
        if ($id == $this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tidak bisa menghapus akun sendiri'
            ])->setStatusCode(400);
        }
        
        $this->userModel->delete($id);
        
        // Log activity
        $this->logActivity('delete_user', "Menghapus user: {$user['username']}");
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'User berhasil dihapus'
        ]);
    }
    
    /**
     * Log activity
     */
    private function logActivity($action, $description)
    {
        $activityModel = new \App\Models\ActivityLogModel();
        $activityModel->insert([
            'user_id' => $this->session->get('user_id'),
            'action' => $action,
            'description' => $description,
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => $this->request->getUserAgent()->getAgentString(),
        ]);
    }
}
