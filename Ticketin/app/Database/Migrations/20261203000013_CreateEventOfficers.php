<?php

namespace Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEventOfficers extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'event_id'    => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'officer_id'  => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'assigned_at' => ['type' => 'datetime', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('officer_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('event_officers', true);
    }

    public function down()
    {
        $this->forge->dropTable('event_officers', true);
    }
}
