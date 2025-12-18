<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTblToDoList extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_todo'       => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_kategori'   => ['type' => 'INT', 'unsigned' => true],
            'todo_name'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'status'        => ['type' => 'ENUM', 'constraint' => ['done', 'pending', 'progress'], 'default' => 'pending'],

            'user_created'  => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'user_updated'  => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'user_deleted'  => ['type' => 'INT', 'constraint' => 11, 'null' => true],

            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true]
        ]);
        $this->forge->addKey('id_todo', true);
        $this->forge->addForeignKey('id_kategori', 'tbl_kategori', 'id_kategori', 'CASCADE');
        $this->forge->createTable('tbl_todos');
    }

    public function down()
    {
        $this->forge->dropTable('tbl_todos');
    }
}
