<?php

namespace App\Database\Migrations;
use CodeIgniter\Database\RawSql;
use CodeIgniter\Database\Migration;

class CreateBookingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'room_id' => [
                'type' => 'INT',
                'unsigned' => true,
                
            ],
            'user_id' => [
                'type' => 'INT',              
                'unsigned' => true,

            ],
            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],
            'start_time' => [
                'type' => 'DATETIME',
                'null' => false
            ],
            'end_time' => [
                'type' => 'DATETIME',
                'null' => false
            ],
            'status' => [
                'type' => 'enum',
                'constraint' => ['pending', 'approved', 'cancelled'],
                'default'    => 'pending',
                'null' => true
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
                'null' => true
            ]
        ]);
        $this->forge->addKey('id',true);
        $this->forge->addForeignKey('room_id', 'rooms', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('bookings');

    }

    public function down()
    {
        $this->forge->dropTable('bookings');
    }
}
