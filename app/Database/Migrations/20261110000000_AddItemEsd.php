<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddItemEsd extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('items', [
            'esd' => [
                'type' => 'INT',
                'null' => true,
            ],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('items', 'esd');
    }
}
