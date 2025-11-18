<?php
session_start();

// Chỉ cho phép Admin truy cập
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Admin') {
    echo "<script>alert('Bạn không có quyền truy cập!'); window.location='login.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            min-height: 100vh;
            margin: 0;
        }
        .sidebar {
            background: #0066cc;
            color: #fff;
            padding: 20px 0;
            width: 240px;
            display: flex;
            flex-direction: column;
        }
        .sidebar h2 {
            font-size: 20px;
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.3);
            padding-bottom: 10px;
        }
        .sidebar a {
            display: block;
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            transition: background 0.3s;
        }
        .sidebar a:hover {
            background: rgba(0,0,0,0.2);
        }
        .content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }
        .logout {
            margin-top: auto;
            display: block;
            background: red;
            color: white;
            padding: 8px 20px;
            text-align: center;
            border-radius: 4px;
            text-decoration: none;
        }
        .logout:hover {
            background: darkred;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>ADMIN PANEL</h2>
    <a href="admin_dashboard.php?page=product_list"><i class="fas fa-bed"></i> Danh sách phòng</a>
    <a href="admin_dashboard.php?page=add_room"><i class="fas fa-plus-circle"></i> Thêm phòng</a>
    <hr>
    <a href="admin_dashboard.php?page=staff_list"><i class="fas fa-users"></i> Danh sách nhân viên</a>
    <a href="admin_dashboard.php?page=themnhanvien"><i class="fas fa-user-plus"></i> Thêm nhân viên</a>
    <hr>
    <a href="admin_dashboard.php?page=user_list"><i class="fas fa-user-friends"></i> Danh sách người dùng</a>
    <hr>
    <hr>
    <a href="admin_dashboard.php?page=doanhthu"><i class="fas fa-user-friends"></i> Danh thu</a>
    <hr>
    <a class="logout" href="controller.php?logout=1"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
</div>

<div class="content">
    <?php
    $page = $_GET['page'] ?? 'home';

    switch ($page) {
        case 'product_list':
            include 'product_select.php';
            break;
        case 'add_room':
            include 'product.php';
            break;
        case 'staff_list':
            include 'staff_list.php';
            break;
        case 'themnhanvien':
            include 'themnhanvien.php';
            break;
        case 'user_list':
            include 'ds_user.php';
            break;
            case 'doanhthu':
            include '../staff/doanhthu.php';
            break;
       default:
    echo "
    <div style='background:#fff; padding:30px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1);'>
        <h1 style='margin:0; color:#0066cc;'>👋 Chào mừng, " . htmlspecialchars($_SESSION['username']) . "!</h1>
        <p style='color:#555; font-size:16px; margin-top:10px;'>Chọn chức năng bên trái để quản lý hệ thống.</p>
    </div>
    ";
    break;

    }
    ?>
</div>

</body>
</html>
