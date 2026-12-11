<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\DriverModel;
use App\Models\ActivityLogModel;

class DriverController extends BaseController
{
    protected $driverModel;
    protected $activityModel;
    protected $session;
    
    public function __construct()
    {
        $this->driverModel = new DriverModel();
        $this->activityModel = new ActivityLogModel();
        $this->session = \Config\Services::session();
    }
    
    /**
     * Get all drivers
     */
    public function index()
    {
        $status = $this->request->getGet('status');
        
        $builder = $this->driverModel;
        
        if ($status !== null) {
            $builder->where('status_aktif', $status);
        }
        
        $drivers = $builder->orderBy('nama_driver', 'ASC')->findAll();
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $drivers
        ]);
    }
    
    /**
     * Get single driver
     */
    public function show($id)
    {
        $driver = $this->driverModel->find($id);
        
        if (!$driver) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Driver tidak ditemukan'
            ])->setStatusCode(404);
        }
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $driver
        ]);
    }
    
    /**
     * Create driver
     */
    public function create()
    {
        $rules = [
            'nama_driver' => 'required|max_length[100]',
            'no_telepon' => 'required|max_length[20]',
            'jenis_armada' => 'required',
            'no_polisi' => 'required|max_length[20]',
        ];
        
        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ])->setStatusCode(400);
        }
        
        $data = [
            'nama_driver' => $this->request->getPost('nama_driver'),
            'no_telepon' => $this->request->getPost('no_telepon'),
            'jenis_armada' => $this->request->getPost('jenis_armada'),
            'no_polisi' => strtoupper($this->request->getPost('no_polisi')),
            'kapasitas_kubikasi' => $this->request->getPost('kapasitas_kubikasi') ?? 0,
            'status_aktif' => $this->request->getPost('status_aktif') ?? 1,
        ];
        
        $driverId = $this->driverModel->insert($data);
        
        if (!$driverId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menambahkan driver'
            ])->setStatusCode(500);
        }
        
        // Log activity
        $this->logActivity('create_driver', "Menambahkan driver: {$data['nama_driver']}");
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Driver berhasil ditambahkan',
            'data' => ['id' => $driverId]
        ]);
    }
    
    /**
     * Update driver
     */
    public function update($id)
    {
        $driver = $this->driverModel->find($id);
        
        if (!$driver) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Driver tidak ditemukan'
            ])->setStatusCode(404);
        }
        
        $rules = [
            'nama_driver' => 'required|max_length[100]',
            'no_telepon' => 'required|max_length[20]',
            'jenis_armada' => 'required',
            'no_polisi' => 'required|max_length[20]',
        ];
        
        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ])->setStatusCode(400);
        }
        
        $data = [
            'nama_driver' => $this->request->getPost('nama_driver'),
            'no_telepon' => $this->request->getPost('no_telepon'),
            'jenis_armada' => $this->request->getPost('jenis_armada'),
            'no_polisi' => strtoupper($this->request->getPost('no_polisi')),
            'kapasitas_kubikasi' => $this->request->getPost('kapasitas_kubikasi') ?? 0,
            'status_aktif' => $this->request->getPost('status_aktif') ?? 1,
        ];
        
        $this->driverModel->update($id, $data);
        
        // Log activity
        $this->logActivity('update_driver', "Mengupdate driver: {$data['nama_driver']}");
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Driver berhasil diupdate'
        ]);
    }
    
    /**
     * Delete driver
     */
    public function delete($id)
    {
        $driver = $this->driverModel->find($id);
        
        if (!$driver) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Driver tidak ditemukan'
            ])->setStatusCode(404);
        }
        
        // Check if driver has active orders
        $pesananModel = new \App\Models\PesananCodModel();
        $activeOrders = $pesananModel
            ->where('driver_id', $id)
            ->whereIn('status_jemput', ['terjadwal', 'dalam_perjalanan'])
            ->countAllResults();
        
        if ($activeOrders > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Driver tidak dapat dihapus karena masih memiliki pesanan aktif'
            ])->setStatusCode(400);
        }
        
        $this->driverModel->delete($id);
        
        // Log activity
        $this->logActivity('delete_driver', "Menghapus driver: {$driver['nama_driver']}");
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Driver berhasil dihapus'
        ]);
    }
    
    /**
     * Toggle driver status
     */
    public function toggleStatus($id)
    {
        $driver = $this->driverModel->find($id);
        
        if (!$driver) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Driver tidak ditemukan'
            ])->setStatusCode(404);
        }
        
        $newStatus = $driver['status_aktif'] == 1 ? 0 : 1;
        
        $this->driverModel->update($id, ['status_aktif' => $newStatus]);
        
        // Log activity
        $statusText = $newStatus == 1 ? 'aktif' : 'nonaktif';
        $this->logActivity('toggle_driver_status', "Mengubah status driver {$driver['nama_driver']} menjadi {$statusText}");
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Status driver berhasil diubah',
            'data' => ['status_aktif' => $newStatus]
        ]);
    }
    
    /**
     * Get available drivers for specific date and time
     */
    public function getAvailable()
    {
        $tanggal = $this->request->getGet('tanggal');
        $slotWaktu = $this->request->getGet('slot_waktu');
        
        // Get all active drivers
        $drivers = $this->driverModel->where('status_aktif', 1)->findAll();
        
        if ($tanggal && $slotWaktu) {
            // Get drivers already assigned for this slot
            $pesananModel = new \App\Models\PesananCodModel();
            $assignedDriverIds = $pesananModel
                ->select('driver_id')
                ->where('tanggal_jemput', $tanggal)
                ->where('slot_waktu', $slotWaktu)
                ->whereNotIn('status_jemput', ['batal', 'selesai'])
                ->findColumn('driver_id');
            
            // Mark drivers as available or not
            foreach ($drivers as &$driver) {
                $driver['available'] = !in_array($driver['id'], $assignedDriverIds);
            }
        }
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $drivers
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
