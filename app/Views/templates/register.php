<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng ký</title>
  <link rel="stylesheet" href="<?= base_url('public/assets/css/') ?>styles.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/htmx.org@2.0.11/dist/htmx.min.js" ></script>
  
</head>
<body>

  <form method="post">
    <h2>Đăng ký tài khoản</h2>

    <div class="form-group">
      <label for="username">Username</label>
      <input type="text" id="username" name="name" placeholder="Nhap ho ten..." required>
    </div>

    <div class="form-group">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" placeholder="Nhap email..." required>
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Nhap mat khau..." required>
    </div>

    <div class="form-group">
      <label for="confirm_password">Nhập lại Password</label>
      <input type="password" id="confirm_password" name="confirm_password" placeholder="Nhap lai mat khau..." required>
      <small id="pass-error" style="color: #dc3545; display: none; margin-top: 5px; font-size: 13px;">
    Mật khẩu nhập lại không khớp!
  </small>
    </div>

    <button type="submit">Dang ky</button>
    <p class="form-footer" style="margin: 20px;">
      Có tài khoản? <a href="<?= base_url('login/') ?>">đăng nhập</a>
    </p>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const pass = document.getElementById('password');
    const confirmPass = document.getElementById('confirm_password');
    const passError = document.getElementById('pass-error');
    const form = document.querySelector('form');

    function checkMatch() {
      if (!confirmPass.value) {
        passError.style.display = 'none';
        return true;
      }
      const ok = pass.value === confirmPass.value;
      passError.style.display = ok ? 'none' : 'block';
      return ok;
    }

    pass?.addEventListener('input', checkMatch);
    confirmPass?.addEventListener('input', checkMatch);
    form?.addEventListener('submit', (e) => {
      if (!checkMatch()) e.preventDefault();
    });
  </script>

  <?php if ($alertScript !== ''): ?>
    <script><?= $alertScript ?></script>
  <?php endif; ?>
</body>
</html>