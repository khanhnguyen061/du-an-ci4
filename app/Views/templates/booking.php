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
                            <?php $status = $bk['status'] ?? 'pending'; ?>
                            <tr>
                                <td class="ps-3 text-secondary">#<?= htmlspecialchars((string) ($bk['id'] ?? '')) ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars((string) ($bk['room_name'] ?? ('Phòng #' . ($bk['room_id'] ?? '')))) ?></td>
                                <td><?= htmlspecialchars((string) ($bk['username'] ?? $bk['name'] ?? ('User #' . ($bk['user_id'] ?? '')))) ?></td>
                                <td><?= htmlspecialchars((string) ($bk['title'] ?? '')) ?></td>
                                <td class="text-nowrap small"><?= htmlspecialchars((string) ($bk['start_time'] ?? '')) ?></td>
                                <td class="text-nowrap small"><?= htmlspecialchars((string) ($bk['end_time'] ?? '')) ?></td>
                                <td>
                                    <?php if ($status === 'pending'): ?>
                                        <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle">Chờ duyệt</span>
                                    <?php elseif ($status === 'approved'): ?>
                                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">Đã duyệt</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary"><?= htmlspecialchars((string) $status) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-3 text-nowrap">
                                    <?php if ($status === 'pending'): ?>
                                        <form class="d-inline" method="post" action="">
                                            <input type="hidden" name="admin_action" value="approve_booking">
                                            <input type="hidden" name="booking_id" value="<?= htmlspecialchars((string) ($bk['id'] ?? '')) ?>">
                                            <button class="btn btn-success btn-sm" type="submit" title="Duyệt lịch">
                                                <i class="bi bi-check2"></i> Duyệt
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <form class="d-inline" method="post" action="">
                                        <input type="hidden" name="admin_action" value="delete_booking">
                                        <input type="hidden" name="booking_id" value="<?= htmlspecialchars((string) ($bk['id'] ?? '')) ?>">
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