<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách phòng họp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-body-tertiary">

    <nav class="navbar navbar-dark bg-dark shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="<?= base_url('user/listroom') ?>">
                <i class="bi bi-door-open me-2 text-info"></i>Danh sách các phòng họp
            </a>
            <div class="d-flex align-items-center gap-2">
                <a class="btn btn-outline-light btn-sm" href="<?= base_url('user') ?>">
                    <i class="bi bi-calendar2-check me-1"></i>Lịch đặt phòng
                </a>
                <form method="post" action="<?= base_url('home') ?>" class="d-inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="logout_action" value="logout">
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i>Đăng xuất
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-building me-2 text-primary"></i>Danh sách phòng họp
                </h5>
                <span class="badge rounded-pill bg-primary-subtle text-primary">
                    <?= count($allRooms ?? []) ?> phòng
                </span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Tên phòng</th>
                                <th>Sức chứa</th>
                                <th>Vị trí</th>
                                <th>Trạng thái</th>
                                <th class="text-end pe-3">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($allRooms)): ?>
                                <?php foreach ($allRooms as $room): ?>
                                    <tr>
                                        <td class="ps-3 text-secondary">#<?= htmlspecialchars((string) ($room['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="fw-semibold"><?= htmlspecialchars((string) ($room['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <i class="bi bi-people me-1 text-secondary"></i><?= htmlspecialchars((string) ($room['capacity'] ?? 0), ENT_QUOTES, 'UTF-8') ?> người
                                        </td>
                                        <td><?= htmlspecialchars((string) ($room['location'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <?php if (($room['status'] ?? '') === 'available'): ?>
                                                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">Sẵn sàng</span>
                                            <?php else: ?>
                                                <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle">Bảo trì</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end pe-3 text-nowrap">
                                            <?php if (($room['status'] ?? '') === 'available'): ?>
                                                <a class="btn btn-primary btn-sm" href="<?= base_url('user/insertBooking/')?>">
                                                    <i class="bi bi-calendar-plus me-1"></i>Đặt phòng
                                                </a>
                                            <?php else: ?>
                                                <button class="btn btn-outline-secondary btn-sm" type="button" disabled>
                                                    Tạm ngưng
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-secondary">Chưa có phòng họp nào.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>