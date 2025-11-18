<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Nhan_vien') {
    echo "<script>alert('Bạn không có quyền truy cập!'); window.location='../admin/login.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Staff Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {margin:0;min-height:100vh;display:flex;font-family:Arial, sans-serif;background:#f8f9fa;}
    .sidebar {width:240px;background:#0d6efd;color:#fff;display:flex;flex-direction:column}
    .sidebar h2 {margin:0;padding:16px 20px;border-bottom:1px solid rgba(255,255,255,.25);font-size:18px}
    .sidebar a {color:#fff;text-decoration:none;padding:12px 20px;display:block;transition:.2s}
    .sidebar a:hover {background:rgba(0,0,0,.15)}
    .content {flex:1;padding:20px;overflow:auto}
    .logout {margin-top:auto;background:#dc3545;text-align:center}
    .logout:hover {background:#bb2d3b}
    table {width:100%;border-collapse:collapse;background:#fff;border-radius:6px;overflow:hidden;box-shadow:0 2px 6px rgba(0,0,0,.1)}
    th, td {padding:12px;border:1px solid #ddd;text-align:left}
    th {background:#f1f1f1}
  </style>
</head>
<body>
  <div class="sidebar">
    <h2>STAFF PANEL</h2>
    <a href="staff_dashboard.php?page=home"><i class="fa-solid fa-house"></i> Trang chủ</a>
    <a href="staff_dashboard.php?page=users"><i class="fa-solid fa-users"></i> Danh sách user</a>
    <a href="staff_dashboard.php?page=bookings"><i class="fa-solid fa-calendar-check"></i> Duyệt đặt phòng</a>
    <hr style="border-color:rgba(255,255,255,.25)">
    <a href="staff_dashboard.php?page=frontdesk"><i class="fa-solid fa-bell-concierge"></i> Lễ tân</a>
    <a href="staff_dashboard.php?page=cleaning"><i class="fa-solid fa-broom"></i> Lịch dọn phòng</a>
    <a href="staff_dashboard.php?page=issues"><i class="fa-solid fa-triangle-exclamation"></i> Báo cáo sự cố</a>
    <a href="staff_dashboard.php?page=prep"><i class="fa-solid fa-bed"></i> Chuẩn bị phòng</a>
    <a class="logout" href="controller.php?logout=1"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a>
  </div>

  <div class="content">
    <?php
      // nơi load nội dung từng trang con
      echo $content ?? "<h2>Chào mừng, ".htmlspecialchars($_SESSION['username'])."</h2>
                       <p>Chọn chức năng bên trái để làm việc.</p>";
    ?>
  </div>
</body>
</html>
