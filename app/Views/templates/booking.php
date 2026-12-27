<!-- 1. Quản lý lịch đặt phòng -->
<section class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">
            <i class="bi bi-calendar-check me-2 text-primary"></i>1. Quản lý lịch đặt phòng
        </h5>
        <?php if (($pendingCount ?? 0) > 0): ?>
            <span class="badge rounded-pill bg-warning text-dark"><?= (int) $pendingCount ?> chờ duyệt</span>
        <?php endif; ?>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Phòng</th>
                        <th>Người đặt</th>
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
                            <?php
                            $status     = (string) ($bk['status'] ?? 'pending');
                            $bookingId  = (int) ($bk['id'] ?? 0);
                            $titleText  = trim((string) ($bk['title'] ?? ''));
                            $startDate  = (string) ($bk['start_date'] ?? '');
                            $endDate    = (string) ($bk['end_date'] ?? '');
                            $startTime  = (string) ($bk['start_time'] ?? '');
                            $endTime    = (string) ($bk['end_time'] ?? '');
                            $startLabel = trim($startDate . ' ' . substr($startTime, 11, 5));
                            $endLabel   = trim($endDate . ' ' . substr($endTime, 11, 5));
                            ?>
                            <tr>
                                <td class="ps-3 text-secondary">#<?= $bookingId ?></td>
                                <td class="fw-semibold"><?= esc((string) ($bk['room_name'] ?? ('Phòng #' . ($bk['room_id'] ?? '')))) ?></td>
                                <td><?= esc((string) ($bk['username'] ?? $bk['name'] ?? ('User #' . ($bk['user_id'] ?? '')))) ?></td>
                                <td class="fw-medium">
                                    <?= $titleText !== '' ? esc($titleText) : '<span class="text-muted fst-italic">Chưa có tiêu đề</span>' ?>
                                </td>
                                <td class="text-nowrap small"><?= esc($startLabel !== '' ? $startLabel : $startTime) ?></td>
                                <td class="text-nowrap small"><?= esc($endLabel !== '' ? $endLabel : $endTime) ?></td>
                                <td>
                                    <?php if ($status === 'pending'): ?>
                                        <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle">Chờ duyệt</span>
                                    <?php elseif ($status === 'approved'): ?>
                                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">Đã duyệt</span>
                                    <?php elseif ($status === 'cancelled'): ?>
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary">Đã hủy</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary"><?= esc($status) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-3 text-nowrap">
                                    <?php if ($status === 'pending'): ?>
                                        <form class="d-inline" method="post" action="<?= current_url() ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="admin_action" value="approve_booking">
                                            <input type="hidden" name="booking_id" value="<?= $bookingId ?>">
                                            <button class="btn btn-success btn-sm" type="submit" title="Duyệt lịch">
                                                <i class="bi bi-check2"></i> Duyệt
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <form class="d-inline" method="post" action="<?= current_url() ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="admin_action" value="delete_booking">
                                        <input type="hidden" name="booking_id" value="<?= $bookingId ?>">
                                        <button class="btn btn-outline-danger btn-sm" type="button" onclick="confirmDelete(this, 'Xóa vĩnh viễn lịch đặt này?');">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-secondary">Chưa có lịch đặt nào.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>