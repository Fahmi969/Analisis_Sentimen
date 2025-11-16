<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDataset extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'review' => [
                'type'       => 'TEXT',
                'null'       => false,
            ],
            'sentiment' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'created_at' => [
                'type'       => 'DATETIME',
                'null'       => true,
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->createTable('dataset');
    }

    public function down()
    {
        $this->forge->dropTable('dataset');
    }
} 