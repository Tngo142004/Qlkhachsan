<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!-- Navbar kiểu Traveloka -->
<nav class="navbar navbar-expand-lg navbar-light border-bottom" style="background-color: #fff;">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="../uploads/logo1.png" alt="Logo" width="40" height="40" class="me-2">
      <strong>Aurora Hotel</strong>
    </a>

    <!-- Nút thu gọn khi màn hình nhỏ -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse" id="navbarContent">
      <!-- Menu trái -->
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.php">Khách sạn</a></li>
        <!-- <li class="nav-item"><a class="nav-link" href="#">Vé máy bay</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Vé xe khách</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Đưa đón sân bay</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Cho thuê xe</a></li> -->
        <li class="nav-item"><a class="nav-link" href="dsphong_hot.php">Phòng đặc trưng  </a></li>
         <li class="nav-item"><a class="nav-link" href="rooms.php">Danh sách phòng </a></li>
        <li class="nav-item"><a class="nav-link" href="services.php">Dịch vụ</a></li>

      </ul>

      <!-- Menu phải -->
      <ul class="navbar-nav">
        <!-- Dropdown Hỗ trợ -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="supportDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Hỗ trợ
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="supportDropdown">
            <li>
              <a class="dropdown-item d-flex align-items-center" href="help.php">
                <i class="bi bi-question-circle me-2"></i> Trợ giúp
              </a>
            </li>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="contact.php">
                <i class="bi bi-chat-dots me-2"></i> Liên hệ chúng tôi
              </a>
            </li>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="reviews.php">
                <i class="bi bi-envelope me-2"></i> Đánh giá
              </a>
            </li>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="">
                <i class="bi bi-envelope me-2"></i> Hộp thư của tôi
              </a>
            </li>
          </ul>
        </li>

        <?php if (isset($_SESSION['user_id'])): ?>
          <!-- Nếu đã đăng nhập -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
              <?php if (isset($_SESSION['username'])): ?>
    👋 Xin chào <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
<?php else: ?>
    👋 Xin chào <strong></strong>
<?php endif; ?>

            </a>  
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="my_bookings.php">Đơn của tôi</a></li>
              <li><a class="dropdown-item" href="profile.php">Trang cá nhân</a></li>
              <li><a class="dropdown-item" href="change_password.php">Đổi mật khẩu</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="logout.php">Đăng xuất</a></li>
            </ul>
          </li>
        <?php else: ?>
          <!-- Nếu chưa đăng nhập -->
          <li class="nav-item">
            <a class="btn btn-outline-primary me-2" href="login.php">Đăng nhập</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-primary" href="login.php">Đăng ký</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Bootstrap Icons & JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
