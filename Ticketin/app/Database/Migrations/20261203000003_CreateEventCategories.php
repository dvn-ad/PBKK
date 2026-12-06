<?php

namespace Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEventCategories extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'category_name' => ['type' => 'varchar', 'constraint' => 100],
            'description'   => ['type' => 'text', 'null' => true],
            'created_at'    => ['type' => 'datetime', 'null' => true],
            'updated_at'    => ['type' => 'datetime', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('event_categories', true);
    }

    public function down()
    {
        $this->forge->dropTable('event_categories', true);
    }
}
