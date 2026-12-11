<?php

namespace App\Models;

use CodeIgniter\Model;

class KsmProfileModel extends Model
{
    protected $table = 'ksm_profiles';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'user_id',
        'nama_ksm',
        'penanggung_jawab',
        'kontak',
        'kelurahan',
        'kecamatan',
        'alamat_lengkap',
        'latitude',
        'longitude'
    ];
    
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    protected $validationRules = [
        'user_id' => 'required|is_not_unique[users.id]',
        'nama_ksm' => 'required|min_length[3]|max_length[100]',
        'penanggung_jawab' => 'required|min_length[3]|max_length[100]',
        'kontak' => 'required|min_length[10]|max_length[15]',
        'kecamatan' => 'required',
        'kelurahan' => 'required'
    ];
    
    protected $validationMessages = [
        'user_id' => [
            'required' => 'User ID harus diisi',
            'is_not_unique' => 'User tidak ditemukan'
        ],
        'nama_ksm' => [
            'required' => 'Nama KSM harus diisi'
        ]
    ];
}
