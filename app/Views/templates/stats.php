<!-- Tổng quan số liệu -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-secondary small fw-medium">Phòng họp</div>
                    <div class="fs-3 fw-bold mt-1"><?= count($allRoom ?? []) ?></div>
                </div>
                <span class="badge bg-primary-subtle text-primary p-3 rounded-3 fs-5">
                    <i class="bi bi-door-open"></i>
                </span>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-secondary small fw-medium">Tổng lịch đặt</div>
                    <div class="fs-3 fw-bold mt-1"><?= count($bookings ?? []) ?></div>
                </div>
                <span class="badge bg-info-subtle text-info-emphasis p-3 rounded-3 fs-5">
                    <i class="bi bi-calendar3"></i>
                </span>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-secondary small fw-medium">Chờ duyệt</div>
                    <div class="fs-3 fw-bold text-warning-emphasis mt-1"><?= (int) ($pendingCount ?? 0) ?></div>
                </div>
                <span class="badge bg-warning-subtle text-warning-emphasis p-3 rounded-3 fs-5">
                    <i class="bi bi-hourglass-split"></i>
                </span>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-secondary small fw-medium">Tài khoản</div>
                    <div class="fs-3 fw-bold mt-1"><?= count($allUser ?? []) ?></div>
                </div>
                <span class="badge bg-success-subtle text-success p-3 rounded-3 fs-5">
                    <i class="bi bi-people"></i>
                </span>
            </div>
        </div>
    </div>
</div>