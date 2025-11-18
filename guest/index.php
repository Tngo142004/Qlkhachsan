<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Aurora Hotel - Khách sạn đẳng cấp từ 1956</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/lan.css">
</head>
<body>

<!-- HEADER -->
<header class="hero">
  <div class="navbar">
    <div class="logo">
      <img src="../uploads/logo.png" alt="Aurora Logo">
      <div>
        <span>Since 1956</span>
        <h2>Aurora<br><small>Hotel</small></h2>
      </div>
    </div>
    <nav>
      <ul>
        <li><a href="#" class="active">Trang chủ</a></li>
        <li><a href="#about">Giới thiệu</a></li>
        <li><a href="rooms.php">Phòng</a></li>
        <li><a href="services.php">Dịch vụ</a></li>
        <li><a href="contact.php">Liên hệ</a></li>
        <li><a href="login.php">Đăng nhập</a></li>
      </ul>
    </nav>
  </div>
  <div class="hero-content text-center text-white">
    <h1>Chào mừng đến <span>Aurora</span> Hotel</h1>
    <p>Trải nghiệm sự sang trọng & hiếu khách bậc nhất từ 1956</p>
    <a href="rooms.php" class="btn btn-primary btn-lg mt-3">Đặt phòng ngay</a>
  </div>
</header>

<!-- ABOUT -->
<section id="about" class="container py-5">
  <div class="row align-items-center">
    <div class="col-md-6">
      <h2>Về chúng tôi</h2>
      <p>Khách sạn Aurora được thành lập năm 1956, là biểu tượng của sự sang trọng và dịch vụ hoàn hảo. Chúng tôi tự hào mang đến cho khách hàng những trải nghiệm nghỉ dưỡng đẳng cấp, kết hợp giữa thiết kế tinh tế và tiện nghi hiện đại.</p>
      <ul>
        <li>Hơn 65 năm phục vụ du khách toàn cầu</li>
        <li>Vị trí trung tâm thành phố, view biển</li>
        <li>Đội ngũ nhân viên chuyên nghiệp, tận tâm</li>
      </ul>
    </div>
    <div class="col-md-6">
      <img src="../uploads/logo1.png" alt="Aurora Lobby" class="img-fluid rounded shadow">
    </div>
  </div>
</section>

<!-- ROOMS -->
<section id="rooms" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">Phòng nghỉ</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card shadow-sm">
          <img src="../uploads/index2.jpg" class="card-img-top" alt="Deluxe Room">
          <div class="card-body">
            <h5 class="card-title">Phòng Deluxe</h5>
            <p>Diện tích 35m², view thành phố, đầy đủ tiện nghi.</p>
            <a href="rooms.php" class="btn btn-outline-primary">Xem chi tiết</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm">
          <img src="../uploads/index3.jpg" class="card-img-top" alt="Suite">
          <div class="card-body">
            <h5 class="card-title">Suite hạng sang</h5>
            <p>60m², view biển, phòng khách riêng, bồn tắm jacuzzi.</p>
            <a href="rooms.php" class="btn btn-outline-primary">Xem chi tiết</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm">
          <img src="../uploads/index1.jpg" class="card-img-top" alt="Family Room">
          <div class="card-body">
            <h5 class="card-title">Phòng gia đình</h5>
            <p>50m², 2 giường đôi, phù hợp cho kỳ nghỉ gia đình.</p>
            <a href="rooms.php" class="btn btn-outline-primary">Xem chi tiết</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SERVICES -->
<!-- SERVICES -->
<section id="services" class="py-5">
  <div class="container">
    <h2 class="text-center mb-4">Dịch vụ nổi bật</h2>
    <div class="row g-4">
      <div class="col-md-6 d-flex">
        <img src="../uploads/spa.jpg" alt="Spa" class="img-fluid rounded me-3" style="width:150px;height:150px;object-fit:cover;">
        <div>
          <h5>Spa & Wellness</h5>
          <p>Thư giãn với dịch vụ spa chuyên nghiệp, phục hồi năng lượng và tinh thần.</p>
        </div>
      </div>
      <div class="col-md-6 d-flex">
        <img src="../uploads/ress.jpg" alt="Restaurant" class="img-fluid rounded me-3" style="width:150px;height:150px;object-fit:cover;">
        <div>
          <h5>Ẩm thực thượng hạng</h5>
          <p>Thưởng thức các món ăn tinh tế từ đầu bếp đạt giải thưởng quốc tế.</p>
        </div>
      </div>
    </div>

    <!-- Nút xem thêm dịch vụ -->
    <div class="text-center mt-4">
      <a href="services.php" class="btn btn-primary btn-lg">
        Xem tất cả dịch vụ
      </a>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<!-- TESTIMONIALS -->
<section id="testimonials" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">Khách hàng nói gì</h2>
    <div class="row">
      <?php
      require_once __DIR__ . '/connect.php';

      // Lấy 3 đánh giá gần nhất đã được duyệt
      $sql = "SELECT dg.*, nd.username 
              FROM danh_gia dg
              JOIN nguoi_dung nd ON dg.id_nguoidung = nd.id_nguoidung
              WHERE dg.trang_thai = 1
              ORDER BY dg.ngay_tao DESC
              LIMIT 3";
      $result = mysqli_query($conn, $sql);

      if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              echo '<div class="col-md-4">';
              echo '<blockquote class="blockquote">';
              echo '<p>“' . htmlspecialchars($row['binh_luan']) . '”</p>';
              echo '<footer class="blockquote-footer">' . htmlspecialchars($row['username']) 
                   . ' &nbsp; ' . str_repeat("⭐", (int)$row['diem']) . '</footer>';
              echo '</blockquote>';
              echo '</div>';
          }
      } else {
          echo '<p class="text-center">Chưa có đánh giá nào từ khách hàng.</p>';
      }
      ?>
    </div>
  </div>
</section>


<!-- CONTACT -->
<section id="contact" class="py-5">
  <div class="container">
    <h2 class="text-center mb-4">Liên hệ</h2>
    <div class="row">
      <div class="col-md-6">
        <h5>Địa chỉ</h5>
        <p>123 Đường Biển, TP. Nha Trang</p>
        <h5>Điện thoại</h5>
        <p>+84 123 456 789</p>
        <h5>Email</h5>
        <p>info@aurorahotel.com</p>
      </div>
      <div class="col-md-6">
        <iframe src="https://www.google.com/maps/embed?pb=..." width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
      </div>
    </div>
  </div>
</section>

<?php include('footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
