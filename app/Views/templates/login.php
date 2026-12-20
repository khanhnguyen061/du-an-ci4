<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng nhập</title>
  <link rel="stylesheet" href="<?= base_url('public/assets/css/') ?>styles.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <form class="login-form" action="" method="post">
    <h2>Đăng nhập</h2>

    <div class="form-group">
      <label for="username">Username</label>
      <input type="text" id="username" name="name" placeholder="Nhap ho ten..." required>
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Nhap mat khau..." required>
    </div>

    <button type="submit">Dang nhap</button>
    <p class="form-footer" style="margin: 20px;">
      Chưa có tài khoản? <a href="<?= base_url('register/') ?>">Đăng ký ngay</a>
    </p>
  </form>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php if (!empty($alertScript)): ?>
    <script><?= $alertScript ?></script>
    <?php endif; ?>
</body>
</html>