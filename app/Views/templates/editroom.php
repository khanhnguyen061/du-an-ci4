<?php
$roomId      = (int) ($id ?? ($room['id'] ?? 0));
$roomName    = (string) ($room['name'] ?? '');
$capacity    = (string) ($room['capacity'] ?? '');
$location    = (string) ($room['location'] ?? '');
$status      = (string) ($room['status'] ?? 'available');
$alertScript = (string) ($alertScript ?? '');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa phòng họp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">
    <main class="container py-4">
        <div class="mx-auto bg-white rounded-4 shadow-sm p-4" style="max-width: 460px;">
            <h4 class="fw-bold mb-1">Sửa phòng họp #<?= $roomId ?></h4>
            <div class="form-text mb-3">
                <span class="text-danger">*</span> Thông tin bắt buộc nhập
            </div>

            <form method="post" action="">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="name" class="form-label fw-medium">
                        Tên phòng <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="name" name="name" class="form-control"
                           value="<?= htmlspecialchars($roomName, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <div class="mb-3">
                    <label for="capacity" class="form-label fw-medium">
                        Sức chứa (người) <span class="text-danger">*</span>
                    </label>
                    <input type="number" id="capacity" name="capacity" min="1" class="form-control"
                           value="<?= htmlspecialchars($capacity, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <div class="mb-3">
                    <label for="location" class="form-label fw-medium">Vị trí / Tầng</label>
                    <input type="text" id="location" name="location" class="form-control"
                           value="<?= htmlspecialchars($location, ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="mb-4">
                    <label for="status" class="form-label fw-medium">Trạng thái</label>
                    <select id="status" name="status" class="form-select">
                        <option value="available" <?= $status === 'available' ? 'selected' : '' ?>>Sẵn sàng</option>
                        <option value="maintenance" <?= $status === 'maintenance' ? 'selected' : '' ?>>Bảo trì</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">Cập nhật</button>
                    <a href="<?= base_url('admin') ?>" class="btn btn-outline-secondary">Quay lại</a>
                </div>
            </form>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php if ($alertScript !== ''): ?>
        <script><?= $alertScript ?></script>
    <?php endif; ?>
</body>
</html>