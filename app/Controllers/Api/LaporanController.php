<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\PesananCodModel;
use App\Models\DriverModel;
use App\Models\KsmProfileModel;
use App\Models\TarifModel;
use App\Models\UserModel;
use App\Models\ActivityLogModel;

class LaporanController extends BaseController
{
    protected $pesananModel;
    protected $driverModel;
    protected $ksmModel;
    protected $tarifModel;
    protected $userModel;
    protected $activityModel;
    
    public function __construct()
    {
        $this->pesananModel = new PesananCodModel();
        $this->driverModel = new DriverModel();
        $this->ksmModel = new KsmProfileModel();
        $this->tarifModel = new TarifModel();
        $this->userModel = new UserModel();
        $this->activityModel = new ActivityLogModel();
    }
    
    /**
     * Dashboard overview statistics
     */
    public function dashboardStats()
    {
        $periode = $this->request->getGet('periode') ?? 'today';
        $startDate = $this->getStartDate($periode);
        $endDate = date('Y-m-d 23:59:59');
        
        // Total users
        $totalUsers = $this->userModel->countAllResults();
        $activeUsers = $this->userModel->where('status_aktif', 1)->countAllResults();
        
        // Users by role
        $usersByRole = [
            'admin' => $this->userModel->where('role', 'admin')->countAllResults(),
            'staf' => $this->userModel->where('role', 'staf')->countAllResults(),
            'ksm' => $this->userModel->where('role', 'ksm')->countAllResults(),
            'kabid' => $this->userModel->where('role', 'kabid')->countAllResults(),
        ];
        
        // Pesanan statistics
        $totalPesanan = $this->pesananModel
            ->where('created_at >=', $startDate)
            ->where('created_at <=', $endDate)
            ->countAllResults();
        
        $pesananByStatus = [
            'terjadwal' => $this->pesananModel
                ->where('created_at >=', $startDate)
                ->where('created_at <=', $endDate)
                ->where('status_jemput', 'terjadwal')
                ->countAllResults(),
            'dalam_perjalanan' => $this->pesananModel
                ->where('created_at >=', $startDate)
                ->where('created_at <=', $endDate)
                ->where('status_jemput', 'dalam_perjalanan')
                ->countAllResults(),
            'selesai' => $this->pesananModel
                ->where('created_at >=', $startDate)
                ->where('created_at <=', $endDate)
                ->where('status_jemput', 'selesai')
                ->countAllResults(),
            'batal' => $this->pesananModel
                ->where('created_at >=', $startDate)
                ->where('created_at <=', $endDate)
                ->where('status_jemput', 'batal')
                ->countAllResults(),
        ];
        
        // Revenue statistics
        $totalRevenue = $this->pesananModel
            ->selectSum('nominal_cod')
            ->where('created_at >=', $startDate)
            ->where('created_at <=', $endDate)
            ->where('status_jemput', 'selesai')
            ->first()['nominal_cod'] ?? 0;
        
        $totalDisetor = $this->pesananModel
            ->selectSum('nominal_disetor')
            ->where('created_at >=', $startDate)
            ->where('created_at <=', $endDate)
            ->whereIn('status_pembayaran', ['disetor', 'lunas'])
            ->first()['nominal_disetor'] ?? 0;
        
        // Volume statistics
        $totalVolume = $this->pesananModel
            ->selectSum('volume_aktual')
            ->where('created_at >=', $startDate)
            ->where('created_at <=', $endDate)
            ->where('status_jemput', 'selesai')
            ->first()['volume_aktual'] ?? 0;
        
        // Driver statistics
        $totalDrivers = $this->driverModel->countAllResults();
        $activeDrivers = $this->driverModel->where('status_aktif', 1)->countAllResults();
        
        // KSM statistics
        $totalKSM = $this->ksmModel->countAllResults();
        
        // Recent activities
        $recentActivities = $this->activityModel
            ->select('activity_logs.*, users.nama_lengkap, users.role')
            ->join('users', 'users.id = activity_logs.user_id', 'left')
            ->orderBy('activity_logs.created_at', 'DESC')
            ->limit(10)
            ->findAll();
        
        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'users' => [
                    'total' => $totalUsers,
                    'active' => $activeUsers,
                    'by_role' => $usersByRole,
                ],
                'pesanan' => [
                    'total' => $totalPesanan,
                    'by_status' => $pesananByStatus,
                ],
                'revenue' => [
                    'total' => $totalRevenue,
                    'disetor' => $totalDisetor,
                    'pending' => $totalRevenue - $totalDisetor,
                ],
                'volume' => [
                    'total' => $totalVolume,
                    'unit' => 'm³',
                ],
                'drivers' => [
                    'total' => $totalDrivers,
                    'active' => $activeDrivers,
                ],
                'ksm' => [
                    'total' => $totalKSM,
                ],
                'recent_activities' => $recentActivities,
                'periode' => $periode,
            ]
        ]);
    }
    
    /**
     * Chart data - Pesanan trend
     */
    public function chartPesananTrend()
    {
        $periode = $this->request->getGet('periode') ?? 'month';
        $days = $periode === 'week' ? 7 : 30;
        
        $data = [];
        $labels = [];
        
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $count = $this->pesananModel
                ->where('DATE(created_at)', $date)
                ->countAllResults();
            
            $labels[] = date('d M', strtotime($date));
            $data[] = $count;
        }
        
        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Pesanan',
                        'data' => $data,
                        'borderColor' => 'rgb(46, 125, 50)',
                        'backgroundColor' => 'rgba(46, 125, 50, 0.1)',
                        'tension' => 0.4,
                    ]
                ]
            ]
        ]);
    }
    
    /**
     * Chart data - Revenue trend
     */
    public function chartRevenueTrend()
    {
        $periode = $this->request->getGet('periode') ?? 'month';
        $days = $periode === 'week' ? 7 : 30;
        
        $data = [];
        $labels = [];
        
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $sum = $this->pesananModel
                ->selectSum('nominal_cod')
                ->where('DATE(created_at)', $date)
                ->where('status_jemput', 'selesai')
                ->first()['nominal_cod'] ?? 0;
            
            $labels[] = date('d M', strtotime($date));
            $data[] = $sum;
        }
        
        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Revenue (Rp)',
                        'data' => $data,
                        'borderColor' => 'rgb(0, 121, 107)',
                        'backgroundColor' => 'rgba(0, 121, 107, 0.1)',
                        'tension' => 0.4,
                    ]
                ]
            ]
        ]);
    }
    
    /**
     * Chart data - Pesanan by status (Pie)
     */
    public function chartPesananByStatus()
    {
        $statuses = ['terjadwal', 'dalam_perjalanan', 'selesai', 'batal'];
        $data = [];
        $labels = [];
        
        foreach ($statuses as $status) {
            $count = $this->pesananModel->where('status_jemput', $status)->countAllResults();
            $data[] = $count;
            $labels[] = ucwords(str_replace('_', ' ', $status));
        }
        
        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'labels' => $labels,
                'datasets' => [
                    [
                        'data' => $data,
                        'backgroundColor' => [
                            'rgba(33, 150, 243, 0.8)',
                            'rgba(255, 193, 7, 0.8)',
                            'rgba(76, 175, 80, 0.8)',
                            'rgba(244, 67, 54, 0.8)',
                        ],
                        'borderWidth' => 2,
                    ]
                ]
            ]
        ]);
    }
    
    /**
     * Chart data - Top KSM by pesanan count
     */
    public function chartTopKSM()
    {
        $topKSM = $this->pesananModel
            ->select('ksm_profiles.nama_ksm, COUNT(pesanan_cod.id) as total')
            ->join('ksm_profiles', 'ksm_profiles.id = pesanan_cod.ksm_id')
            ->groupBy('pesanan_cod.ksm_id')
            ->orderBy('total', 'DESC')
            ->limit(10)
            ->findAll();
        
        $labels = [];
        $data = [];
        
        foreach ($topKSM as $ksm) {
            $labels[] = $ksm['nama_ksm'];
            $data[] = $ksm['total'];
        }
        
        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Total Pesanan',
                        'data' => $data,
                        'backgroundColor' => 'rgba(46, 125, 50, 0.8)',
                        'borderColor' => 'rgba(46, 125, 50, 1)',
                        'borderWidth' => 1,
                    ]
                ]
            ]
        ]);
    }
    
    /**
     * Chart data - Volume by armada
     */
    public function chartVolumeByArmada()
    {
        $volumeByArmada = $this->pesananModel
            ->select('drivers.jenis_armada, SUM(pesanan_cod.volume_aktual) as total_volume')
            ->join('drivers', 'drivers.id = pesanan_cod.driver_id')
            ->where('pesanan_cod.status_jemput', 'selesai')
            ->groupBy('drivers.jenis_armada')
            ->findAll();
        
        $labels = [];
        $data = [];
        
        foreach ($volumeByArmada as $item) {
            $labels[] = $item['jenis_armada'];
            $data[] = $item['total_volume'] ?? 0;
        }
        
        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Volume (m³)',
                        'data' => $data,
                        'backgroundColor' => [
                            'rgba(33, 150, 243, 0.8)',
                            'rgba(156, 39, 176, 0.8)',
                            'rgba(255, 152, 0, 0.8)',
                        ],
                        'borderWidth' => 2,
                    ]
                ]
            ]
        ]);
    }
    
    /**
     * Export laporan (future implementation)
     */
    public function export()
    {
        $format = $this->request->getGet('format') ?? 'excel';
        $periode = $this->request->getGet('periode') ?? 'month';
        
        // TODO: Implement Excel/PDF export
        
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Fitur export akan segera tersedia'
        ]);
    }
    
    /**
     * Helper: Get start date based on period
     */
    private function getStartDate($periode)
    {
        switch ($periode) {
            case 'today':
                return date('Y-m-d 00:00:00');
            case 'week':
                return date('Y-m-d 00:00:00', strtotime('-7 days'));
            case 'month':
                return date('Y-m-d 00:00:00', strtotime('-30 days'));
            case 'year':
                return date('Y-m-d 00:00:00', strtotime('-365 days'));
            default:
                return date('Y-m-d 00:00:00');
        }
    }
}
