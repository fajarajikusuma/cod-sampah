<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\PesananCodModel;
use App\Models\KsmProfileModel;
use App\Models\DriverModel;
use App\Models\TarifModel;
use App\Models\ActivityLogModel;

class PesananController extends BaseController
{
    protected $pesananModel;
    protected $ksmModel;
    protected $driverModel;
    protected $tarifModel;
    protected $activityModel;
    protected $session;
    
    public function __construct()
    {
        $this->pesananModel = new PesananCodModel();
        $this->ksmModel = new KsmProfileModel();
        $this->driverModel = new DriverModel();
        $this->tarifModel = new TarifModel();
        $this->activityModel = new ActivityLogModel();
        $this->session = \Config\Services::session();
    }
    
    /**
     * Get all pesanan with filters
     */
    public function index()
    {
        $userRole = $this->getUserRole();
        $userId = $this->session->get('user_id');
        
        // Filters
        $status = $this->request->getGet('status');
        $tanggal = $this->request->getGet('tanggal');
        $ksmId = $this->request->getGet('ksm_id');
        
        $builder = $this->pesananModel
            ->select('pesanan_cod.*, ksm_profiles.nama_ksm, ksm_profiles.kelurahan, drivers.nama_driver, drivers.jenis_armada, tarif.nominal')
            ->join('ksm_profiles', 'ksm_profiles.id = pesanan_cod.ksm_id', 'left')
            ->join('drivers', 'drivers.id = pesanan_cod.driver_id', 'left')
            ->join('tarif', 'tarif.id = pesanan_cod.tarif_id', 'left');
        
        // Filter by role
        if ($userRole === 'ksm') {
            $ksmProfile = $this->ksmModel->where('user_id', $userId)->first();
            if ($ksmProfile) {
                $builder->where('pesanan_cod.ksm_id', $ksmProfile['id']);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Profil KSM tidak ditemukan'
                ]);
            }
        }
        
        // Apply filters
        if ($status) {
            $builder->where('pesanan_cod.status_jemput', $status);
        }
        
        if ($tanggal) {
            $builder->where('DATE(pesanan_cod.tanggal_jemput)', $tanggal);
        }
        
        if ($ksmId) {
            $builder->where('pesanan_cod.ksm_id', $ksmId);
        }
        
        $pesanan = $builder->orderBy('pesanan_cod.created_at', 'DESC')->findAll();
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $pesanan
        ]);
    }
    
    /**
     * Get single pesanan
     */
    public function show($id)
    {
        $pesanan = $this->pesananModel
            ->select('pesanan_cod.*, ksm_profiles.*, drivers.*, tarif.*')
            ->join('ksm_profiles', 'ksm_profiles.id = pesanan_cod.ksm_id', 'left')
            ->join('drivers', 'drivers.id = pesanan_cod.driver_id', 'left')
            ->join('tarif', 'tarif.id = pesanan_cod.tarif_id', 'left')
            ->find($id);
        
        if (!$pesanan) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan'
            ])->setStatusCode(404);
        }
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $pesanan
        ]);
    }
    
    /**
     * Create pesanan (KSM or Staf)
     */
    public function create()
    {
        $userRole = $this->getUserRole();
        $userId = $this->session->get('user_id');
        
        $rules = [
            'ksm_id' => 'required|numeric',
            'tanggal_jemput' => 'required|valid_date',
            'slot_waktu' => 'required',
            'estimasi_volume' => 'required|decimal',
            'tarif_id' => 'required|numeric',
        ];
        
        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ])->setStatusCode(400);
        }
        
        // Generate nomor tiket
        $nomorTiket = $this->generateNomorTiket();
        
        $data = [
            'nomor_tiket' => $nomorTiket,
            'ksm_id' => $this->request->getPost('ksm_id'),
            'tanggal_jemput' => $this->request->getPost('tanggal_jemput'),
            'slot_waktu' => $this->request->getPost('slot_waktu'),
            'estimasi_volume' => $this->request->getPost('estimasi_volume'),
            'tarif_id' => $this->request->getPost('tarif_id'),
            'driver_id' => $this->request->getPost('driver_id'),
            'status_jemput' => 'terjadwal',
            'status_pembayaran' => 'pending',
            'catatan' => $this->request->getPost('catatan'),
        ];
        
        // Calculate nominal
        $tarif = $this->tarifModel->find($data['tarif_id']);
        if ($tarif) {
            $data['nominal_cod'] = $tarif['nominal'];
        }
        
        $pesananId = $this->pesananModel->insert($data);
        
        if (!$pesananId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal membuat pesanan'
            ])->setStatusCode(500);
        }
        
        // Log activity
        $this->logActivity('create_pesanan', "Membuat pesanan COD: {$nomorTiket}");
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Pesanan berhasil dibuat',
            'data' => ['id' => $pesananId, 'nomor_tiket' => $nomorTiket]
        ]);
    }
    
    /**
     * Update pesanan
     */
    public function update($id)
    {
        $pesanan = $this->pesananModel->find($id);
        
        if (!$pesanan) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan'
            ])->setStatusCode(404);
        }
        
        $data = [];
        
        // Update fields that are provided
        $fields = ['driver_id', 'tanggal_jemput', 'slot_waktu', 'estimasi_volume', 
                   'volume_aktual', 'status_jemput', 'status_pembayaran', 
                   'nominal_disetor', 'tanggal_setor', 'catatan'];
        
        foreach ($fields as $field) {
            $value = $this->request->getPost($field);
            if ($value !== null) {
                $data[$field] = $value;
            }
        }
        
        if (empty($data)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tidak ada data untuk diupdate'
            ])->setStatusCode(400);
        }
        
        $this->pesananModel->update($id, $data);
        
        // Log activity
        $this->logActivity('update_pesanan', "Mengupdate pesanan: {$pesanan['nomor_tiket']}");
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Pesanan berhasil diupdate'
        ]);
    }
    
    /**
     * Delete pesanan
     */
    public function delete($id)
    {
        $pesanan = $this->pesananModel->find($id);
        
        if (!$pesanan) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan'
            ])->setStatusCode(404);
        }
        
        // Only allow delete if status is 'terjadwal' or 'batal'
        if (!in_array($pesanan['status_jemput'], ['terjadwal', 'batal'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pesanan tidak dapat dihapus karena sudah diproses'
            ])->setStatusCode(400);
        }
        
        $this->pesananModel->delete($id);
        
        // Log activity
        $this->logActivity('delete_pesanan', "Menghapus pesanan: {$pesanan['nomor_tiket']}");
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Pesanan berhasil dihapus'
        ]);
    }
    
    /**
     * Update status pesanan
     */
    public function updateStatus($id)
    {
        $pesanan = $this->pesananModel->find($id);
        
        if (!$pesanan) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan'
            ])->setStatusCode(404);
        }
        
        $status = $this->request->getPost('status');
        $volumeAktual = $this->request->getPost('volume_aktual');
        
        $data = ['status_jemput' => $status];
        
        if ($volumeAktual) {
            $data['volume_aktual'] = $volumeAktual;
        }
        
        if ($status === 'selesai') {
            $data['tanggal_selesai'] = date('Y-m-d H:i:s');
        }
        
        $this->pesananModel->update($id, $data);
        
        // Log activity
        $this->logActivity('update_status_pesanan', "Mengupdate status pesanan {$pesanan['nomor_tiket']} menjadi: {$status}");
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Status pesanan berhasil diupdate'
        ]);
    }
    
    /**
     * Verifikasi pembayaran
     */
    public function verifikasiPembayaran($id)
    {
        $pesanan = $this->pesananModel->find($id);
        
        if (!$pesanan) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan'
            ])->setStatusCode(404);
        }
        
        $data = [
            'status_pembayaran' => $this->request->getPost('status_pembayaran'),
            'nominal_disetor' => $this->request->getPost('nominal_disetor'),
            'tanggal_setor' => date('Y-m-d'),
            'keterangan_bayar' => $this->request->getPost('keterangan_bayar'),
        ];
        
        if ($data['status_pembayaran'] === 'lunas') {
            $data['tanggal_lunas'] = date('Y-m-d H:i:s');
        }
        
        $this->pesananModel->update($id, $data);
        
        // Log activity
        $this->logActivity('verifikasi_pembayaran', "Verifikasi pembayaran pesanan: {$pesanan['nomor_tiket']}");
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Pembayaran berhasil diverifikasi'
        ]);
    }
    
    /**
     * Get statistics
     */
    public function statistics()
    {
        $userRole = $this->getUserRole();
        $userId = $this->session->get('user_id');
        $tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');
        
        $builder = $this->pesananModel;
        
        // Filter by role
        if ($userRole === 'ksm') {
            $ksmProfile = $this->ksmModel->where('user_id', $userId)->first();
            if ($ksmProfile) {
                $builder->where('ksm_id', $ksmProfile['id']);
            }
        }
        
        // Stats for today
        $today = $builder->where('DATE(tanggal_jemput)', $tanggal)->findAll();
        
        $stats = [
            'total_hari_ini' => count($today),
            'terjadwal' => count(array_filter($today, fn($p) => $p['status_jemput'] === 'terjadwal')),
            'dalam_perjalanan' => count(array_filter($today, fn($p) => $p['status_jemput'] === 'dalam_perjalanan')),
            'selesai' => count(array_filter($today, fn($p) => $p['status_jemput'] === 'selesai')),
            'batal' => count(array_filter($today, fn($p) => $p['status_jemput'] === 'batal')),
            'total_cod' => array_sum(array_column($today, 'nominal_cod')),
            'total_disetor' => array_sum(array_column($today, 'nominal_disetor')),
            'pending_verifikasi' => count(array_filter($today, fn($p) => $p['status_pembayaran'] === 'pending')),
        ];
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $stats
        ]);
    }
    
    /**
     * Generate nomor tiket
     */
    private function generateNomorTiket()
    {
        $date = date('ymd');
        $count = $this->pesananModel->where('DATE(created_at)', date('Y-m-d'))->countAllResults() + 1;
        return 'COD-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
    
    /**
     * Get user role
     */
    private function getUserRole()
    {
        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($this->session->get('user_id'));
        return $user['role'] ?? null;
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
