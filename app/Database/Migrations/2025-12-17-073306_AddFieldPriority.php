<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFieldPriority extends Migration
{
    public function up()
    {
        $this->forge->addColumn('tbl_todos', [
            'id_priority'  => ['type' => 'INT', 'after' => 'todo_name', 'null' => true]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('tbl_todos', 'id_priority');
    }
}
