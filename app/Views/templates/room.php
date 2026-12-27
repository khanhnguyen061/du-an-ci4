<!-- 2. Quản lý phòng họp -->
<div class="col-12 col-xl-7">
    <section class="card border-0 shadow-sm h-100">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-door-closed me-2 text-primary"></i>2. Quản lý phòng họp
            </h5>
            <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#themPhongCardModal">
                <i class="bi bi-plus-lg me-1"></i>Thêm phòng họp
            </button>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Ảnh</th>
                            <th>Tên phòng</th>
                            <th>Sức chứa</th>
                            <th>Vị trí</th>
                            <th>Trạng thái</th>
                            <th class="text-end pe-3">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $roomList = $rooms ?? $allRoom ?? []; ?>
                        <?php if (!empty($roomList)): ?>
                            <?php foreach ($roomList as $room): ?>
                                <?php
                                $roomId    = (int) ($room['id'] ?? 0);
                                $imagePath = trim((string) ($room['img'] ?? ''));
                                $imageUrl  = $imagePath !== '' ? base_url($imagePath) : '';
                                ?>
                                <tr>
                                    <td class="ps-3 text-secondary">#<?= $roomId ?></td>
                                    <td>
                                        <?php if ($imageUrl !== ''): ?>
                                            <img src="<?= esc($imageUrl) ?>"
                                                 alt="<?= esc((string) ($room['name'] ?? 'Phòng họp')) ?>"
                                                 class="rounded-2 border object-fit-cover"
                                                 style="width: 56px; height: 40px;">
                                        <?php else: ?>
                                            <div class="rounded-2 border bg-light text-secondary d-inline-flex align-items-center justify-content-center"
                                                 style="width: 56px; height: 40px;">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-semibold"><?= esc((string) ($room['name'] ?? '')) ?></td>
                                    <td><?= esc((string) ($room['capacity'] ?? '')) ?> người</td>
                                    <td><?= esc((string) ($room['location'] ?? '')) ?></td>
                                    <td>
                                        <?php if (($room['status'] ?? '') === 'available'): ?>
                                            <span class="badge rounded-pill bg-success-subtle text-success">Sẵn sàng</span>
                                        <?php else: ?>
                                            <span class="badge rounded-pill bg-danger-subtle text-danger">Bảo trì</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-3 text-nowrap">
                                        <a class="btn btn-outline-secondary btn-sm" href="<?= base_url('admin/roomEdit/' . $roomId) ?>">
                                            <i class="bi bi-pencil"></i> Sửa
                                        </a>

                                        <form method="post" action="" class="d-inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="admin_action" value="delete_room">
                                            <input type="hidden" name="room_id" value="<?= $roomId ?>">
                                            <button class="btn btn-outline-danger btn-sm" type="button" onclick="confirmDelete(this, 'Xóa vĩnh viễn phòng này?');">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-secondary">Chưa có phòng nào.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<!-- Modal Thêm phòng họp (kiểu card bo tròn) -->
<div class="modal fade" id="themPhongCardModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content border-0 rounded-4 shadow p-3 p-md-4">
            <form method="post" action="<?= base_url('admin/roomAdd') ?>" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="admin_action" value="add_room">
                <div class="text-center mb-4">
                    <h4 class="fw-bold mb-0">Thêm phòng họp</h4>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Tên phòng</label>
                    <input type="text" name="name" class="form-control form-control-lg rounded-3 fs-6" placeholder="Nhập tên phòng..." required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Sức chứa</label>
                    <input type="number" name="capacity" class="form-control form-control-lg rounded-3 fs-6" min="1" placeholder="Nhập số chỗ ngồi..." required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Vị trí</label>
                    <input type="text" name="location" class="form-control form-control-lg rounded-3 fs-6" placeholder="Nhập vị trí phòng...">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-medium">Trạng thái</label>
                    <select name="status" class="form-select form-select-lg rounded-3 fs-6">
                        <option value="available" selected>Sẵn sàng</option>
                        <option value="maintenance">Bảo trì</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-medium" for="roomImageInput">Ảnh phòng họp</label>
                    <input type="file"
                           id="roomImageInput"
                           name="room_image"
                           class="form-control rounded-3"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    <div class="form-text">Hỗ trợ JPG, JPEG, PNG, WEBP — tối đa 2MB.</div>
                    <div class="mt-2 d-none" id="roomImagePreviewWrap">
                        <img id="roomImagePreview" src="" alt="Xem trước ảnh phòng" class="img-thumbnail rounded-3" style="max-height: 140px;">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 fw-semibold fs-6">
                    Thêm phòng
                </button>

                <div class="text-center mt-3 small text-secondary">
                    Không muốn thêm nữa?
                    <a href="#" class="text-decoration-underline" data-bs-dismiss="modal">Đóng lại</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(() => {
    const input = document.getElementById('roomImageInput');
    const wrap  = document.getElementById('roomImagePreviewWrap');
    const img   = document.getElementById('roomImagePreview');
    const maxBytes = 2 * 1024 * 1024;
    let objectUrl = null;

    if (!input || !wrap || !img) return;

    const resetPreview = () => {
        if (objectUrl) {
            URL.revokeObjectURL(objectUrl);
            objectUrl = null;
        }
        img.src = '';
        wrap.classList.add('d-none');
    };

    input.addEventListener('change', () => {
        resetPreview();
        const file = input.files && input.files[0];
        if (!file) return;

        if (file.size > maxBytes) {
            input.value = '';
            if (typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'warning', title: 'Ảnh quá lớn', text: 'Vui lòng chọn ảnh tối đa 2MB.' });
            }
            return;
        }

        objectUrl = URL.createObjectURL(file);
        img.src = objectUrl;
        wrap.classList.remove('d-none');
    });

    const modalEl = document.getElementById('themPhongCardModal');
    if (modalEl) {
        modalEl.addEventListener('hidden.bs.modal', () => {
            input.value = '';
            resetPreview();
        });
    }
})();
</script>