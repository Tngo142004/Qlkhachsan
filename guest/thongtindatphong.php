<?php
session_start();
require_once 'model.php';
$model = new RoomModel();

$user_id = $_SESSION['user_id'];
$bookings = $model->getBookingsByUser($user_id); // cần viết trong model

echo "<h3>Thông tin các đơn đặt phòng</h3>";
foreach ($bookings as $b) {
    echo "<div class='border p-3 mb-2'>";
    echo "<strong>Phòng:</strong> {$b['ten_phong']} ({$b['loai_phong']})<br>";
    echo "<strong>Ngày nhận:</strong> {$b['ngay_nhan']} - <strong>Ngày trả:</strong> {$b['ngay_tra']}<br>";
    echo "<strong>Trạng thái:</strong> {$b['trang_thai']}";
    echo "</div>";
}
?>
