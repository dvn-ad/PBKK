<?php

namespace Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePayments extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'booking_id'        => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'payment_reference' => ['type' => 'varchar', 'constraint' => 100, 'unique' => true],
            'payment_method'    => ['type' => 'varchar', 'constraint' => 50],
            'amount'            => ['type' => 'decimal', 'constraint' => '15,2'],
            'payment_status'    => ['type' => 'enum', 'constraint' => ['Pending', 'Paid', 'Failed', 'Expired', 'Refunded'], 'default' => 'Pending'],
            'paid_at'           => ['type' => 'datetime', 'null' => true],
            'created_at'        => ['type' => 'datetime', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('payments', true);
    }

    public function down()
    {
        $this->forge->dropTable('payments', true);
    }
}
