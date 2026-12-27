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
                $bookingId = (int) $this->request->getPost('booking_id');
                if ($bookingId > 0) {
                    $bookingModel->update($bookingId, ['status' => 'approved']);
                    $alertScript = $this->swal('success', 'Thành công', 'Đã duyệt lịch đặt phòng!');
                }
            } elseif ($action === 'delete_booking') {
                $bookingId = (int) $this->request->getPost('booking_id');
                if ($bookingId > 0) {
                    $bookingModel->delete($bookingId);
                    $alertScript = $this->swal('success', 'Đã xóa', 'Đã xóa lịch đặt phòng.');
                }
            } elseif ($action === 'delete_room') {
                $roomId = (int) $this->request->getPost('room_id');
                if ($roomId > 0) {
                    $room = $roomModel->find($roomId);
                    if ($roomModel->delete($roomId)) {
                        $this->deleteRoomImage($room['img'] ?? null);
                        $alertScript = $this->swal('success', 'Đã xóa', 'Đã xóa phòng họp.');
                    }
                }
            } elseif ($action === 'change_role') {
                $userId = (int) $this->request->getPost('user_id');
                $role   = (string) ($this->request->getPost('role') ?? 'user');
                if ($userId > 0 && in_array($role, ['user', 'admin'], true)) {
                    $userModel->update($userId, ['role' => $role]);
                    $alertScript = $this->swal('success', 'Cập nhật', 'Đã đổi quyền tài khoản thành ' . $role . '.');
                }
            } elseif ($action === 'delete_user') {
                $userId = (int) $this->request->getPost('user_id');
                if ($userId > 0) {
                    $userModel->delete($userId);
                    $alertScript = $this->swal('success', 'Đã xóa', 'Đã xóa tài khoản.');
                }
            }

            return redirect()->to(current_url())->with('alertScript', $alertScript);
        }

        // Lấy dữ liệu mới nhất sau khi xử lý POST
        $allUser = $userModel
            ->orderBy('id', 'DESC')
            ->paginate(5, 'users'); // 5 tài khoản/trang, nhóm riêng 'users'

        $userPager = $userModel->pager;
        $allRoom   = $roomModel->findAll();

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
            'userPager'    => $userPager,
            'allRoom'      => $allRoom,
            'rooms'        => $allRoom,
            'bookings'     => $bookings,
            'pendingCount' => $pendingCount,
            'alertScript'  => $alertScript,
        ];

        return view('templates/include/header') . view('templates/main', $data);
    }

    private function swal(string $icon, string $title, string $text): string
    {
        $safeIcon  = addslashes($icon);
        $safeTitle = addslashes($title);
        $safeText  = addslashes($text);

        return "Swal.fire({ icon: '{$safeIcon}', title: '{$safeTitle}', text: '{$safeText}' });";
    }

    private function handleRoomImageUpload(?string &$errorMessage = null): ?string
    {
        $file = $this->request->getFile('room_image');
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $valid = $this->validate([
            'room_image' => [
                'rules'  => 'uploaded[room_image]|max_size[room_image,2048]|ext_in[room_image,jpg,jpeg,png,webp]|mime_in[room_image,image/jpg,image/jpeg,image/png,image/webp]',
                'errors' => [
                    'uploaded' => 'Không nhận được file ảnh.',
                    'max_size' => 'Ảnh phòng tối đa 2MB.',
                    'ext_in'   => 'Chỉ chấp nhận đuôi JPG, JPEG, PNG, WEBP.',
                    'mime_in'  => 'Định dạng ảnh không hợp lệ.',
                ],
            ],
        ]);

        if (! $valid) {
            $errors       = $this->validator->getErrors();
            $errorMessage = reset($errors) ?: 'Ảnh tải lên không hợp lệ.';
            return false ? null : null;
        }

        if (! $file->isValid() || $file->hasMoved()) {
            $errorMessage = 'File ảnh không hợp lệ hoặc đã được di chuyển.';
            return null;
        }

        $targetDir = FCPATH . 'uploads/rooms';
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $newName = $file->getRandomName();
        $file->move($targetDir, $newName);

        return 'uploads/rooms/' . $newName;
    }

    private function deleteRoomImage(?string $imgPath): void
    {
        if (! is_string($imgPath) || $imgPath === '') {
            return;
        }

        $normalized = ltrim(str_replace('\\', '/', $imgPath), '/');
        if (! str_starts_with($normalized, 'uploads/rooms/')) {
            return;
        }

        $fullPath = FCPATH . $normalized;
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    public function insertRoom()
    {
        if ($this->request->is('post')) {
            $adminAction = $this->request->getPost('admin_action');
            if ($adminAction === 'add_room') {
                $name     = trim((string) $this->request->getPost('name'));
                $capacity = (int) $this->request->getPost('capacity');
                $location = trim((string) $this->request->getPost('location'));
                $status   = (string) $this->request->getPost('status');

                $data = [
                    'name'     => $name,
                    'capacity' => $capacity,
                    'location' => $location,
                    'status'   => in_array($status, ['available', 'maintenance'], true) ? $status : 'available',
                ];

                $uploadError = null;
                $file        = $this->request->getFile('room_image');
                if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
                    $uploadedPath = $this->handleRoomImageUpload($uploadError);
                    if ($uploadError !== null) {
                        return redirect()->to(base_url('admin'))->withInput()->with(
                            'alertScript',
                            $this->swal('error', 'Lỗi ảnh', $uploadError)
                        );
                    }
                    if ($uploadedPath !== null) {
                        $data['img'] = $uploadedPath;
                    }
                }

                $roomModel = new RoomModel();
                if ($roomModel->insert($data)) {
                    return redirect()->to(base_url('admin'))->with(
                        'alertScript',
                        "Swal.fire({ icon: 'success', title: 'Thêm phòng thành công', showConfirmButton: false, timer: 1500 });"
                    );
                }

                if (! empty($data['img'])) {
                    $this->deleteRoomImage($data['img']);
                }

                return redirect()->to(base_url('admin'))->withInput()->with(
                    'alertScript',
                    $this->swal('error', 'Thất bại', 'Không thể thêm phòng họp.')
                );
            }
        }

        return redirect()->to(base_url('admin'));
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

                    $oldImg      = $room['img'] ?? null;
                    $uploadError = null;
                    $file        = $this->request->getFile('room_image');

                    if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
                        $uploadedPath = $this->handleRoomImageUpload($uploadError);
                        if ($uploadError !== null) {
                            $room        = array_merge($room, $data);
                            $alertScript = $this->swal('error', 'Lỗi ảnh', $uploadError);
                        } elseif ($uploadedPath !== null) {
                            $data['img'] = $uploadedPath;
                        }
                    }

                    if ($alertScript === '') {
                        $roomModel->update($id, $data);
                        if (! empty($data['img'])) {
                            $this->deleteRoomImage($oldImg);
                        }

                        return redirect()->to(base_url('admin'))->with(
                            'alertScript',
                            "Swal.fire({ icon: 'success', title: 'Thành công', text: 'Cập nhật phòng thành công!', showConfirmButton: false, timer: 1300 });"
                        );
                    }
                }
            }
        }

        return view('templates/editroom', [
            'id'          => $id,
            'room'        => $room,
            'alertScript' => $alertScript,
        ]);
    }
    public function roomDetail(int $id = 0)
    {
        $roomModel = new RoomModel();
        $room      = $roomModel->find($id);

        if ($id <= 0 || empty($room)) {
            return redirect()->to(base_url('admin'))->with(
                'alertScript',
                $this->swal('error', 'Không tìm thấy', 'Phòng họp không tồn tại.')
            );
        }

        $bookingModel = new BookingModel();
        $bookings     = $bookingModel
            ->select('bookings.*, users.name as username')
            ->join('users', 'users.id = bookings.user_id', 'left')
            ->where('bookings.room_id', $id)
            ->orderBy('bookings.id', 'DESC')
            ->findAll();

        return view('templates/include/header') . view('templates/room_detail', [
            'room'     => $room,
            'bookings' => $bookings,
        ]);
    }
    public function filterRooms()
    {
        $keyword  = trim((string) $this->request->getGet('q'));
        $capacity = (int) $this->request->getGet('capacity');
        $status   = (string) $this->request->getGet('status');

        $roomModel = new RoomModel();

        if ($keyword !== '') {
            $roomModel->groupStart()
                ->like('name', $keyword)
                ->orLike('location', $keyword)
                ->groupEnd();
        }

        if ($capacity > 0) {
            $roomModel->where('capacity >=', $capacity);
        }

        if (in_array($status, ['available', 'maintenance'], true)) {
            $roomModel->where('status', $status);
        }

        $rooms = $roomModel->orderBy('id', 'DESC')->findAll();

        $items = array_map(static function (array $room): array {
            $id      = (int) ($room['id'] ?? 0);
            $imgPath = trim((string) ($room['img'] ?? ''));

            return [
                'id'         => $id,
                'name'       => (string) ($room['name'] ?? ''),
                'capacity'   => (int) ($room['capacity'] ?? 0),
                'location'   => (string) ($room['location'] ?? ''),
                'status'     => (string) ($room['status'] ?? 'available'),
                'img_url'    => $imgPath !== '' ? base_url($imgPath) : '',
                'detail_url' => base_url('admin/roomDetail/' . $id),
                'edit_url'   => base_url('admin/roomEdit/' . $id),
            ];
        }, $rooms);

        return $this->response->setStatusCode(200)->setJSON([
            'ok'    => true,
            'total' => count($items),
            'rooms' => $items,
        ]);
    }
}