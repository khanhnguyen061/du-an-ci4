<?php 
$alertScript = (string) ($alertScript ?? '');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống quản lý phòng họp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-body-tertiary d-flex align-items-center min-vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-9 col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 text-center">
                    <div class="card-body p-4 p-sm-5">
                        <div class="d-inline-flex align-items-center justify-content-center bg-dark text-info rounded-3 p-3 mb-3 fs-3">
                            <i class="bi bi-building-gear"></i>
                        </div>
                        <h4 class="fw-bold mb-2">Quản lý đặt phòng họp</h4>
                        <p class="text-secondary small mb-4">Vui lòng chọn đăng nhập hoặc đăng ký để tiếp tục</p>

                        <div class="d-grid gap-2">
                            <a href="<?= base_url('login') ?>" class="btn btn-dark py-2 fw-semibold">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Đăng nhập
                            </a>
                            <a href="<?= base_url('register') ?>" class="btn btn-outline-primary py-2 fw-semibold">
                                <i class="bi bi-person-plus me-1"></i>Đăng ký
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>    <?php if ($alertScript !== ''): ?>
        <script><?= $alertScript ?></script>
    <?php endif; ?>
</body>
</html>