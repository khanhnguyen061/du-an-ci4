<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\RoomModel;
use App\Models\UserModel;

class Admin extends BaseController
{
    public function index()
    {
        $userModel    = new UserModel();
        $roomModel    = new RoomModel();
        $bookingModel = new BookingModel();

    $alertScript = (string) (session()->getFlashdata('alertScript') ?? '');
        if ($this->request->is('post')) {
            $action = $this->request->getPost('admin_action');
            if ($action === 'approve_booking') {
                $bookingId = $this->request->getPost('booking_id');
                if ($bookingId > 0) {
                    $bookingModel->update($bookingId, ['status' => 'approved']);
                    $alertScript = $this->swal('success', 'Thành công', 'Đã duyệt lịch đặt phòng!');
                }
            } elseif ($action === 'delete_booking') {
                $bookingId = $this->request->getPost('booking_id');
                if ($bookingId > 0) {
                    $bookingModel->delete($bookingId);
                    $alertScript = $this->swal('success', 'Đã xóa', 'Đã xóa lịch đặt phòng.');
                }
            } elseif ($action === 'delete_room') {
                $roomId = $this->request->getPost('room_id');
                if ($roomId > 0) {
                    $roomModel->delete($roomId);
                    $alertScript = $this->swal('success', 'Đã xóa', 'Đã xóa phòng họp.');
                }
            } elseif ($action === 'change_role') {
                $userId = $this->request->getPost('user_id');
                $role   = $this->request->getPost('role') ?? 'user';
                if ($userId > 0 && in_array($role, ['user', 'admin'], true)) {
                    $userModel->update($userId, ['role' => $role]);
                    $alertScript = $this->swal('success', 'Cập nhật', 'Đã đổi quyền tài khoản thành ' . $role . '.');
                }
            } elseif ($action === 'delete_user') {
                $userId = $this->request->getPost('user_id');
                if ($userId > 0) {
                    $userModel->delete($userId);
                    $alertScript = $this->swal('success', 'Đã xóa', 'Đã xóa tài khoản.');
                }
            }
        }

        // Lấy dữ liệu mới nhất sau khi xử lý POST
        $allUser = $userModel->findAll();
        $allRoom = $roomModel->findAll();

        $bookings = $bookingModel
            ->select('bookings.*, rooms.name as room_name, users.name as username')
            ->join('rooms', 'rooms.id = bookings.room_id', 'left')
            ->join('users', 'users.id = bookings.user_id', 'left')
            ->orderBy('bookings.id', 'DESC')
            ->findAll();

        $pendingCount = 0;
        foreach ($bookings as $bk) {
            if (($bk['status'] ?? '') === 'pending') {
                $pendingCount++;
            }
        }

        $data = [
            'allUser'      => $allUser,
            'allRoom'      => $allRoom,
            'rooms'        => $allRoom,
            'bookings'     => $bookings,
            'pendingCount' => $pendingCount,
            'alertScript'  => $alertScript,
        ];
        return view('templates/include/header').view('templates/main', $data);
    }
    private function swal(string $icon, string $title, string $text): string
    {
        $safeIcon  = addslashes($icon);
        $safeTitle = addslashes($title);
        $safeText  = addslashes($text);

        return "Swal.fire({ icon: '{$safeIcon}', title: '{$safeTitle}', text: '{$safeText}' });";
    }
    public function insertRoom(){  
            $alertScript = '';
            if($this->request->is('post')){
                $admin_action = $this->request->getPost('admin_action'); 
                if($admin_action == 'add_room'){
                    $name = $this->request->getPost('name');
                    $capacity = $this->request->getPost('capacity');
                    $location = $this->request->getPost('location');
                    $status = $this->request->getPost('status');
                    $data = [
                        'name' => $name,
                        'capacity' => $capacity,
                        'location' => $location,
                        'status' => $status,
                    ];
                    $roomModel   = new RoomModel();
                    if($roomModel->insert($data)){
                        $alertScript = "
                        Swal.fire({
                        icon: 'success',
                        title: 'Dang ky thanh cong',
                        text: 'Dang chuyen huong...',
                        showConfirmButton: false,
                        timer: 1500
                        })
                    ";
                    }
                    return redirect()->to(base_url('admin'))->with('alertScript',
                    "Swal.fire({ icon: 'success', title: 'Thêm phòng thành công', showConfirmButton: false, timer: 1500 });"
                    );
                }    
                
            }
            return view('templates/main');
        }
    public function editRoom(int $id = 0)
    {
        $roomModel   = new RoomModel();
        $id          = $id > 0 ? $id : (int) ($this->request->getGet('id') ?? 0);
        $room        = $roomModel->find($id);
        $alertScript = '';

        if ($id <= 0 || empty($room)) {
            return redirect()->to(base_url('admin'))->with(
                'alertScript',
                "Swal.fire({ icon: 'error', title: 'Lỗi', text: 'Không tìm thấy phòng họp!' });"
            );
        }

        if ($this->request->getMethod() === 'POST') {
            $action = (string) ($this->request->getPost('admin_action') ?? '');

            if ($action === '' || $action === 'edit_room') {
                $name     = trim((string) ($this->request->getPost('name') ?? ''));
                $capacity = (int) ($this->request->getPost('capacity') ?? 0);
                $location = trim((string) ($this->request->getPost('location') ?? ''));
                $status   = (string) ($this->request->getPost('status') ?? 'available');

                if ($name === '' || $capacity <= 0) {
                    $room        = array_merge($room, [
                        'name'     => $name,
                        'capacity' => $capacity,
                        'location' => $location,
                        'status'   => in_array($status, ['available', 'maintenance'], true) ? $status : 'available',
                    ]);
                    $alertScript = "Swal.fire({ icon: 'warning', title: 'Thiếu thông tin', text: 'Vui lòng nhập tên phòng và sức chứa hợp lệ!' });";
                } else {
                    $data = [
                        'name'     => $name,
                        'capacity' => $capacity,
                        'location' => $location,
                        'status'   => in_array($status, ['available', 'maintenance'], true) ? $status : 'available',
                    ];

                    $roomModel->update($id, $data);

                    return redirect()->to(base_url('admin'))->with(
                        'alertScript',
                        "Swal.fire({ icon: 'success', title: 'Thành công', text: 'Cập nhật phòng thành công!', showConfirmButton: false, timer: 1300 });"
                    );
                }
            }
        }

        return view('templates/editroom', [
            'id'          => $id,
            'room'        => $room,
            'alertScript' => $alertScript,
        ]);
    }
}
