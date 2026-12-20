<?php

namespace App\Models;
use CodeIgniter\Model;
class BookingModel extends Model
{
    protected $table = 'bookings';
    protected $primaryKey = 'id';
    protected $allowedFields = ['room_id', 'user_id', 'start_time', 'end_time', 'status'];

    protected $userTimestamps = true;
    protected $createdField = 'created_at';
}