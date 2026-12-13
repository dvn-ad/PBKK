<?php

namespace Database\Migrations;

use CodeIgniter\Database\Migration;

class DropQrTokenFromETickets extends Migration
{
    public function up()
    {
        if ($this->db->fieldExists('qr_token', 'e_tickets')) {
            $this->forge->dropColumn('e_tickets', 'qr_token');
        }
    }

    public function down()
    {
        if (!$this->db->fieldExists('qr_token', 'e_tickets')) {
            $this->forge->addColumn('e_tickets', [
                'qr_token' => [
                    'type'       => 'varchar',
                    'constraint' => 255,
                    'unique'     => true,
                    'null'       => true,
                ],
            ]);
        }
    }
}
