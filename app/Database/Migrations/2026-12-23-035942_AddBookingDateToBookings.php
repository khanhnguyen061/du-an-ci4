<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBookingDateToBookings extends Migration
{
    public function up()
{
    /** @var \CodeIgniter\Database\BaseConnection $db */
    $db = $this->db;

    // 1. Chỉ thêm cột nếu chưa có
    $cols = [];
    foreach ($db->query('SHOW COLUMNS FROM `bookings`')->getResultArray() as $col) {
        $cols[$col['Field']] = strtolower((string) $col['Type']);
    }

    if (!isset($cols['booking_date'])) {
        $this->forge->addColumn('bookings', [
            'booking_date' => [
                'type'  => 'DATE',
                'null'  => true,
                'after' => 'room_id',
            ],
        ]);
    }

    // 2. Backfill ngày từ start_time (datetime) cho các dòng đang NULL
    if (isset($cols['start_time']) && str_contains($cols['start_time'], 'datetime')) {
        $db->query(
            'UPDATE `bookings`
             SET `booking_date` = DATE(`start_time`)
             WHERE `booking_date` IS NULL'
        );
    }

    // 3. Siết NOT NULL (chỉ chạy khi không còn dòng NULL)
    $this->forge->modifyColumn('bookings', [
        'booking_date' => [
            'type'  => 'DATE',
            'null'  => false,
            'after' => 'room_id',
        ],
    ]);

    // 4. Tạo index nếu chưa tồn tại
    $hasIndex = $db->query("SHOW INDEX FROM `bookings` WHERE Key_name = 'idx_room_date_time'")->getNumRows() > 0;
    if (!$hasIndex) {
        $this->forge->addKey(['room_id', 'booking_date', 'start_time', 'end_time'], false, false, 'idx_room_date_time');
        $this->forge->processIndexes('bookings');
    }
}
    public function down()
    {
        //
    }
}
