<?php
$booking     = $booking ?? [];
$allRooms    = $allRooms ?? [];
$alertScript = (string) ($alertScript ?? '');

$bookingId    = (int) ($booking['id'] ?? 0);
$roomId       = (int) ($booking['room_id'] ?? 0);
$title        = (string) ($booking['title'] ?? '');
$startRaw     = (string) ($booking['start_time'] ?? '');
$endRaw       = (string) ($booking['end_time'] ?? '');

$startTs = $startRaw !== '' ? strtotime($startRaw) : false;
$endTs   = $endRaw !== '' ? strtotime($endRaw) : false;

$startLocal = $startTs ? date('Y-m-d\TH:i', $startTs) : htmlspecialchars($startRaw, ENT_QUOTES, 'UTF-8');
$endLocal   = $endTs ? date('Y-m-d\TH:i', $endTs) : htmlspecialchars($endRaw, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa lịch đặt #<?= $bookingId ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-body-tertiary">
    <div class="container py-5" style="max-width: 540px;">
        <div class="card border-0 shadow rounded-4 p-3 p-md-4">
            <h4 class="fw-bold text-center mb-3">Sửa lịch đặt #<?= $bookingId ?></h4>

            <form method="post" action="<?= base_url('user/editBooking/' . $bookingId) ?>">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="room_id" class="form-label fw-medium">Phòng họp <span class="text-danger">*</span></label>
                    <select id="room_id" name="room_id" class="form-select rounded-3" required>
                        <option value="">-- Chọn phòng --</option>
                        <?php foreach ($allRooms as $room): ?>
                            <?php $rId = (int) ($room['id'] ?? 0); ?>
                            <option value="<?= $rId ?>" <?= $rId === $roomId ? 'selected' : '' ?>>
                                #<?= $rId ?> — <?= htmlspecialchars((string) ($room['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                (<?= (int) ($room['capacity'] ?? 0) ?> người · <?= ($room['status'] ?? '') === 'available' ? 'Sẵn sàng' : 'Bảo trì' ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label fw-medium">Tiêu đề cuộc họp <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title" class="form-control rounded-3" value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <div class="mb-3">
                    <label for="start_time" class="form-label fw-medium">Thời gian bắt đầu <span class="text-danger">*</span></label>
                    <input type="datetime-local" id="start_time" name="start_time" class="form-control rounded-3" value="<?= htmlspecialchars($startLocal, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <div class="mb-4">
                    <label for="end_time" class="form-label fw-medium">Thời gian kết thúc <span class="text-danger">*</span></label>
                    <input type="datetime-local" id="end_time" name="end_time" class="form-control rounded-3" value="<?= htmlspecialchars($endLocal, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 rounded-3 fw-semibold">
                    Lưu thay đổi
                </button>
                <div class="text-center mt-3">
                    <a href="<?= base_url('user') ?>" class="text-decoration-none small text-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Quay lại lịch đặt của tôi
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php if ($alertScript !== ''): ?>
        <script><?= $alertScript ?></script>
    <?php endif; ?>
</body>
</html>