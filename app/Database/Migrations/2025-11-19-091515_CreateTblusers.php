<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTblusers extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_user'       => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama'          => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            'jenis_kelamin' => ['type' => 'ENUM', 'constraint' => ['laki-laki', 'perempuan'], 'null' => true],
            'password'      => ['type' => 'TEXT', 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true]
        ]);

        $this->forge->addKey('id_user', true);
        $this->forge->createTable('tbl_users');
    }

    public function down()
    {
        $this->forge->dropTable('tbl_users');
    }
}
