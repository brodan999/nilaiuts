<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Suzuki</title>
  <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/sb-admin-2.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/login-style.css') ?>" rel="stylesheet">
</head>
<body>

  <!-- Logo di luar kotak login -->
  <div class="logo-wrapper text-center">
    <img src="<?= base_url('assets/img/abc.png') ?>" alt="Logo Abc">
  </div>

  <!-- Kotak login -->
  <div class="login-box">
    <h5 class="text-gray-900 font-weight-bold mb-4">Selamat datang di Universitas ABC!</h5>

    <?php if($this->session->flashdata('error')): ?>
      <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('auth/login') ?>">
      <div class="form-group">
        <input type="text" name="username" class="form-control form-control-user" placeholder="Username" required>
      </div>
      <div class="form-group input-group">
        <input type="password" name="password" id="password" class="form-control form-control-user" placeholder="Password" required>
        <div class="input-group-append">
          <span class="input-group-text">
            <i class="fas fa-eye" id="eyeIcon" onclick="togglePassword()" style="cursor:pointer;"></i>
          </span>
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-user btn-block">Login</button>
    </form>
  </div>

  <!-- Scripts -->
  <script>
    function togglePassword() {
      const pwd = document.getElementById("password");
      const icon = document.getElementById("eyeIcon");
      if (pwd.type === "password") {
        pwd.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
      } else {
        pwd.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
      }
    }
  </script>

  <script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/sb-admin-2.min.js') ?>"></script>

</body>
</html>
