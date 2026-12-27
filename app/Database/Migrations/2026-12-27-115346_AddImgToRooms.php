<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddImgToRooms extends Migration
{
    public function up()
    {
        $this->forge->addColumn('rooms', [
            'img' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'default'    => null,
                'after'      => 'status',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('rooms', 'img');
    }
}
