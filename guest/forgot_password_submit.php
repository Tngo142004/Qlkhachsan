<?php
session_start();
require_once 'connect.php';

// Nhúng PHPMailer
require __DIR__ . '/../PHPMailer-master/PHPMailer-master/src/Exception.php';
require __DIR__ . '/../PHPMailer-master/PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/../PHPMailer-master/PHPMailer-master/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = ""; // biến để hiển thị thông báo

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    if (empty($email)) {
        $message = "<div class='alert alert-danger'>Vui lòng nhập email!</div>";
    } else {
        $stmt = $conn->prepare("SELECT id_nguoidung, username FROM nguoi_dung WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $stmt->close();

            $newPassword = substr(str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 10);
            $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

            $update = $conn->prepare("UPDATE nguoi_dung SET mat_khau = ?, ngay_cap_nhat = NOW() WHERE id_nguoidung = ?");
            $update->bind_param("si", $hashedPassword, $user['id_nguoidung']);
            $update->execute();
            $update->close();

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->CharSet    = 'UTF-8';
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'tngo67664@gmail.com';
                $mail->Password   = 'aalnewzwjlineabz';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                $mail->setFrom('tngo67664@gmail.com', 'Aurora Hotel');
                $mail->addAddress($email, $user['username']);

                $mail->isHTML(true);
                $mail->Subject = 'Cập nhật mật khẩu mới';
                $mail->Body    = "
                    <h3>Xin chào {$user['username']},</h3>
                    <p>Hệ thống đã tạo cho bạn mật khẩu mới:</p>
                    <p style='font-size:18px;color:blue;'><b>{$newPassword}</b></p>
                    <p>Vui lòng đăng nhập và đổi lại mật khẩu để đảm bảo an toàn.</p>
                ";

                $mail->send();
                $message = "<div class='alert alert-success'>✅ Mật khẩu mới đã được gửi đến email của bạn.</div>";
            } catch (Exception $e) {
                $message = "<div class='alert alert-danger'>❌ Không thể gửi email. Lỗi: {$mail->ErrorInfo}</div>";
            }
        } else {
            $message = "<div class='alert alert-warning'>⚠️ Email không tồn tại trong hệ thống!</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quên mật khẩu - Aurora Hotel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/styles.css">
  <link rel="stylesheet" href="../css/nav.css">
  <link rel="stylesheet" href="../css/footer.css">
</head>
<body>
  <?php include('nav.php'); ?>

  <main class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm rounded-3">
          <div class="card-body">
            <h3 class="text-center mb-4">Quên mật khẩu</h3>
            <?= $message ?>
            <a href="quenmatkhau.php" class="btn btn-secondary w-100 mt-3">Quay lại</a>
          </div>
        </div>
      </div>
    </div>
  </main>

  <?php include('footer.php'); ?>
</body>
</html>
