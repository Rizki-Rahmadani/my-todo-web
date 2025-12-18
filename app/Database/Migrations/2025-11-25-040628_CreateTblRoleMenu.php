<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTblRoleMenu extends Migration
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
            'id_role' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
            ],
            'id_menu' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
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
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_role', 'tbl_roles', 'id_role', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_menu', 'tbl_menus', 'id_menu', 'CASCADE', 'CASCADE');
        
        $this->forge->createTable('tbl_role_menu');
    }

    public function down()
    {
        $this->forge->dropforeignKey('tbl_role_menu', 'tbl_role_menu_id_role_foreign');
        $this->forge->dropforeignKey('tbl_role_menu', 'tbl_role_menu_id_menu_foreign');
        
        $this->forge->dropTable('tbl_role_menu');

    }
}
