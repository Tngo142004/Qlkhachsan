<?php
session_start();
require_once 'connect.php'; // file kết nối CSDL

// Nhúng các file PHPMailer
require __DIR__ . '/../PHPMailer-master/PHPMailer-master/src/Exception.php';
require __DIR__ . '/../PHPMailer-master/PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/../PHPMailer-master/PHPMailer-master/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    if (empty($email)) {
        echo "<div class='alert alert-danger'>Vui lòng nhập email!</div>";
        exit;
    }

    // 1. Kiểm tra email có tồn tại trong DB không
    $stmt = $conn->prepare("SELECT id_nguoidung, username FROM nguoi_dung WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $stmt->close();

        // 2. Tạo mật khẩu mới ngẫu nhiên
        $newPassword = substr(str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 10);
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

        // 3. Cập nhật mật khẩu mới vào DB
        $update = $conn->prepare("UPDATE nguoi_dung SET mat_khau = ?, ngay_cap_nhat = NOW() WHERE id_nguoidung = ?");
        $update->bind_param("si", $hashedPassword, $user['id_nguoidung']);
        $update->execute();
        $update->close();

        // 4. Gửi email bằng PHPMailer
        $mail = new PHPMailer(true);

        try {
            // Cấu hình SMTP
            $mail->isSMTP();
            $mail->CharSet    = 'UTF-8';
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'tngo67664@gmail.com';     // Gmail của bạn
            $mail->Password   = 'aalnewzwjlineabz';        // App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Người gửi & người nhận
            $mail->setFrom('tngo67664@gmail.com', 'Hotel Booking System');
            $mail->addAddress($email, $user['username']);

            // Nội dung email
            $mail->isHTML(true);
            $mail->Subject = 'Cập nhật mật khẩu mới';
            $mail->Body    = "
                <h3>Xin chào {$user['username']},</h3>
                <p>Hệ thống đã tạo cho bạn một mật khẩu mới:</p>
                <p style='font-size:18px;color:blue;'><b>{$newPassword}</b></p>
                <p>Vui lòng đăng nhập và đổi lại mật khẩu để đảm bảo an toàn.</p>
            ";

            $mail->send();
            echo "<div class='alert alert-success'>✅ Mật khẩu mới đã được gửi đến email của bạn.</div>";

        } catch (Exception $e) {
            echo "<div class='alert alert-danger'>❌ Không thể gửi email. Lỗi: {$mail->ErrorInfo}</div>";
        }

    } else {
        echo "<div class='alert alert-warning'>⚠️ Email không tồn tại trong hệ thống!</div>";
    }
}
?>
