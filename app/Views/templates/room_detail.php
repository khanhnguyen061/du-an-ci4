<?php
$roomId    = (int) ($room['id'] ?? 0);
$imgPath   = trim((string) ($room['img'] ?? ''));
$imgUrl    = $imgPath !== '' ? base_url($imgPath) : '';
$status    = (string) ($room['status'] ?? 'available');
?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h4 class="mb-0 fw-bold">
            <i class="bi bi-door-open me-2 text-primary"></i>Chi tiết phòng #<?= $roomId ?>
        </h4>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary btn-sm" href="<?= base_url('admin') ?>">
                <i class="bi bi-arrow-left me-1"></i>Quay lại
            </a>
            <a class="btn btn-primary btn-sm" href="<?= base_url('admin/roomEdit/' . $roomId) ?>">
                <i class="bi bi-pencil me-1"></i>Sửa phòng
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-5">
            <div class="card border-0 shadow-sm overflow-hidden">
                <?php if ($imgUrl !== ''): ?>
                    <img src="<?= esc($imgUrl) ?>"
                         alt="<?= esc((string) ($room['name'] ?? 'Phòng họp')) ?>"
                         class="w-100 object-fit-cover"
                         style="max-height: 280px;">
                <?php else: ?>
                    <div class="bg-light text-secondary d-flex align-items-center justify-content-center" style="height: 220px;">
                        <i class="bi bi-image fs-1"></i>
                    </div>
                <?php endif; ?>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <h5 class="fw-bold mb-0"><?= esc((string) ($room['name'] ?? '')) ?></h5>
                        <?php if ($status === 'available'): ?>
                            <span class="badge rounded-pill bg-success-subtle text-success">Sẵn sàng</span>
                        <?php else: ?>
                            <span class="badge rounded-pill bg-danger-subtle text-danger">Bảo trì</span>
                        <?php endif; ?>
                    </div>
                    <div class="text-secondary small mb-1">
                        <i class="bi bi-people me-1"></i>Sức chứa: <strong><?= (int) ($room['capacity'] ?? 0) ?> người</strong>
                    </div>
                    <div class="text-secondary small">
                        <i class="bi bi-geo-alt me-1"></i>Vị trí: <strong><?= esc((string) ($room['location'] ?? 'Chưa cập nhật')) ?></strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Lịch đặt của phòng này</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Người đặt</th>
                                <th>Thời gian</th>
                                <th class="pe-3">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($bookings)): ?>
                                <?php foreach ($bookings as $bk): ?>
                                    <tr>
                                        <td class="ps-3 text-secondary">#<?= (int) ($bk['id'] ?? 0) ?></td>
                                        <td><?= esc((string) ($bk['username'] ?? 'N/A')) ?></td>
                                        <td class="small">
                                            <?= esc((string) ($bk['start_time'] ?? $bk['date'] ?? '')) ?>
                                        </td>
                                        <td class="pe-3">
                                            <span class="badge bg-light text-dark border">
                                                <?= esc((string) ($bk['status'] ?? 'pending')) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-secondary">Phòng chưa có lịch đặt.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>