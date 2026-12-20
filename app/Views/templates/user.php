<!-- 3. Quản lý tài khoản -->
<div class="col-12 col-xl-5">
    <section class="card border-0 shadow-sm h-100">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-person-gear me-2 text-primary"></i>3. Quản lý tài khoản
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Username</th>
                            <th class="text-end pe-3">Quyền & Xóa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($allUser)): ?>
                            <?php foreach ($allUser as $u): ?>
                                <?php
                                $displayName = (string) ($u['name'] ?? $u['username'] ?? '');
                                $role        = (string) ($u['role'] ?? 'user');
                                ?>
                                <tr>
                                    <td class="ps-3 text-secondary">#<?= htmlspecialchars((string) ($u['id'] ?? '')) ?></td>
                                    <td>
                                        <span class="fw-semibold"><?= htmlspecialchars($displayName) ?></span>
                                        <?php if ($role === 'admin'): ?>
                                            <span class="badge bg-dark-subtle text-dark ms-1">admin</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-3 text-nowrap">
                                        <form class="d-inline-flex align-items-center gap-1" method="post" action="">
                                            <input type="hidden" name="admin_action" value="change_role">
                                            <input type="hidden" name="user_id" value="<?= htmlspecialchars((string) ($u['id'] ?? '')) ?>">
                                            <select class="form-select form-select-sm w-auto" name="role">
                                                <option value="user" <?= ($role === 'user') ? 'selected' : '' ?>>user</option>
                                                <option value="admin" <?= ($role === 'admin') ? 'selected' : '' ?>>admin</option>
                                            </select>
                                            <button class="btn btn-primary btn-sm" type="submit">Lưu</button>
                                        </form>

                                        <form class="d-inline" method="post" action="">
                                            <input type="hidden" name="admin_action" value="delete_user">
                                            <input type="hidden" name="user_id" value="<?= htmlspecialchars((string) ($u['id'] ?? '')) ?>">
                                            <button class="btn btn-outline-danger btn-sm" type="button" onclick="confirmDelete(this, 'Xóa vĩnh viễn tài khoản <?= htmlspecialchars($displayName, ENT_QUOTES) ?>?');">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center py-4 text-secondary">Chưa có tài khoản nào.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>