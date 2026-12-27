<?php
$allRooms       = $allRooms ?? [];
$selectedRoomId = (int) ($selectedRoomId ?? 0);
$title          = (string) ($title ?? '');
$startDate      = (string) ($startDate ?? ($bookingDate ?? date('Y-m-d')));
$endDate        = (string) ($endDate ?? $startDate);
$startTime      = (string) ($startTime ?? '');
$endTime        = (string) ($endTime ?? '');
$alertScript    = (string) ($alertScript ?? '');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt phòng họp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-body-tertiary">
    <div class="container py-5" style="max-width: 540px;">
        <div class="card border-0 shadow rounded-4 p-3 p-md-4">
            <h4 class="fw-bold text-center mb-3">Đặt phòng họp</h4>

            <form method="post" action="<?= base_url('user/insertBooking') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="user_action" value="add_booking">
                <div class="mb-3">
                    <label for="room_id" class="form-label fw-medium">Chọn phòng <span class="text-danger">*</span></label>
                    <select id="room_id" name="room_id" class="form-select rounded-3" required>
                        <option value="">-- Chọn phòng --</option>
                        <?php foreach ($allRooms as $room): ?>
                            <?php
                            $rId         = (int) ($room['id'] ?? 0);
                            $isAvailable = ($room['status'] ?? '') === 'available';
                            ?>
                            <option value="<?= $rId ?>"
                                <?= $rId === $selectedRoomId ? 'selected' : '' ?>
                                <?= !$isAvailable ? 'disabled' : '' ?>>
                                #<?= $rId ?> — <?= htmlspecialchars((string) ($room['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                (<?= (int) ($room['capacity'] ?? 0) ?> người · <?= $isAvailable ? 'Sẵn sàng' : 'Bảo trì' ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label fw-medium">Tiêu đề cuộc họp <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title" maxlength="150" class="form-control rounded-3"
                           value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>" placeholder="Nhập tiêu đề..." required>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label for="start_date" class="form-label fw-medium">Ngày bắt đầu <span class="text-danger">*</span></label>
                        <input type="date" id="start_date" name="start_date" class="form-control rounded-3"
                               min="<?= date('Y-m-d') ?>"
                               value="<?= htmlspecialchars($startDate, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="col-sm-6">
                        <label for="end_date" class="form-label fw-medium">Ngày kết thúc <span class="text-danger">*</span></label>
                        <input type="date" id="end_date" name="end_date" class="form-control rounded-3"
                               min="<?= date('Y-m-d') ?>"
                               value="<?= htmlspecialchars($endDate, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                </div>

                <div class="row g-2 mb-4">
                    <div class="col-sm-6">
                        <label for="start_time" class="form-label fw-medium">Giờ bắt đầu <span class="text-danger">*</span></label>
                        <input type="time" id="start_time" name="start_time" class="form-control rounded-3"
                               value="<?= htmlspecialchars($startTime, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="col-sm-6">
                        <label for="end_time" class="form-label fw-medium">Giờ kết thúc <span class="text-danger">*</span></label>
                        <input type="time" id="end_time" name="end_time" class="form-control rounded-3"
                               value="<?= htmlspecialchars($endTime, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 rounded-3 fw-semibold">
                    Xác nhận đặt phòng
                </button>
                
            </form>
            <div class="text-center mt-3">
                    <a href="<?= base_url('user') ?>" class="text-decoration-none small text-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Quay lại lịch đặt của tôi
                    </a>
                </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php if ($alertScript !== ''): ?>
        <script><?= $alertScript ?></script>
    <?php endif; ?>
</body>
</html>