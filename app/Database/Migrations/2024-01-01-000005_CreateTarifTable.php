<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTarifTable extends Migration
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
            'nama_tarif' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
            'jenis_armada' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
            ],
            'nominal' => [
                'type' => 'INT',
            ],
            'satuan' => [
                'type' => 'VARCHAR',
                'constraint' => '20',
            ],
            'status_aktif' => [
                'type' => 'BOOLEAN',
                'default' => true,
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
        $this->forge->addKey('jenis_armada');
        $this->forge->addKey('status_aktif');
        $this->forge->createTable('tarif');
    }

    public function down()
    {
        $this->forge->dropTable('tarif');
    }
}
