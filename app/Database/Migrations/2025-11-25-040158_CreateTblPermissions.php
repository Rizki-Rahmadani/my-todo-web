<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTblPermissions extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_permissions' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'permission_name' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id_permissions', true);
        $this->forge->createTable('tbl_permissions');
    }

    public function down()
    {
        $this->forge->dropTable('tbl_permissions');
    }
}
