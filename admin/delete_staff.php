<?php
require_once 'connect.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    echo "<script>alert('ID không hợp lệ!'); window.location='staff_list.php';</script>";
    exit;
}

// Xóa nhân viên
$sql = "DELETE FROM nguoi_dung WHERE id_nguoidung = ? AND loai = 'Nhan_vien'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script>alert('Xóa nhân viên thành công!'); window.location='staff_list.php';</script>";
} else {
    echo "<script>alert('Lỗi khi xóa nhân viên!'); window.location='staff_list.php';</script>";
}
