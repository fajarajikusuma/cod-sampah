<?php

namespace App\Models;

use CodeIgniter\Model;

class TarifModel extends Model
{
    protected $table = 'tarif';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'nama_tarif',
        'jenis_armada',
        'nominal',
        'satuan',
        'status_aktif'
    ];
    
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    protected $validationRules = [
        'nama_tarif' => 'required',
        'jenis_armada' => 'required',
        'nominal' => 'required|numeric',
        'satuan' => 'required'
    ];
    
    /**
     * Get active tarif
     */
    public function getActiveTarif()
    {
        return $this->where('status_aktif', 1)->findAll();
    }
    
    /**
     * Get tarif by jenis armada
     */
    public function getTarifByArmada($jenis_armada)
    {
        return $this->where('jenis_armada', $jenis_armada)
                    ->where('status_aktif', 1)
                    ->first();
    }
}
