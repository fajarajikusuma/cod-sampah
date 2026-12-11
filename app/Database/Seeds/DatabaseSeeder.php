<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Insert users
        $users = [
            [
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Administrator Sistem',
                'email' => 'admin@dlh.pekalongan.go.id',
                'role' => 'admin',
                'status_aktif' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username' => 'staf',
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Ahmad Fauzi',
                'email' => 'staf@dlh.pekalongan.go.id',
                'role' => 'staf',
                'status_aktif' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username' => 'kabid',
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Ir. Hendra Wijaya',
                'email' => 'kabid@dlh.pekalongan.go.id',
                'role' => 'kabid',
                'status_aktif' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username' => 'ksm1',
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Siti Rahayu',
                'email' => 'ksm1@gmail.com',
                'role' => 'ksm',
                'status_aktif' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username' => 'ksm2',
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Budi Santoso',
                'email' => 'ksm2@gmail.com',
                'role' => 'ksm',
                'status_aktif' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];
        
        $this->db->table('users')->insertBatch($users);
        
        // Insert KSM Profiles
        $ksmProfiles = [
            [
                'user_id' => 4,
                'nama_ksm' => 'KSM Tirta Bersih',
                'penanggung_jawab' => 'Siti Rahayu',
                'kontak' => '081234567890',
                'kelurahan' => 'Bendan Kergon',
                'kecamatan' => 'Pekalongan Barat',
                'alamat_lengkap' => 'Jl. Yos Sudarso No. 15, RT 02/RW 03',
                'latitude' => '-6.888619',
                'longitude' => '109.675926',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id' => 5,
                'nama_ksm' => 'KSM Maju Bersama',
                'penanggung_jawab' => 'Budi Santoso',
                'kontak' => '082345678901',
                'kelurahan' => 'Panjang Wetan',
                'kecamatan' => 'Pekalongan Utara',
                'alamat_lengkap' => 'Jl. Dr. Sutomo No. 42, RT 01/RW 02',
                'latitude' => '-6.878234',
                'longitude' => '109.656789',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];
        
        $this->db->table('ksm_profiles')->insertBatch($ksmProfiles);
        
        // Insert Drivers
        $drivers = [
            [
                'nama_driver' => 'Joko Susilo',
                'no_telepon' => '081222333444',
                'jenis_armada' => 'Roda Tiga (Tossa)',
                'no_polisi' => 'G 1234 AB',
                'kapasitas_kubikasi' => 1.5,
                'status_aktif' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama_driver' => 'Agus Prasetyo',
                'no_telepon' => '082333444555',
                'jenis_armada' => 'Dump Truck',
                'no_polisi' => 'G 5678 CD',
                'kapasitas_kubikasi' => 6.0,
                'status_aktif' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama_driver' => 'Rudi Hartono',
                'no_telepon' => '083444555666',
                'jenis_armada' => 'Armroll',
                'no_polisi' => 'G 9012 EF',
                'kapasitas_kubikasi' => 10.0,
                'status_aktif' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama_driver' => 'Wahyu Prasetyo',
                'no_telepon' => '084555666777',
                'jenis_armada' => 'Roda Tiga (Tossa)',
                'no_polisi' => 'G 3456 GH',
                'kapasitas_kubikasi' => 1.5,
                'status_aktif' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];
        
        $this->db->table('drivers')->insertBatch($drivers);
        
        // Insert Tarif
        $tarif = [
            [
                'nama_tarif' => 'Tarif Sampah Rumah Tangga - Roda Tiga',
                'jenis_armada' => 'Roda Tiga (Tossa)',
                'nominal' => 50000,
                'satuan' => 'ritase',
                'status_aktif' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama_tarif' => 'Tarif Sampah Komersial - Dump Truck',
                'jenis_armada' => 'Dump Truck',
                'nominal' => 150000,
                'satuan' => 'ritase',
                'status_aktif' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama_tarif' => 'Tarif Sampah Volume Besar - Armroll',
                'jenis_armada' => 'Armroll',
                'nominal' => 300000,
                'satuan' => 'ritase',
                'status_aktif' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];
        
        $this->db->table('tarif')->insertBatch($tarif);
        
        echo "Database seeded successfully!\n";
    }
}
