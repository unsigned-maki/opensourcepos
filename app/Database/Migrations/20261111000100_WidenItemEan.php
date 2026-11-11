<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

class WidenItemEan extends Migration
{
    public function up(): void
    {
        $this->forge->modifyColumn('items', [
            'ean' => ['type' => 'BIGINT', 'null' => true],
        ]);
    }

    public function down(): void
    {
        if ($this->db->table('items')->where('ean <', -2147483648)->orWhere('ean >', 2147483647)->countAllResults() > 0) {
            throw new RuntimeException('EAN values outside the INT range must be resolved before rolling back.');
        }

        $this->forge->modifyColumn('items', [
            'ean' => ['type' => 'INT', 'null' => true],
        ]);
    }
}
