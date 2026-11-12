<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCustomSaleTax extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('sales', ['custom_tax_percent' => ['type' => 'DECIMAL', 'constraint' => '7,4', 'null' => true, 'default' => null]]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('sales', 'custom_tax_percent');
    }
}
