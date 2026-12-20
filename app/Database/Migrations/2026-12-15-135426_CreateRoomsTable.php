<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRoomsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment'=> true
            ],
            'name' => [
                'type' => 'NVARCHAR',
                'constraint' => 100,
                'null' => true
            ],
            'capacity' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => true
            ],
            'location' => [
                'type' => 'NVARCHAR',
                'constraint' => 200,
                'null' => true
            ],
            'status' => [
                'type' => 'enum',
                'constraint' => ['maintenance', 'available'],
                'default' => 'available',
                'null' => false
            ]
        ]);
        $this->forge->addKey('id',true);
        $this->forge->createTable('rooms');
    }

    public function down()
    {
        $this->forge->dropTable('rooms');
    }
}
