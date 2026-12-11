<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\KsmProfileModel;

class Dashboard extends BaseController
{
    protected $session;
    protected $userModel;
    protected $ksmModel;
    
    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->userModel = new UserModel();
        $this->ksmModel = new KsmProfileModel();
    }
    
    /**
     * Main dashboard entry point - redirect based on role
     */
    public function index()
    {
        // Check authentication
        if (!$this->session->has('user_id')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }
        
        $user = $this->getUserData();
        
        if (!$user) {
            $this->session->destroy();
            return redirect()->to('/login')->with('error', 'User tidak ditemukan');
        }
        
        $role = $user['role'];
        
        // Route to appropriate dashboard based on role
        switch ($role) {
            case 'admin':
                return redirect()->to('/dashboard/admin');
                
            case 'staf':
                return redirect()->to('/dashboard/staf');
                
            case 'ksm':
                return redirect()->to('/dashboard/ksm');
                
            case 'kabid':
                return redirect()->to('/dashboard/kabid');
                
            default:
                return redirect()->to('/login')->with('error', 'Role tidak valid');
        }
    }
    
    /**
     * Dashboard Administrator
     */
    public function admin()
    {
        // Check authorization
        if (!$this->checkRole(['admin'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }
        
        $user = $this->getUserData();
        
        $data = [
            'title' => 'Dashboard Administrator',
            'page_title' => 'Dashboard Administrator',
            'user' => $user
        ];
        
        return view('dashboard/admin', $data);
    }
    
    /**
     * Dashboard Staf Operasional
     */
    public function staf()
    {
        // Check authorization
        if (!$this->checkRole(['staf'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }
        
        $user = $this->getUserData();
        
        $data = [
            'title' => 'Dashboard Staf Operasional',
            'page_title' => 'Dashboard Staf Operasional',
            'user' => $user
        ];
        
        return view('dashboard/staf', $data);
    }
    
    /**
     * Dashboard KSM
     */
    public function ksm()
    {
        // Check authorization
        if (!$this->checkRole(['ksm'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }
        
        $user = $this->getUserData();
        
        // Load KSM profile from database
        $ksmProfile = $this->ksmModel->where('user_id', $user['id'])->first();
        
        if (!$ksmProfile) {
            return redirect()->to('/login')->with('error', 'Profil KSM tidak ditemukan. Hubungi staf DLH.');
        }
        
        $data = [
            'title' => 'Dashboard KSM',
            'page_title' => 'Dashboard KSM',
            'user' => $user,
            'ksm_profile' => $ksmProfile
        ];
        
        return view('dashboard/ksm', $data);
    }
    
    /**
     * Dashboard Kepala Bidang
     */
    public function kabid()
    {
        // Check authorization
        if (!$this->checkRole(['kabid'])) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }
        
        $user = $this->getUserData();
        
        $data = [
            'title' => 'Dashboard Kepala Bidang',
            'page_title' => 'Dashboard Kepala Bidang',
            'user' => $user
        ];
        
        return view('dashboard/kabid', $data);
    }
    
    /**
     * Get current logged in user data
     */
    private function getUserData()
    {
        $userId = $this->session->get('user_id');
        
        if (!$userId) {
            return null;
        }
        
        $user = $this->userModel->find($userId);
        
        if (!$user) {
            return null;
        }
        
        // Add role label for display
        $roleLabels = [
            'admin' => 'Administrator',
            'staf' => 'Staf Operasional',
            'ksm' => 'Anggota KSM',
            'kabid' => 'Kepala Bidang'
        ];
        
        $user['role_label'] = $roleLabels[$user['role']] ?? 'User';
        
        return $user;
    }
    
    /**
     * Check if current user has required role
     */
    private function checkRole($allowedRoles = [])
    {
        $user = $this->getUserData();
        
        if (!$user) {
            return false;
        }
        
        return in_array($user['role'], $allowedRoles);
    }
}
