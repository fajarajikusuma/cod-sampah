<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;

class ActivityLogController extends BaseController
{
    protected $activityModel;
    
    public function __construct()
    {
        $this->activityModel = new ActivityLogModel();
    }
    
    /**
     * Get activity logs
     */
    public function index()
    {
        $limit = $this->request->getGet('limit') ?? 50;
        $userId = $this->request->getGet('user_id');
        $action = $this->request->getGet('action');
        
        $builder = $this->activityModel
            ->select('activity_logs.*, users.nama_lengkap, users.role')
            ->join('users', 'users.id = activity_logs.user_id', 'left')
            ->orderBy('activity_logs.created_at', 'DESC');
        
        if ($userId) {
            $builder->where('activity_logs.user_id', $userId);
        }
        
        if ($action) {
            $builder->like('activity_logs.action', $action);
        }
        
        $logs = $builder->limit($limit)->findAll();
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $logs
        ]);
    }
}
