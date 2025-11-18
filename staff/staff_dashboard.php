<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Nhan_vien') {
    echo "<script>alert('Bạn không có quyền truy cập!'); window.location='../admin/login.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Bảng điều khiển nhân viên</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/staff.css" type="text/css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../css/slie_bar.css" type="text/css">
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h2>NHÂN VIÊN</h2>
    <a href="staff_dashboard.php?page=home"><i class="fa-solid fa-house"></i> Trang chủ</a>
    <a href="staff_dashboard.php?page=users"><i class="fa-solid fa-users"></i> Khách hàng</a>
    <a href="staff_dashboard.php?page=bookings"><i class="fa-solid fa-calendar-check"></i> Đặt phòng</a>
    <a href="staff_dashboard.php?page=available"><i class="fa-solid fa-door-open"></i> Phòng trống</a>
    <a href="staff_dashboard.php?page=revenue"><i class="fa-solid fa-dollar-sign"></i> Doanh thu</a>
    <a href="staff_dashboard.php?page=reviews"><i class="fa-solid fa-dollar-sign"></i> Duyệt đánh giá</a>
    <a href="staff_dashboard.php?page=xulyyeucau"><i class="fa-solid fa-dollar-sign"></i> Xử lý yêu cầu</a>
    <a href="staff_dashboard.php?page=frontdesk"><i class="fa-solid fa-bell-concierge"></i> Lễ tân</a> -->
     <a href="staff_dashboard.php?page=cleaning"><i class="fa-solid fa-broom"></i> Dọn phòng</a>
    <a href="staff_dashboard.php?page=issues"><i class="fa-solid fa-triangle-exclamation"></i> Sự cố</a>
    <a href="staff_dashboard.php?page=prep"><i class="fa-solid fa-bed"></i> Chuẩn bị</a>
    <hr style="border-color:rgba(255,255,255,.25)">
    <a class="logout" href="controller.php?logout=1"><i class="fa-solid fa-right-from-bracket"></i> Thoát</a>
  </div>

  <!-- Content -->
  <div class="content">
 <?php
  $page = $_GET['page'] ?? 'home';
  switch ($page) {
    case 'users':
      include 'khachhang.php'; 
      break;
    case 'bookings':
      include 'datphong.php'; 
      break;
    case 'available':
      include 'phongtrong.php'; 
      break;
    case 'reviews':
      include 'reviews_manage.php'; 
      break;
    case 'revenue':
      include 'doanhthu.php'; 

      break;
      case 'xulyyeucau':
      include 'xulyyeucau.php'; 
      
      break;
    case 'frontdesk':
      include 'letan.php'; 
      break;
    case 'cleaning':
      include 'cleaning.php'; 
      break;
    case 'issues':
      include 'suco.php'; 
      break;
    case 'prep':
      include 'chuanbi.php'; 
      break;
    default:
      echo "<h2>Chào mừng, ".htmlspecialchars($_SESSION['username'])."</h2>";
      echo "<p>Chọn chức năng bên trái để làm việc </p>";
  }
?>

  </div>
</body>
</html>
