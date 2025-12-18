<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTblMenus extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_menu' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'title' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'url' => [
                'type'  => 'TEXT',
            ],
            'icon'  => [
                'type'  => 'TEXT',
            ],
            'parent_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'order_no' => [
                'type'       => 'INT',
                'constraint' => 11,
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
        $this->forge->addKey('id_menu', true);
        $this->forge->createTable('tbl_menus');
    }

    public function down()
    {
        $this->forge->dropTable('tbl_menus');
    }
}
