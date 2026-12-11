<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePesananCodTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'kode_booking' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'unique' => true,
            ],
            'ksm_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'driver_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'tanggal_layanan' => [
                'type' => 'DATE',
            ],
            'slot_waktu' => [
                'type' => 'VARCHAR',
                'constraint' => '20',
            ],
            'jenis_sampah' => [
                'type' => 'JSON',
            ],
            'estimasi_volume_m3' => [
                'type' => 'DECIMAL',
                'constraint' => '5,2',
            ],
            'catatan_lokasi' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'nominal_retribusi' => [
                'type' => 'INT',
            ],
            'status_penjemputan' => [
                'type' => 'ENUM',
                'constraint' => ['menunggu', 'terjadwal', 'armada_bergerak', 'selesai', 'dibatalkan'],
                'default' => 'menunggu',
            ],
            'status_bayar' => [
                'type' => 'ENUM',
                'constraint' => ['pending', 'disetor', 'lunas'],
                'default' => 'pending',
            ],
            'foto_bukti_timbang' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
            ],
            'foto_kuitansi' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
            ],
            'waktu_pesan' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('tanggal_layanan');
        $this->forge->addKey('status_penjemputan');
        $this->forge->addKey('status_bayar');
        $this->forge->addKey('ksm_id');
        $this->forge->addKey('driver_id');
        
        $this->forge->addForeignKey('ksm_id', 'ksm_profiles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('driver_id', 'drivers', 'id', 'SET NULL', 'CASCADE');
        
        $this->forge->createTable('pesanan_cod');
    }

    public function down()
    {
        $this->forge->dropTable('pesanan_cod');
    }
}
