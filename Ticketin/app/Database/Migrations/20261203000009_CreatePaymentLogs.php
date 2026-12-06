<?php

namespace Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentLogs extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'payment_id'        => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'gateway_event_id'  => ['type' => 'varchar', 'constraint' => 100, 'null' => true],
            'payload'           => ['type' => 'text', 'null' => true],
            'signature_valid'   => ['type' => 'tinyint', 'constraint' => 1, 'default' => 0],
            'processed_at'      => ['type' => 'datetime', 'null' => true],
            'created_at'        => ['type' => 'datetime', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('payment_id', 'payments', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('payment_logs', true);
    }

    public function down()
    {
        $this->forge->dropTable('payment_logs', true);
    }
}
