<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAttendeeToBookingItems extends Migration
{
    public function up()
    {
        $this->forge->addColumn('booking_items', [
            'attendee_name' => [
                'type'       => 'varchar',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'subtotal',
            ],
            'attendee_email' => [
                'type'       => 'varchar',
                'constraint' => 150,
                'null'       => true,
                'after'      => 'attendee_name',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('booking_items', ['attendee_name', 'attendee_email']);
    }
}
