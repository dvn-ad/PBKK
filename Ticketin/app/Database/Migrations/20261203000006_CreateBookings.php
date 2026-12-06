<?php

namespace Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBookings extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'booking_code'  => ['type' => 'varchar', 'constraint' => 20, 'unique' => true],
            'user_id'       => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'event_id'      => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'booking_date'  => ['type' => 'datetime'],
            'subtotal'      => ['type' => 'decimal', 'constraint' => '15,2'],
            'admin_fee'     => ['type' => 'decimal', 'constraint' => '15,2', 'default' => 0],
            'discount'      => ['type' => 'decimal', 'constraint' => '15,2', 'default' => 0],
            'total_amount'  => ['type' => 'decimal', 'constraint' => '15,2'],
            'status'        => ['type' => 'enum', 'constraint' => ['Pending', 'Paid', 'Expired', 'Cancelled', 'Refunded'], 'default' => 'Pending'],
            'expired_at'    => ['type' => 'datetime', 'null' => true],
            'created_at'    => ['type' => 'datetime', 'null' => true],
            'updated_at'    => ['type' => 'datetime', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('bookings', true);
    }

    public function down()
    {
        $this->forge->dropTable('bookings', true);
    }
}
