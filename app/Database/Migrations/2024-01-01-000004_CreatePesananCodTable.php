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
            'nomor_tiket' => [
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
            'tanggal_jemput' => [
                'type' => 'DATE',
            ],
            'slot_waktu' => [
                'type' => 'VARCHAR',
                'constraint' => '20',
            ],
            'estimasi_volume' => [
                'type' => 'DECIMAL',
                'constraint' => '5,2',
            ],
            'volume_aktual' => [
                'type' => 'DECIMAL',
                'constraint' => '5,2',
                'null' => true,
            ],
            'tarif_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'nominal_cod' => [
                'type' => 'INT',
            ],
            'nominal_disetor' => [
                'type' => 'INT',
                'null' => true,
            ],
            'tanggal_setor' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'status_jemput' => [
                'type' => 'ENUM',
                'constraint' => ['terjadwal', 'dalam_perjalanan', 'selesai', 'batal'],
                'default' => 'terjadwal',
            ],
            'status_pembayaran' => [
                'type' => 'ENUM',
                'constraint' => ['pending', 'disetor', 'lunas'],
                'default' => 'pending',
            ],
            'catatan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'keterangan_bayar' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('tanggal_jemput');
        $this->forge->addKey('status_jemput');
        $this->forge->addKey('status_pembayaran');
        $this->forge->addKey('ksm_id');
        $this->forge->addKey('driver_id');
        $this->forge->addKey('tarif_id');
        
        // Note: Foreign keys will be added manually if needed
        // $this->forge->addForeignKey('ksm_id', 'ksm_profiles', 'id', 'CASCADE', 'CASCADE');
        // $this->forge->addForeignKey('driver_id', 'drivers', 'id', 'SET NULL', 'CASCADE');
        // $this->forge->addForeignKey('tarif_id', 'tarif', 'id', 'RESTRICT', 'CASCADE');
        
        $this->forge->createTable('pesanan_cod');
    }

    public function down()
    {
        $this->forge->dropTable('pesanan_cod');
    }
}
