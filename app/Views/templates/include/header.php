<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<body class="bg-body-tertiary">

    <nav class="navbar navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="<?= base_url('admin/') ?>">
            <i class="bi bi-building-gear me-2 text-info"></i>Quản trị phòng họp
        </a>
        <div class="d-flex align-items-center gap-2">
            <form method="post" action="<?= base_url('logout') ?>" class="m-0">
                <?= csrf_field() ?>
                <input type="hidden" name="logout_action" value="logout">
                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i>Đăng xuất
                </button>
            </form>
        </div>
    </div>
</nav>