<?php

namespace Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEvents extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'organizer_id'  => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'category_id'   => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'event_name'    => ['type' => 'varchar', 'constraint' => 200],
            'slug'          => ['type' => 'varchar', 'constraint' => 200, 'unique' => true],
            'description'   => ['type' => 'text', 'null' => true],
            'poster'        => ['type' => 'varchar', 'constraint' => 255, 'null' => true],
            'event_date'    => ['type' => 'date'],
            'start_time'    => ['type' => 'time'],
            'end_time'      => ['type' => 'time', 'null' => true],
            'venue'         => ['type' => 'varchar', 'constraint' => 200],
            'address'       => ['type' => 'text', 'null' => true],
            'status'        => ['type' => 'enum', 'constraint' => ['draft', 'published', 'archived'], 'default' => 'draft'],
            'created_at'    => ['type' => 'datetime', 'null' => true],
            'updated_at'    => ['type' => 'datetime', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('organizer_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('category_id', 'event_categories', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('events', true);
    }

    public function down()
    {
        $this->forge->dropTable('events', true);
    }
}
