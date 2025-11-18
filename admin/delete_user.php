<?php
require_once 'connect.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    die("ID không hợp lệ!");
}

// Xóa user
$stmt = $conn->prepare("DELETE FROM nguoi_dung WHERE id_nguoidung = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script>alert('Xóa thành công!'); window.location='ds_user.php';</script>";
} else {
    echo "<script>alert('Xóa thất bại!'); window.location='ds_user.php';</script>";
}
