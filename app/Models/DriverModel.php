<?php

namespace App\Models;

use CodeIgniter\Model;

class DriverModel extends Model
{
    protected $table = 'drivers';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'nama_driver',
        'no_telepon',
        'jenis_armada',
        'no_polisi',
        'kapasitas_kubikasi',
        'status_aktif'
    ];
    
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    protected $validationRules = [
        'nama_driver' => 'required|min_length[3]|max_length[100]',
        'no_telepon' => 'required|min_length[10]|max_length[15]',
        'jenis_armada' => 'required',
        'no_polisi' => 'required|is_unique[drivers.no_polisi,id,{id}]',
        'kapasitas_kubikasi' => 'numeric'
    ];
    
    protected $validationMessages = [
        'nama_driver' => [
            'required' => 'Nama driver harus diisi'
        ],
        'no_polisi' => [
            'required' => 'No. Polisi harus diisi',
            'is_unique' => 'No. Polisi sudah terdaftar'
        ]
    ];
    
    /**
     * Get active drivers
     */
    public function getActiveDrivers()
    {
        return $this->where('status_aktif', 1)->findAll();
    }
}
