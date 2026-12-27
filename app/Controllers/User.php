<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\RoomModel;
use App\Models\UserModel;


class User extends BaseController{
    private function currentUserId(): int
    {
        return (int) (session()->get('user_id') ?? 0);
    }
    public function index(){
        $alertScript = session()->getFlashdata('alertScript') ?? '';
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return redirect()->to(base_url('login'));
        }

        $bookingModel = new BookingModel();
        $bookings     = $bookingModel
            ->select('bookings.*, rooms.name AS room_name, rooms.location')
            ->join('rooms', 'rooms.id = bookings.room_id', 'left')
            ->where('bookings.user_id', $userId)
            ->orderBy('bookings.start_time', 'DESC')
            ->findAll();

        return view('templates/khachhang', [
            'bookings'    => $bookings,
            'alertScript' => $alertScript,
        ]);
    }
    public function insertBookings(){
        $roomModel     = new RoomModel();
        $bookingModel  = new BookingModel();
        $currentUserId = (int) (session()->get('user_id') ?? 0);

        $allRooms       = $roomModel->findAll();
        $selectedRoomId = 0;
        $title          = '';
        $startDate      = date('Y-m-d');
        $endDate        = date('Y-m-d');
        $startTime      = '';
        $endTime        = '';
        $alertScript    = '';

        if ($this->request->is('post') && $this->request->getPost('user_action') === 'add_booking') {
            $roomId         = (int) $this->request->getPost('room_id');
            $selectedRoomId = $roomId;
            $title          = $this->request->getPost('title');
            $startDate      = trim((string) $this->request->getPost('start_date'));
            $endDate        = trim((string) $this->request->getPost('end_date'));
            $startTime      = trim((string) $this->request->getPost('start_time'));
            $endTime        = trim((string) $this->request->getPost('end_time'));

            $startTimeNorm = strlen($startTime) === 5 ? $startTime . ':00' : $startTime;
            $endTimeNorm   = strlen($endTime) === 5 ? $endTime . ':00' : $endTime;

            $startDt = \DateTime::createFromFormat('Y-m-d H:i:s', $startDate . ' ' . $startTimeNorm);
            $endDt   = \DateTime::createFromFormat('Y-m-d H:i:s', $endDate . ' ' . $endTimeNorm);

            $validStart = $startDt && $startDt->format('Y-m-d H:i:s') === ($startDate . ' ' . $startTimeNorm);
            $validEnd   = $endDt && $endDt->format('Y-m-d H:i:s') === ($endDate . ' ' . $endTimeNorm);

            if ($currentUserId <= 0) {
                return redirect()->to(base_url('login'));
            }

            if ($roomId <= 0 || $title === '' || !$validStart || !$validEnd) {
                $alertScript = "
                    Swal.fire({
                        icon: 'warning',
                        title: 'Thiếu thông tin',
                        text: 'Vui lòng nhập đầy đủ thông tin, ngày và giờ hợp lệ!'
                    });
                ";
            } elseif ($endDt <= $startDt) {
                $alertScript = "
                    Swal.fire({
                        icon: 'warning',
                        title: 'Thời gian không hợp lệ',
                        text: 'Thời gian kết thúc phải lớn hơn thời gian bắt đầu!'
                    });
                ";
            } elseif (($endDt->getTimestamp() - $startDt->getTimestamp()) < 3600) {
                $alertScript = "
                    Swal.fire({
                        icon: 'error',
                        title: 'Không đặt được phòng',
                        text: 'Giờ đặt phải tối thiểu 1 giờ!'
                    });
                ";
            } else {
                $room = $roomModel->find($roomId);
                if (empty($room) || ($room['status'] ?? '') !== 'available') {
                    $alertScript = "
                        Swal.fire({
                            icon: 'error',
                            title: 'Phòng không khả dụng',
                            text: 'Phòng không tồn tại hoặc đang bảo trì!'
                        });
                    ";
                } else {
                    $startSql = $startDt->format('Y-m-d H:i:s');
                    $endSql   = $endDt->format('Y-m-d H:i:s');

                    $conflict = $bookingModel
                        ->select('id')
                        ->where('room_id', $roomId)
                        ->whereIn('status', ['pending', 'approved'])
                        ->groupStart()
                            ->where('start_date <=', $endDate)
                            ->where('end_date >=', $startDate)
                        ->groupEnd()
                        ->where('start_time <', $endSql)
                        ->where('end_time >', $startSql)
                        ->first();

                    if (!empty($conflict)) {
                        $alertScript = "
                            Swal.fire({
                                icon: 'error',
                                title: 'Trùng lịch đặt phòng',
                                text: 'Khoảng ngày/giờ từ {$startSql} đến {$endSql} đã bị trùng lịch, vui lòng chọn lại!'
                            });
                        ";
                    } else {
                        $inserted = $bookingModel->insert([
                            'room_id'    => $roomId,
                            'start_date' => $startDate,
                            'end_date'   => $endDate,
                            'user_id'    => $currentUserId,
                            'title'      => $title,
                            'start_time' => $startSql,
                            'end_time'   => $endSql,
                            'status'     => 'pending',
                        ]);

                        if ($inserted === false) {
                            $errText = addslashes(implode(' | ', $bookingModel->errors() ?: ['Không thể lưu lịch đặt phòng.']));
                            $alertScript = "
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Lưu thất bại',
                                    text: '{$errText}'
                                });
                            ";
                        } else {
                            $alertScript = "
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Đặt phòng thành công!',
                                    text: 'Lịch đặt của bạn đang chờ quản trị viên duyệt.',
                                    showConfirmButton: false,
                                    timer: 1400
                                });
                            ";
                            $title     = '';
                            $startTime = '';
                            $endTime   = '';
                        }
                    }
                }
            }
        }

        return view('templates/khachhangbooking', [
            'allRooms'       => $allRooms,
            'selectedRoomId' => $selectedRoomId,
            'title'          => $title,
            'startDate'      => $startDate,
            'endDate'        => $endDate,
            'startTime'      => $startTime,
            'endTime'        => $endTime,
            'alertScript'    => $alertScript,
        ]);
    }
    public function deleteBooking()
    {
        $bookingId    = (int) ($this->request->getPost('booking_id') ?? 0);
        $bookingModel = new BookingModel();
        $userId = $this->currentUserId();
        if ($userId <= 0) {
            return redirect()->to(base_url('login'));
        }
        
        $booking      = $bookingModel->where('id', $bookingId)->where('user_id', $userId)->first();

        if ($bookingId <= 0 || empty($booking)) {
            return redirect()->to(base_url('user'))->with(
                'alertScript',
                "Swal.fire({ icon: 'error', title: 'Lỗi', text: 'Không tìm thấy lịch đặt của bạn để xóa.' });"
            );
        }

        $bookingModel->where('id', $bookingId)->where('user_id', $userId)->delete();

        return redirect()->to(base_url('user'))->with(
            'alertScript',
            "Swal.fire({ icon: 'success', title: 'Đã xóa!', text: 'Đã xóa lịch đặt phòng.', showConfirmButton: false, timer: 1300 });"
        );
    }
    public function danhsachPhong(){
        $roomModel    = new RoomModel(); 
        $allRooms = $roomModel->findAll();
        return view('templates/listroom', [
            'allRooms'        => $allRooms,
        ]);
    }
    public function editBooking(int $id = 0)
    {
        
    }
}   