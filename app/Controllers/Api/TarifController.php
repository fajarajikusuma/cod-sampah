<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\TarifModel;
use App\Models\ActivityLogModel;

class TarifController extends BaseController
{
    protected $tarifModel;
    protected $activityModel;
    protected $session;
    
    public function __construct()
    {
        $this->tarifModel = new TarifModel();
        $this->activityModel = new ActivityLogModel();
        $this->session = \Config\Services::session();
    }
    
    /**
     * Get all tarif
     */
    public function index()
    {
        $status = $this->request->getGet('status');
        
        $builder = $this->tarifModel;
        
        if ($status !== null) {
            $builder->where('status_aktif', $status);
        }
        
        $tarif = $builder->orderBy('jenis_armada', 'ASC')->findAll();
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $tarif
        ]);
    }
    
    /**
     * Get single tarif
     */
    public function show($id)
    {
        $tarif = $this->tarifModel->find($id);
        
        if (!$tarif) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tarif tidak ditemukan'
            ])->setStatusCode(404);
        }
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $tarif
        ]);
    }
    
    /**
     * Create tarif
     */
    public function create()
    {
        $rules = [
            'nama_tarif' => 'required|max_length[100]',
            'jenis_armada' => 'required',
            'nominal' => 'required|numeric',
            'satuan' => 'required|max_length[20]',
        ];
        
        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ])->setStatusCode(400);
        }
        
        $data = [
            'nama_tarif' => $this->request->getPost('nama_tarif'),
            'jenis_armada' => $this->request->getPost('jenis_armada'),
            'nominal' => $this->request->getPost('nominal'),
            'satuan' => $this->request->getPost('satuan'),
            'status_aktif' => $this->request->getPost('status_aktif') ?? 1,
        ];
        
        $tarifId = $this->tarifModel->insert($data);
        
        if (!$tarifId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menambahkan tarif'
            ])->setStatusCode(500);
        }
        
        // Log activity
        $this->logActivity('create_tarif', "Menambahkan tarif: {$data['nama_tarif']}");
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Tarif berhasil ditambahkan',
            'data' => ['id' => $tarifId]
        ]);
    }
    
    /**
     * Update tarif
     */
    public function update($id)
    {
        $tarif = $this->tarifModel->find($id);
        
        if (!$tarif) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tarif tidak ditemukan'
            ])->setStatusCode(404);
        }
        
        $rules = [
            'nama_tarif' => 'required|max_length[100]',
            'jenis_armada' => 'required',
            'nominal' => 'required|numeric',
            'satuan' => 'required|max_length[20]',
        ];
        
        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ])->setStatusCode(400);
        }
        
        $data = [
            'nama_tarif' => $this->request->getPost('nama_tarif'),
            'jenis_armada' => $this->request->getPost('jenis_armada'),
            'nominal' => $this->request->getPost('nominal'),
            'satuan' => $this->request->getPost('satuan'),
            'status_aktif' => $this->request->getPost('status_aktif') ?? 1,
        ];
        
        $this->tarifModel->update($id, $data);
        
        // Log activity
        $this->logActivity('update_tarif', "Mengupdate tarif: {$data['nama_tarif']}");
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Tarif berhasil diupdate'
        ]);
    }
    
    /**
     * Delete tarif
     */
    public function delete($id)
    {
        $tarif = $this->tarifModel->find($id);
        
        if (!$tarif) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tarif tidak ditemukan'
            ])->setStatusCode(404);
        }
        
        $this->tarifModel->delete($id);
        
        // Log activity
        $this->logActivity('delete_tarif', "Menghapus tarif: {$tarif['nama_tarif']}");
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Tarif berhasil dihapus'
        ]);
    }
    
    /**
     * Log activity
     */
    private function logActivity($action, $description)
    {
        $this->activityModel->insert([
            'user_id' => $this->session->get('user_id'),
            'action' => $action,
            'description' => $description,
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => $this->request->getUserAgent()->getAgentString(),
        ]);
    }
}
