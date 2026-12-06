<?php

namespace Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsers extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'        => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'role_id'   => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'name'      => ['type' => 'varchar', 'constraint' => 100],
            'email'     => ['type' => 'varchar', 'constraint' => 150, 'unique' => true],
            'password'  => ['type' => 'varchar', 'constraint' => 255],
            'phone'     => ['type' => 'varchar', 'constraint' => 20, 'null' => true],
            'status'    => ['type' => 'enum', 'constraint' => ['active', 'inactive'], 'default' => 'active'],
            'created_at'=> ['type' => 'datetime', 'null' => true],
            'updated_at'=> ['type' => 'datetime', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('users', true);
    }

    public function down()
    {
        $this->forge->dropTable('users', true);
    }
}
