<?php
require_once 'connect.php';
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Nhan_vien') {
    echo "<script>alert('Bạn không có quyền!'); window.location='../admin/login.php';</script>";
    exit;
}

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $conn->prepare("UPDATE dat_phong SET trang_thai = 'Da_duyet' WHERE id_datphong = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo "<script>alert('Duyệt đặt phòng thành công!'); window.location='staff_dashboard.php?page=bookings';</script>";
    } else {
        echo "<script>alert('Lỗi khi duyệt!'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('ID không hợp lệ!'); window.history.back();</script>";
}

