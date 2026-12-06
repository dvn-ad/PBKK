<?php

namespace Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTicketCategories extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'event_id'       => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'ticket_name'    => ['type' => 'varchar', 'constraint' => 100],
            'price'          => ['type' => 'decimal', 'constraint' => '15,2'],
            'quota'          => ['type' => 'int', 'constraint' => 11],
            'reserved_qty'   => ['type' => 'int', 'constraint' => 11, 'default' => 0],
            'sold_qty'       => ['type' => 'int', 'constraint' => 11, 'default' => 0],
            'max_per_order'  => ['type' => 'int', 'constraint' => 11, 'default' => 10],
            'sale_start'     => ['type' => 'datetime', 'null' => true],
            'sale_end'       => ['type' => 'datetime', 'null' => true],
            'status'         => ['type' => 'enum', 'constraint' => ['active', 'inactive'], 'default' => 'active'],
            'created_at'     => ['type' => 'datetime', 'null' => true],
            'updated_at'     => ['type' => 'datetime', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('ticket_categories', true);
    }

    public function down()
    {
        $this->forge->dropTable('ticket_categories', true);
    }
}
