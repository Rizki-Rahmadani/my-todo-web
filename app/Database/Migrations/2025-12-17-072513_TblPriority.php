<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TblPriority extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_priority'   => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama_priority' => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'status'        => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true]
        ]);

        $this->forge->addKey('id_priority', true);
        $this->forge->createTable('tbl_priority');
    }

    public function down()
    {
        $this->forge->dropTable('tbl_priority');
    }
}
