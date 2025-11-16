<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPreprocessedColumn extends Migration
{
    public function up()
    {
        $this->forge->addColumn('reviews', [
            'preprocessed' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'review'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('reviews', 'preprocessed');
    }
} 