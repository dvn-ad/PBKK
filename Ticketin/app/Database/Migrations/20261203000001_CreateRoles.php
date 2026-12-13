<?php

namespace Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRoles extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'role_name'   => ['type' => 'varchar', 'constraint' => 50, 'unique' => true],
            'description' => ['type' => 'varchar', 'constraint' => 255, 'null' => true],
            'created_at'  => ['type' => 'datetime', 'null' => true],
            'updated_at'  => ['type' => 'datetime', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('roles', true);

        $this->db->table('roles')->insertBatch([
            ['role_name' => 'Super Admin', 'description' => 'Akses penuh sistem', 'created_at' => date('Y-m-d H:i:s')],
            ['role_name' => 'Event Organizer', 'description' => 'Mengelola acara yang menjadi tanggung jawabnya', 'created_at' => date('Y-m-d H:i:s')],
            ['role_name' => 'Ticket Officer', 'description' => 'Memvalidasi kode tiket dan mencatat check-in', 'created_at' => date('Y-m-d H:i:s')],
            ['role_name' => 'Customer', 'description' => 'Pemesan tiket', 'created_at' => date('Y-m-d H:i:s')],
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('roles', true);
    }
}
