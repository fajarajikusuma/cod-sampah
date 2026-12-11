<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\KsmProfileModel;
use App\Models\PesananCodModel;

class KsmController extends BaseController
{
    protected $ksmModel;
    protected $pesananModel;
    
    public function __construct()
    {
        $this->ksmModel = new KsmProfileModel();
        $this->pesananModel = new PesananCodModel();
    }
    
    /**
     * Get all KSM profiles
     */
    public function index()
    {
        $ksm = $this->ksmModel
            ->select('ksm_profiles.*, users.username, users.email, users.status_aktif')
            ->join('users', 'users.id = ksm_profiles.user_id', 'left')
            ->orderBy('ksm_profiles.nama_ksm', 'ASC')
            ->findAll();
        
        // Add order count for each KSM
        foreach ($ksm as &$k) {
            $k['total_pesanan'] = $this->pesananModel
                ->where('ksm_id', $k['id'])
                ->countAllResults();
        }
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $ksm
        ]);
    }
    
    /**
     * Get single KSM profile
     */
    public function show($id)
    {
        $ksm = $this->ksmModel
            ->select('ksm_profiles.*, users.username, users.email, users.status_aktif')
            ->join('users', 'users.id = ksm_profiles.user_id', 'left')
            ->find($id);
        
        if (!$ksm) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'KSM tidak ditemukan'
            ])->setStatusCode(404);
        }
        
        // Get order statistics
        $ksm['total_pesanan'] = $this->pesananModel
            ->where('ksm_id', $id)
            ->countAllResults();
        
        $ksm['pesanan_selesai'] = $this->pesananModel
            ->where('ksm_id', $id)
            ->where('status_jemput', 'selesai')
            ->countAllResults();
        
        $ksm['total_volume'] = $this->pesananModel
            ->selectSum('volume_aktual')
            ->where('ksm_id', $id)
            ->where('status_jemput', 'selesai')
            ->first()['volume_aktual'] ?? 0;
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $ksm
        ]);
    }
}
