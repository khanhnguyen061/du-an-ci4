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
        $roomModel    = new RoomModel();
        $bookingModel = new BookingModel();
        $currentUserId = session()->get('user_id');  
        $allRooms = $roomModel->findAll();   
        $selectedRoomId = 0;
        $title          = '';
        $startRaw       = '';
        $endRaw         = '';
        $alertScript    = '';   
        if ($this->request->is('post')) {
            if($this->request->getPost('user_action') == 'add_booking'){
                $roomId = $this->request->getPost('room_id');
                $selectedRoomId = $roomId;
                $title = $this->request->getPost('title');
                $startRaw = $this->request->getPost('start_time');
                $endRaw = $this->request->getPost('end_time');

                $startTs = strtotime($startRaw);
                $endTs = strtotime($endRaw);
                $checkTime = $endTs - $startTs; 

                if ($roomId <= 0 || $title === '' || !$startTs || !$endTs) {
                    $alertScript = "
                        Swal.fire({
                            icon: 'warning',
                            title: 'Thiếu thông tin',
                            text: 'Vui lòng nhập đầy đủ thông tin và thời gian hợp lệ!'
                        });
                    ";
                } elseif ($endTs <= $startTs) {
                    $alertScript = "
                        Swal.fire({
                            icon: 'warning',
                            title: 'Thời gian không hợp lệ',
                            text: 'Thời gian kết thúc phải lớn hơn thời gian bắt đầu!'
                        });
                    ";
                } elseif($checkTime < 3600) {
                        $alertScript = "
                            Swal.fire({
                                icon: 'error',
                                title: 'Không đặt được phòng',
                                text: 'Giờ đặt phải hơn 1h'
                            });
                        ";}
                else {
                    $room = $roomModel->where('id', $roomId)->first();
                    if (empty($room) || $room['status'] !== 'available') {
                        $alertScript = "
                            Swal.fire({
                                icon: 'error',
                                title: 'Phòng không khả dụng',
                                text: 'Phòng không tồn tại hoặc đang bảo trì!'
                            });
                        ";
                    } else {
                        $startSql = date('Y-m-d H:i:s', $startTs);
                        $endSql = date('Y-m-d H:i:s', $endTs);

                        $conflict = $bookingModel
                            ->select('id')
                            ->where('room_id', $roomId)
                            ->where('status !=', 'cancelled')
                            ->where('start_time <', $endSql)
                            ->where('end_time >', $startSql)
                            ->first();

                        if (!empty($conflict)) {
                            $alertScript = "
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Trùng lịch đặt phòng',
                                    text: 'Khung giờ này đã bị trùng lịch, vui lòng chọn giờ hoặc phòng khác!'
                                });
                            ";
                        } else {
                            $bookingModel->insert([
                                'room_id' => $roomId,
                                'user_id' => $currentUserId,
                                'title' => $title,
                                'start_time' => $startSql,
                                'end_time' => $endSql,
                                'status' => 'pending',
                            ]);
                            $alertScript = "
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Đặt phòng thành công!',
                                    text: 'Lịch đặt của bạn đang chờ quản trị viên duyệt.',
                                    showConfirmButton: false,
                                    timer: 1400
                                })
                            ";
                        }
                    }
                }
            }
        }
        return view('templates/khachhangbooking', [
            'allRooms'        => $allRooms,
            'selectedRoomId' => $selectedRoomId,
            'title'          => $title,
            'startRaw'       => $startRaw,
            'endRaw'         => $endRaw,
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