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
        <div class="px-3 py-2 bg-light border-bottom">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md-5">
                    <input type="search" id="roomFilterQ" class="form-control form-control-sm" placeholder="Tìm tên hoặc vị trí...">
                </div>
                <div class="col-6 col-md-3">
                    <input type="number" id="roomFilterCap" class="form-control form-control-sm" min="0" placeholder="Sức chứa ≥">
                </div>
                <div class="col-6 col-md-4">
                    <select id="roomFilterStatus" class="form-select form-select-sm">
                        <option value="">Tất cả trạng thái</option>
                        <option value="available">Sẵn sàng</option>
                        <option value="maintenance">Bảo trì</option>
                    </select>
                </div>
            </div>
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
                    <tbody id="roomTableBody">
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
                                        <a class="btn btn-outline-primary btn-sm" href="<?= base_url('admin/roomDetail/' . $roomId) ?>">
                                            <i class="bi bi-eye"></i>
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

<script>
(() => {
    const tbody    = document.getElementById('roomTableBody');
    const qInput   = document.getElementById('roomFilterQ');
    const capInput = document.getElementById('roomFilterCap');
    const stSelect = document.getElementById('roomFilterStatus');

    if (!tbody || !qInput || !capInput || !stSelect) return;

    const csrfName     = '<?= csrf_token() ?>';
    const csrfHash     = '<?= csrf_hash() ?>';
    const filterUrl    = '<?= base_url('admin/rooms/filter') ?>';
    const deleteAction = '<?= current_url() ?>';

    let controller = null;
    let timer = null;

    const renderRooms = (rooms) => {
        tbody.replaceChildren();

        if (!rooms.length) {
            const tr = document.createElement('tr');
            const td = document.createElement('td');
            td.colSpan = 7;
            td.className = 'text-center py-4 text-secondary';
            td.textContent = 'Không có phòng phù hợp.';
            tr.appendChild(td);
            tbody.appendChild(tr);
            return;
        }

        for (const r of rooms) {
            const tr = document.createElement('tr');

            const tdId = document.createElement('td');
            tdId.className = 'ps-3 text-secondary';
            tdId.textContent = `#${r.id}`;

            const tdImg = document.createElement('td');
            if (r.img_url) {
                const img = document.createElement('img');
                img.src = r.img_url;
                img.alt = r.name || 'Phòng họp';
                img.className = 'rounded-2 border object-fit-cover';
                img.style.cssText = 'width:56px;height:40px;';
                tdImg.appendChild(img);
            } else {
                const box = document.createElement('div');
                box.className = 'rounded-2 border bg-light text-secondary d-inline-flex align-items-center justify-content-center';
                box.style.cssText = 'width:56px;height:40px;';
                box.innerHTML = '<i class="bi bi-image"></i>';
                tdImg.appendChild(box);
            }

            const tdName = document.createElement('td');
            tdName.className = 'fw-semibold';
            tdName.textContent = r.name;

            const tdCap = document.createElement('td');
            tdCap.textContent = `${r.capacity} người`;

            const tdLoc = document.createElement('td');
            tdLoc.textContent = r.location;

            const tdStatus = document.createElement('td');
            const badge = document.createElement('span');
            if (r.status === 'available') {
                badge.className = 'badge rounded-pill bg-success-subtle text-success';
                badge.textContent = 'Sẵn sàng';
            } else {
                badge.className = 'badge rounded-pill bg-danger-subtle text-danger';
                badge.textContent = 'Bảo trì';
            }
            tdStatus.appendChild(badge);

            const tdAct = document.createElement('td');
            tdAct.className = 'text-end pe-3 text-nowrap';

            const editA = document.createElement('a');
            editA.href = r.edit_url;
            editA.className = 'btn btn-outline-secondary btn-sm me-1';
            editA.innerHTML = '<i class="bi bi-pencil"></i> Sửa';

            const detailA = document.createElement('a');
            detailA.href = r.detail_url;
            detailA.className = 'btn btn-outline-primary btn-sm me-1';
            detailA.innerHTML = '<i class="bi bi-eye"></i>';

            const form = document.createElement('form');
            form.method = 'post';
            form.action = deleteAction;
            form.className = 'd-inline';

            const csrfInp = document.createElement('input');
            csrfInp.type = 'hidden';
            csrfInp.name = csrfName;
            csrfInp.value = csrfHash;

            const actInp = document.createElement('input');
            actInp.type = 'hidden';
            actInp.name = 'admin_action';
            actInp.value = 'delete_room';

            const idInp = document.createElement('input');
            idInp.type = 'hidden';
            idInp.name = 'room_id';
            idInp.value = String(r.id);

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-outline-danger btn-sm';
            btn.innerHTML = '<i class="bi bi-trash"></i>';
            btn.addEventListener('click', () => {
                if (typeof confirmDelete === 'function') {
                    confirmDelete(btn, 'Xóa vĩnh viễn phòng này?');
                } else {
                    form.submit();
                }
            });

            form.append(csrfInp, actInp, idInp, btn);
            tdAct.append(editA, detailA, form);

            tr.append(tdId, tdImg, tdName, tdCap, tdLoc, tdStatus, tdAct);
            tbody.appendChild(tr);
        }
    };

    const fetchRooms = async () => {
        if (controller) controller.abort();
        controller = new AbortController();

        const params = new URLSearchParams({
            q: qInput.value.trim(),
            capacity: capInput.value.trim(),
            status: stSelect.value,
        });

        try {
            const res = await fetch(`${filterUrl}?${params.toString()}`, {
                signal: controller.signal,
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) {
                console.error('Filter HTTP error:', res.status);
                return;
            }
            const json = await res.json();
            if (json.ok) renderRooms(json.rooms || []);
        } catch (err) {
            if (err.name !== 'AbortError') console.error(err);
        }
    };

    const scheduleFetch = () => {
        clearTimeout(timer);
        timer = setTimeout(fetchRooms, 200);
    };

    qInput.addEventListener('input', scheduleFetch);
    capInput.addEventListener('input', scheduleFetch);
    stSelect.addEventListener('change', fetchRooms);
})();
</script>