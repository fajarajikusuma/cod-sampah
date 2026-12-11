<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table = 'activity_logs';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'user_id',
        'aksi',
        'detail'
    ];
    
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = null;
    
    protected $validationRules = [
        'user_id' => 'required|is_not_unique[users.id]',
        'aksi' => 'required',
        'detail' => 'required'
    ];
    
    /**
     * Log activity
     */
    public function log($user_id, $aksi, $detail)
    {
        return $this->insert([
            'user_id' => $user_id,
            'aksi' => $aksi,
            'detail' => $detail
        ]);
    }
    
    /**
     * Get recent logs
     */
    public function getRecentLogs($limit = 10)
    {
        return $this->select('activity_logs.*, users.nama_lengkap, users.role')
                    ->join('users', 'users.id = activity_logs.user_id', 'left')
                    ->orderBy('activity_logs.created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
}
