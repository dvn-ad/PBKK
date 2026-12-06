<?php

namespace Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDeletedAtToSoftDeleteTables extends Migration
{
    public function up()
    {
        $tables = [
            'users',
            'event_categories',
            'events',
            'ticket_categories',
            'bookings',
            'payments',
            'e_tickets',
        ];

        foreach ($tables as $table) {
            if (!$this->db->tableExists($table)) {
                continue;
            }

            $fields = $this->db->getFieldData($table);
            $fieldNames = array_column($fields, 'name');

            if (!in_array('deleted_at', $fieldNames, true)) {
                $this->forge->addColumn($table, [
                    'deleted_at' => ['type' => 'datetime', 'null' => true],
                ]);
            }
        }
    }

    public function down()
    {
        $tables = [
            'users',
            'event_categories',
            'events',
            'ticket_categories',
            'bookings',
            'payments',
            'e_tickets',
        ];

        foreach ($tables as $table) {
            if (!$this->db->tableExists($table)) {
                continue;
            }

            $fields = $this->db->getFieldData($table);
            $fieldNames = array_column($fields, 'name');

            if (in_array('deleted_at', $fieldNames, true)) {
                $this->forge->dropColumn($table, 'deleted_at');
            }
        }
    }
}
