<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SamplePesananSeeder extends Seeder
{
    public function run()
    {
        // Generate sample orders for the last 30 days
        $pesanan = [];
        
        for ($i = 29; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $count = rand(2, 8); // Random 2-8 pesanan per hari
            
            for ($j = 0; $j < $count; $j++) {
                $ksmId = rand(1, 2); // KSM 1 atau 2
                $driverId = rand(1, 4); // Driver 1-4
                $tarifId = rand(1, 3); // Tarif 1-3
                $status = $this->getRandomStatus();
                $volume = rand(10, 100) / 10; // 1.0 - 10.0 m³
                
                $tarif = [50000, 150000, 300000];
                $nominal = $tarif[$tarifId - 1];
                
                $pesanan[] = [
                    'nomor_tiket' => 'COD-' . date('ymd', strtotime($date)) . '-' . str_pad($j + 1, 4, '0', STR_PAD_LEFT),
                    'ksm_id' => $ksmId,
                    'tanggal_jemput' => $date,
                    'slot_waktu' => $this->getRandomSlot(),
                    'estimasi_volume' => $volume,
                    'volume_aktual' => $status === 'selesai' ? $volume + rand(-5, 5) / 10 : null,
                    'tarif_id' => $tarifId,
                    'nominal_cod' => $nominal,
                    'driver_id' => $driverId,
                    'status_jemput' => $status,
                    'status_pembayaran' => $this->getPaymentStatus($status),
                    'nominal_disetor' => $status === 'selesai' ? $nominal : null,
                    'tanggal_setor' => $status === 'selesai' ? $date : null,
                    'catatan' => 'Sample data untuk testing',
                    'created_at' => $date . ' ' . rand(8, 17) . ':' . rand(0, 59) . ':00',
                    'updated_at' => $date . ' ' . rand(8, 17) . ':' . rand(0, 59) . ':00',
                ];
            }
        }
        
        $this->db->table('pesanan_cod')->insertBatch($pesanan);
        
        echo count($pesanan) . " sample pesanan created!\n";
    }
    
    private function getRandomStatus()
    {
        $statuses = ['terjadwal', 'dalam_perjalanan', 'selesai', 'batal'];
        $weights = [20, 15, 60, 5]; // Weight: selesai paling banyak
        
        $random = rand(1, 100);
        $cumulative = 0;
        
        foreach ($weights as $i => $weight) {
            $cumulative += $weight;
            if ($random <= $cumulative) {
                return $statuses[$i];
            }
        }
        
        return 'selesai';
    }
    
    private function getPaymentStatus($statusJemput)
    {
        if ($statusJemput === 'selesai') {
            $rand = rand(1, 100);
            if ($rand <= 70) return 'lunas';
            if ($rand <= 90) return 'disetor';
            return 'pending';
        }
        return 'pending';
    }
    
    private function getRandomSlot()
    {
        $slots = ['08:00-10:00', '10:00-12:00', '13:00-15:00', '15:00-17:00'];
        return $slots[array_rand($slots)];
    }
}
