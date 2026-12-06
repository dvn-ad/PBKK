<?php

namespace Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBookingItems extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                   => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'booking_id'           => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'ticket_category_id'   => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'quantity'             => ['type' => 'int', 'constraint' => 11],
            'unit_price'           => ['type' => 'decimal', 'constraint' => '15,2'],
            'subtotal'             => ['type' => 'decimal', 'constraint' => '15,2'],
            'created_at'           => ['type' => 'datetime', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('ticket_category_id', 'ticket_categories', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('booking_items', true);
    }

    public function down()
    {
        $this->forge->dropTable('booking_items', true);
    }
}
