<?php
session_start();
require_once 'model.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Vui lòng đăng nhập để tiếp tục'); window.location.href='../admin/login.php';</script>";
    exit();
}

if (!isset($_GET['id'])) {
    echo "<script>alert('Thiếu ID đặt phòng!'); history.back();</script>";
    exit();
}

$id_datphong = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Cập nhật trạng thái = Đã hủy (nếu của user và đang chờ xác nhận)
$sql = "UPDATE dat_phong 
        SET trang_thai = 'Đã hủy' 
        WHERE id_datphong = ? AND id_nguoidung = ? AND trang_thai = 'Chờ xác nhận'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id_datphong, $user_id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo "<script>alert('Đã hủy đơn đặt phòng thành công!'); window.location.href='my_bookings.php';</script>";
} else {
    echo "<script>alert('Không thể hủy đơn này!'); window.location.href='my_bookings.php';</script>";
}
