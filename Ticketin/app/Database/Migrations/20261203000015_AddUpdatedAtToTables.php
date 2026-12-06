<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUpdatedAtToTables extends Migration
{
    public function up()
    {
        $tables = [
            'booking_items',
            'check_ins',
            'payment_logs',
            'event_officers',
            'activity_logs',
            'payments',
        ];

        foreach ($tables as $table) {
            if (!$this->db->tableExists($table)) {
                continue;
            }

            $fields = $this->db->getFieldData($table);
            $fieldNames = array_column($fields, 'name');

            if (!in_array('updated_at', $fieldNames, true)) {
                $this->forge->addColumn($table, [
                    'updated_at' => ['type' => 'datetime', 'null' => true],
                ]);
            }
        }
    }

    public function down()
    {
        $tables = [
            'booking_items',
            'check_ins',
            'payment_logs',
            'event_officers',
            'activity_logs',
            'payments',
        ];

        foreach ($tables as $table) {
            if (!$this->db->tableExists($table)) {
                continue;
            }

            $fields = $this->db->getFieldData($table);
            $fieldNames = array_column($fields, 'name');

            if (in_array('updated_at', $fieldNames, true)) {
                $this->forge->dropColumn($table, 'updated_at');
            }
        }
    }
}
