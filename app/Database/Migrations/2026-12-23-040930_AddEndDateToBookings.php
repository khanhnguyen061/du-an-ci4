<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEndDateToBookings extends Migration
{
    public function up()
    {
        /** @var \CodeIgniter\Database\BaseConnection $db */
        $db = $this->db;

        $cols = [];
        foreach ($db->query('SHOW COLUMNS FROM `bookings`')->getResultArray() as $col) {
            $cols[$col['Field']] = strtolower((string) $col['Type']);
        }

        // 1. Đổi booking_date -> start_date (nếu chưa đổi)
        if (isset($cols['booking_date']) && !isset($cols['start_date'])) {
            $this->forge->modifyColumn('bookings', [
                'booking_date' => [
                    'name'  => 'start_date',
                    'type'  => 'DATE',
                    'null'  => true,
                    'after' => 'room_id',
                ],
            ]);
            $cols['start_date'] = 'date';
        }

        // 2. Thêm end_date nếu chưa có
        if (!isset($cols['end_date'])) {
            $this->forge->addColumn('bookings', [
                'end_date' => [
                    'type'  => 'DATE',
                    'null'  => true,
                    'after' => 'start_date',
                ],
            ]);
        }

        // 3. Backfill dữ liệu cũ từ start_time / end_time
        if (isset($cols['start_date'])) {
            $db->query(
                'UPDATE `bookings`
                 SET `start_date` = DATE(`start_time`)
                 WHERE `start_date` IS NULL'
            );
        }

        $db->query(
            'UPDATE `bookings`
             SET `end_date` = COALESCE(DATE(`end_time`), `start_date`)
             WHERE `end_date` IS NULL'
        );

        // 4. Siết NOT NULL
        $this->forge->modifyColumn('bookings', [
            'start_date' => [
                'type'  => 'DATE',
                'null'  => false,
                'after' => 'room_id',
            ],
            'end_date' => [
                'type'  => 'DATE',
                'null'  => false,
                'after' => 'start_date',
            ],
        ]);

        // 5. Tạo index mới trước
        if (!$this->indexExists($db, 'idx_room_daterange_time')) {
            $this->forge->addKey(
                ['room_id', 'start_date', 'end_date', 'start_time', 'end_time'],
                false,
                false,
                'idx_room_daterange_time'
            );
            $this->forge->processIndexes('bookings');
        }

        // 6. Chuyển FK (nếu đang bám vào idx_room_date_time) rồi drop index cũ
        $this->replaceIndexWithFkGuard($db, 'idx_room_date_time', 'idx_room_daterange_time');
    }

    public function down()
    {
        /** @var \CodeIgniter\Database\BaseConnection $db */
        $db = $this->db;

        if (!$this->indexExists($db, 'idx_room_date_time')) {
            $this->forge->addKey(
                ['room_id', 'booking_date', 'start_time', 'end_time'],
                false,
                false,
                'idx_room_date_time'
            );
            $this->forge->processIndexes('bookings');
        }

        $this->replaceIndexWithFkGuard($db, 'idx_room_daterange_time', 'idx_room_date_time');

        $cols = [];
        foreach ($db->query('SHOW COLUMNS FROM `bookings`')->getResultArray() as $col) {
            $cols[$col['Field']] = true;
        }

        if (isset($cols['end_date'])) {
            $this->forge->dropColumn('bookings', 'end_date');
        }

        if (isset($cols['start_date'])) {
            $this->forge->modifyColumn('bookings', [
                'start_date' => [
                    'name'  => 'booking_date',
                    'type'  => 'DATE',
                    'null'  => false,
                    'after' => 'room_id',
                ],
            ]);
        }
    }

    private function indexExists($db, string $indexName): bool
    {
        $rows = $db->query('SHOW INDEX FROM `bookings`')->getResultArray();
        foreach ($rows as $row) {
            if (($row['Key_name'] ?? '') === $indexName) {
                return true;
            }
        }
        return false;
    }

    private function replaceIndexWithFkGuard($db, string $oldIndex, string $newIndex): void
    {
        if (!$this->indexExists($db, $oldIndex)) {
            return;
        }

        // Lấy danh sách cột của index cũ để biết FK nào có thể phụ thuộc
        $oldCols = [];
        foreach ($db->query('SHOW INDEX FROM `bookings`')->getResultArray() as $row) {
            if (($row['Key_name'] ?? '') === $oldIndex) {
                $oldCols[] = $row['Column_name'];
            }
        }

        $dbName = $db->getDatabase();
        $fks = $db->query(
            'SELECT
                kcu.CONSTRAINT_NAME,
                kcu.COLUMN_NAME,
                kcu.REFERENCED_TABLE_NAME,
                kcu.REFERENCED_COLUMN_NAME,
                rc.UPDATE_RULE,
                rc.DELETE_RULE
             FROM information_schema.KEY_COLUMN_USAGE kcu
             LEFT JOIN information_schema.REFERENTIAL_CONSTRAINTS rc
               ON rc.CONSTRAINT_SCHEMA = kcu.CONSTRAINT_SCHEMA
              AND rc.CONSTRAINT_NAME = kcu.CONSTRAINT_NAME
             WHERE kcu.TABLE_SCHEMA = ?
               AND kcu.TABLE_NAME = ?
               AND kcu.REFERENCED_TABLE_NAME IS NOT NULL',
            [$dbName, 'bookings']
        )->getResultArray();

        $toRestore = [];
        foreach ($fks as $fk) {
            if (in_array($fk['COLUMN_NAME'], $oldCols, true)) {
                $toRestore[] = $fk;
                $db->query("ALTER TABLE `bookings` DROP FOREIGN KEY `{$fk['CONSTRAINT_NAME']}`");
            }
        }

        $db->query("ALTER TABLE `bookings` DROP INDEX `{$oldIndex}`");

        foreach ($toRestore as $fk) {
            $onUpdate = !empty($fk['UPDATE_RULE']) ? ' ON UPDATE ' . $fk['UPDATE_RULE'] : '';
            $onDelete = !empty($fk['DELETE_RULE']) ? ' ON DELETE ' . $fk['DELETE_RULE'] : '';
            $db->query(
                "ALTER TABLE `bookings`
                 ADD CONSTRAINT `{$fk['CONSTRAINT_NAME']}`
                 FOREIGN KEY (`{$fk['COLUMN_NAME']}`)
                 REFERENCES `{$fk['REFERENCED_TABLE_NAME']}` (`{$fk['REFERENCED_COLUMN_NAME']}`)
                 {$onUpdate}{$onDelete}"
            );
        }
    }
}