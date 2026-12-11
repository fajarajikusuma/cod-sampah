<?php

namespace App\Models;

use CodeIgniter\Model;

class PesananCodModel extends Model
{
    protected $table = 'pesanan_cod';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'kode_booking',
        'ksm_id',
        'driver_id',
        'tanggal_layanan',
        'slot_waktu',
        'jenis_sampah',
        'estimasi_volume_m3',
        'catatan_lokasi',
        'nominal_retribusi',
        'status_penjemputan',
        'status_bayar',
        'foto_bukti_timbang',
        'foto_kuitansi',
        'waktu_pesan'
    ];
    
    protected $useTimestamps = true;
    protected $createdField  = 'waktu_pesan';
    protected $updatedField  = 'updated_at';
    
    protected $validationRules = [
        'kode_booking' => 'required|is_unique[pesanan_cod.kode_booking,id,{id}]',
        'ksm_id' => 'required|is_not_unique[ksm_profiles.id]',
        'tanggal_layanan' => 'required|valid_date',
        'slot_waktu' => 'required',
        'jenis_sampah' => 'required',
        'estimasi_volume_m3' => 'required|numeric',
        'nominal_retribusi' => 'required|numeric'
    ];
    
    protected $validationMessages = [
        'kode_booking' => [
            'required' => 'Kode booking harus diisi',
            'is_unique' => 'Kode booking sudah ada'
        ],
        'ksm_id' => [
            'required' => 'KSM harus dipilih',
            'is_not_unique' => 'KSM tidak ditemukan'
        ]
    ];
    
    /**
     * Generate unique booking code
     */
    public function generateKodeBooking($tanggal_layanan)
    {
        $date = date('Ymd', strtotime($tanggal_layanan));
        $count = $this->where('DATE(tanggal_layanan)', date('Y-m-d', strtotime($tanggal_layanan)))->countAllResults();
        $sequence = str_pad($count + 1, 3, '0', STR_PAD_LEFT);
        return "COD-{$date}-{$sequence}";
    }
    
    /**
     * Get pesanan with related data
     */
    public function getPesananWithDetails($id = null)
    {
        $this->select('pesanan_cod.*, ksm_profiles.nama_ksm, ksm_profiles.penanggung_jawab, 
                       drivers.nama_driver, drivers.no_polisi, drivers.jenis_armada')
             ->join('ksm_profiles', 'ksm_profiles.id = pesanan_cod.ksm_id', 'left')
             ->join('drivers', 'drivers.id = pesanan_cod.driver_id', 'left');
        
        if ($id !== null) {
            return $this->find($id);
        }
        
        return $this->findAll();
    }
    
    /**
     * Check if driver is booked for specific date and slot
     */
    public function isDriverBooked($driver_id, $tanggal_layanan, $slot_waktu)
    {
        return $this->where('driver_id', $driver_id)
                    ->where('tanggal_layanan', $tanggal_layanan)
                    ->where('slot_waktu', $slot_waktu)
                    ->whereIn('status_penjemputan', ['terjadwal', 'armada_bergerak'])
                    ->countAllResults() > 0;
    }
}
