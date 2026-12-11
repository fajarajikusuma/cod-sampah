<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKsmProfilesTable extends Migration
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
            'user_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'nama_ksm' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
            'penanggung_jawab' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
            'kontak' => [
                'type' => 'VARCHAR',
                'constraint' => '15',
            ],
            'kelurahan' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
            ],
            'kecamatan' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
            ],
            'alamat_lengkap' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'latitude' => [
                'type' => 'DECIMAL',
                'constraint' => '10,7',
                'null' => true,
            ],
            'longitude' => [
                'type' => 'DECIMAL',
                'constraint' => '10,7',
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
        $this->forge->addKey('user_id');
        $this->forge->addKey('kecamatan');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('ksm_profiles');
    }

    public function down()
    {
        $this->forge->dropTable('ksm_profiles');
    }
}
