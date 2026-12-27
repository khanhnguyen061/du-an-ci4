<?php
/** @var array<int, array<string, mixed>> $bookings */
$bookings    = $bookings ?? [];
$alertScript = (string) ($alertScript ?? '');
$startDate  = (string) ($bk['start_date'] ?? '');
$endDate    = (string) ($bk['end_date'] ?? '');
$startTime  = (string) ($bk['start_time'] ?? '');
$endTime    = (string) ($bk['end_time'] ?? '');
$startLabel = $startDate !== '' ? ($startDate . ' ' . substr($startTime, 11, 5)) : $startTime;
$endLabel   = $endDate !== '' ? ($endDate . ' ' . substr($endTime, 11, 5)) : $endTime;

?>
<td class="text-nowrap small"><?= htmlspecialchars(trim($startLabel), ENT_QUOTES, 'UTF-8') ?></td>
<td class="text-nowrap small"><?= htmlspecialchars(trim($endLabel), ENT_QUOTES, 'UTF-8') ?></td>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch đặt phòng của tôi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-body-tertiary">

    <nav class="navbar navbar-dark bg-dark shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="<?= base_url('user') ?>">
                <i class="bi bi-calendar2-check me-2 text-info"></i>Trang cá nhân
            </a>
            <div class="d-flex align-items-center flex-wrap gap-2">
                <a class="btn btn-outline-light btn-sm d-inline-flex align-items-center" href="<?= base_url('user/listroom') ?>">
                    <i class="bi bi-door-open me-1"></i>Danh sách phòng
                </a>
                <a class="btn btn-primary btn-sm d-inline-flex align-items-center" href="<?= base_url('user/insertBooking') ?>">
                    <i class="bi bi-plus-lg me-1"></i>Thêm lịch đặt mới
                </a>
                <form method="post" action="<?= base_url('home') ?>" class="d-inline-flex align-items-center m-0">
                    <?= csrf_field() ?>
                    <input type="hidden" name="logout_action" value="logout">
                    <button type="submit" class="btn btn-danger btn-sm d-inline-flex align-items-center text-nowrap">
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
                    <i class="bi bi-list-ul me-2 text-primary"></i>Lịch đặt phòng của tôi
                </h5>
                <span class="badge rounded-pill bg-primary-subtle text-primary">
                    <?= count($bookings) ?> lịch đặt
                </span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Phòng</th>
                                <th>Tiêu đề</th>
                                <th>Bắt đầu</th>
                                <th>Kết thúc</th>
                                <th>Trạng thái</th>
                                <th class="text-end pe-3">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($bookings)): ?>
                                <?php foreach ($bookings as $bk): ?>
                                    <?php $status = (string) ($bk['status'] ?? 'pending'); ?>
                                    <tr>
                                        <td class="ps-3 text-secondary">#<?= (int) ($bk['id'] ?? 0) ?></td>
                                        <td>
                                            <div class="fw-semibold"><?= htmlspecialchars((string) ($bk['room_name'] ?? ('Phòng #' . ($bk['room_id'] ?? ''))), ENT_QUOTES, 'UTF-8') ?></div>
                                            <?php if (!empty($bk['location'])): ?>
                                                <small class="text-secondary"><?= htmlspecialchars((string) $bk['location'], ENT_QUOTES, 'UTF-8') ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars((string) ($bk['title'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="text-nowrap small"><?= htmlspecialchars((string) ($bk['start_time'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="text-nowrap small"><?= htmlspecialchars((string) ($bk['end_time'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <?php if ($status === 'pending'): ?>
                                                <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle">Chờ duyệt</span>
                                            <?php elseif ($status === 'approved'): ?>
                                                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">Đã duyệt</span>
                                            <?php elseif (in_array($status, ['cancelled', 'rejected'], true)): ?>
                                                <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle">
                                                    <?= $status === 'cancelled' ? 'Đã hủy' : 'Từ chối' ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="badge rounded-pill bg-secondary-subtle text-secondary"><?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end pe-3 text-nowrap">
                                            <?php if ($status === 'pending'): ?>
                                                <a class="btn btn-outline-secondary btn-sm" href="<?= base_url('user/editBooking/' . (int) ($bk['id'] ?? 0)) ?>" title="Sửa lịch đặt">
                                                    <i class="bi bi-pencil"></i> Sửa
                                                </a>
                                                <form class="d-inline delete-booking-form" method="post" action="<?= base_url('user/deleteBooking') ?>">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="booking_id" value="<?= (int) ($bk['id'] ?? 0) ?>">
                                                    <button class="btn btn-outline-danger btn-sm" type="submit" title="Xóa lịch đặt">
                                                        <i class="bi bi-trash"></i> Xóa
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-secondary small">Đã khóa</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-secondary">Bạn chưa có lịch đặt phòng nào.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    document.querySelectorAll('.delete-booking-form').forEach((form) => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            Swal.fire({
                title: 'Xóa lịch đặt này?',
                text: 'Hành động này không thể hoàn tác.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Xóa',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    const btn = form.querySelector('button[type="submit"]');
                    if (btn) btn.disabled = true;
                    form.submit();
                }
            });
        });
    });
    </script>
    <?php if ($alertScript !== ''): ?>
        <script><?= $alertScript ?></script>
    <?php endif; ?>
</body>
</html>