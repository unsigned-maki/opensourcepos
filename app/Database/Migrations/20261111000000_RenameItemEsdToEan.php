<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RenameItemEsdToEan extends Migration
{
    public function up(): void
    {
        $this->forge->modifyColumn('items', [
            'esd' => [
                'name' => 'ean',
                'type' => 'INT',
                'null' => true,
            ],
        ]);
    }

    public function down(): void
    {
        $this->forge->modifyColumn('items', [
            'ean' => [
                'name' => 'esd',
                'type' => 'INT',
                'null' => true,
            ],
        ]);
    }
}
