<?php

namespace Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCheckIns extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'e_ticket_id' => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'officer_id'  => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'checkin_time'=> ['type' => 'datetime', 'null' => true],
            'status'      => ['type' => 'varchar', 'constraint' => 20, 'default' => 'checked_in'],
            'created_at'  => ['type' => 'datetime', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('e_ticket_id', 'e_tickets', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('officer_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('check_ins', true);
    }

    public function down()
    {
        $this->forge->dropTable('check_ins', true);
    }
}
