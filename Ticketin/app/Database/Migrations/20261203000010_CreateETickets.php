<?php

namespace Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateETickets extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'booking_item_id'=> ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'ticket_code'    => ['type' => 'varchar', 'constraint' => 50, 'unique' => true],
            'attendee_name'  => ['type' => 'varchar', 'constraint' => 100],
            'attendee_email' => ['type' => 'varchar', 'constraint' => 150],
            'qr_token'       => ['type' => 'varchar', 'constraint' => 255, 'unique' => true],
            'status'         => ['type' => 'enum', 'constraint' => ['Valid', 'Used', 'Cancelled'], 'default' => 'Valid'],
            'issued_at'      => ['type' => 'datetime', 'null' => true],
            'created_at'     => ['type' => 'datetime', 'null' => true],
            'updated_at'     => ['type' => 'datetime', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('booking_item_id', 'booking_items', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('e_tickets', true);
    }

    public function down()
    {
        $this->forge->dropTable('e_tickets', true);
    }
}
