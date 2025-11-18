<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quên mật khẩu - Aurora Hotel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/styles.css" type="text/css">
  <link rel="stylesheet" href="../css/nav.css" type="text/css">
  <link rel="stylesheet" href="../css/footer.css" type="text/css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <?php include('nav.php'); ?>

  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm rounded-3">
          <div class="card-body">
            <h3 class="text-center mb-4">Quên mật khẩu</h3>
            <form action="forgot_password_submit.php" method="POST">
              <div class="mb-3">
                <label class="form-label">Email đăng ký</label>
                <input type="email" name="email" class="form-control" placeholder="Nhập email của bạn" required>
              </div>
              <button type="submit" class="btn btn-primary w-100">
                <i class="fa fa-envelope"></i> Gửi mật khẩu mới
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include('footer.php'); ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
