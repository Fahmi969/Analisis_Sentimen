<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateDataset extends Migration
{
    public function up()
    {
        $fields = [
            'original_review' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'review'
            ],
            'sentiment' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
                'after' => 'original_review'
            ]
        ];
        
        $this->forge->addColumn('dataset', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('dataset', ['original_review', 'sentiment']);
    }
} 