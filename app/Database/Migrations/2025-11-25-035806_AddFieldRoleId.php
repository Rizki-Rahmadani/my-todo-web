<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFieldRoleId extends Migration
{
    public function up()
    {
        $this->forge->addColumn('tbl_users', [
            'role_id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => false,
                'after' => 'password'
            ]
        ]);

        $this->forge->addForeignKey('role_id', 'tbl_roles', 'id_role', 'CASCADE', 'CASCADE');

        $this->forge->processIndexes('tbl_users');
    }

    public function down()
    {
        $this->forge->dropForeignKey('tbl_users', 'tbl_users_role_id_foreign');
        $this->forge->dropColumn('tbl_users', 'role_id');
    }
}
