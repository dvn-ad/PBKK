<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUniqueIndexToCheckIns extends Migration
{
    public function up()
    {
        // Satu tiket hanya boleh memiliki satu baris check-in.
        $this->db->query('ALTER TABLE `check_ins` ADD UNIQUE INDEX `check_ins_e_ticket_id_unique` (`e_ticket_id`)');
    }

    public function down()
    {
        $this->db->query('ALTER TABLE `check_ins` DROP INDEX `check_ins_e_ticket_id_unique`');
    }
}
