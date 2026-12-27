<!-- 3. Quản lý tài khoản -->
<div class="col-12 col-xl-5">
    <section class="card border-0 shadow-sm h-100 d-flex flex-column">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-person-gear me-2 text-primary"></i>3. Quản lý tài khoản
            </h5>
            <?php if (isset($userPager)): ?>
                <span class="badge rounded-pill bg-light text-secondary border">
                    <?= (int) $userPager->getTotal('users') ?> tài khoản
                </span>
            <?php endif; ?>
        </div>
        <div class="card-body p-0 flex-grow-1">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Username</th>
                            <th class="text-end pe-3">Quyền &amp; Xóa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($allUser)): ?>
                            <?php $currentUserId = (int) (session()->get('user_id') ?? 0); ?>
                            <?php foreach ($allUser as $u): ?>
                                <?php
                                $userId      = (int) ($u['id'] ?? 0);
                                $displayName = (string) ($u['name'] ?? $u['username'] ?? '');
                                $role        = (string) ($u['role'] ?? 'user');
                                $confirmMsg  = "Xóa vĩnh viễn tài khoản {$displayName}?";
                                ?>
                                <tr>
                                    <td class="ps-3 text-secondary">#<?= $userId ?></td>
                                    <td>
                                        <span class="fw-semibold"><?= esc($displayName) ?></span>
                                        <?php if ($role === 'admin'): ?>
                                            <span class="badge bg-dark-subtle text-dark ms-1">admin</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-3 text-nowrap">
                                        <form class="d-inline-flex align-items-center gap-1 m-0" method="post" action="<?= current_url() ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="admin_action" value="change_role">
                                            <input type="hidden" name="user_id" value="<?= $userId ?>">
                                            <select class="form-select form-select-sm w-auto" name="role">
                                                <option value="user" <?= ($role === 'user') ? 'selected' : '' ?>>user</option>
                                                <option value="admin" <?= ($role === 'admin') ? 'selected' : '' ?>>admin</option>
                                            </select>
                                            <button class="btn btn-primary btn-sm" type="submit">Lưu</button>
                                        </form>

                                        <form class="d-inline-flex align-items-center m-0" method="post" action="<?= current_url() ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="admin_action" value="delete_user">
                                            <input type="hidden" name="user_id" value="<?= $userId ?>">
                                            <button class="btn btn-outline-danger btn-sm"
                                                    type="button"
                                                    <?= $userId === $currentUserId ? 'disabled title="Không thể tự xóa tài khoản hiện tại"' : 'title="Xóa tài khoản"' ?>
                                                    onclick="confirmDelete(this, '<?= esc($confirmMsg, 'js') ?>');">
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
        <?php if (isset($userPager) && $userPager->getPageCount('users') > 1): ?>
            <div class="card-footer bg-white py-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-secondary">
                    Trang <?= (int) $userPager->getCurrentPage('users') ?> / <?= (int) $userPager->getPageCount('users') ?>
                </small>
                <?= $userPager->links('users', 'bootstrap_full') ?>
            </div>
        <?php endif; ?>
    </section>
</div>