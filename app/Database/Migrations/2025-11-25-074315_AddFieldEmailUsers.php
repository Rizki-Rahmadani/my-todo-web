<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFieldEmailUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('tbl_users', [
            'email' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
                'after' => 'jenis_kelamin'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('tbl_users', 'email');
    }
}
