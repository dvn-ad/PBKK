<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RolesSeeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('roles')->countAllResults() > 0) {
            return;
        }

        $this->db->table('roles')->insertBatch([
            ['role_name' => 'Super Admin', 'description' => 'Akses penuh sistem', 'created_at' => date('Y-m-d H:i:s')],
            ['role_name' => 'Event Organizer', 'description' => 'Mengelola acara yang menjadi tanggung jawabnya', 'created_at' => date('Y-m-d H:i:s')],
            ['role_name' => 'Ticket Officer', 'description' => 'Memvalidasi kode tiket dan mencatat check-in', 'created_at' => date('Y-m-d H:i:s')],
            ['role_name' => 'Customer', 'description' => 'Pemesan tiket', 'created_at' => date('Y-m-d H:i:s')],
        ]);
    }
}
