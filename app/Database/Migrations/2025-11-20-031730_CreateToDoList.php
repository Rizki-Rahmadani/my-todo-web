<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateToDoList extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_kategori'       => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'kategori_name' => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            'status'        => ['type' => 'ENUM', 'constraint' => ['done', 'pending', 'progress'], 'default' => 'pending'],

            'user_created'  => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'user_updated'  => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'user_deleted'  => ['type' => 'INT', 'constraint' => 11, 'null' => true],

            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true]
        ]);

        $this->forge->addKey('id_kategori', true);
        $this->forge->createTable('tbl_kategori');
    }

    public function down()
    {
        $this->forge->dropTable('tbl_kategori');
    }
}
