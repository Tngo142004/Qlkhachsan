<?php
require_once 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Tìm user theo token
    $stmt = $conn->prepare("SELECT * FROM nguoidung WHERE reset_token=? AND reset_expires > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user) {
        // Update mật khẩu + xóa token
        $stmt = $conn->prepare("UPDATE nguoidung SET mat_khau=?, reset_token=NULL, reset_expires=NULL WHERE id_nguoidung=?");
        $stmt->bind_param("si", $password, $user['id_nguoidung']);
        $stmt->execute();

        echo "Mật khẩu đã được cập nhật thành công. <a href='login.php'>Đăng nhập</a>";
    } else {
        echo "Liên kết không hợp lệ hoặc đã hết hạn.";
    }
}
