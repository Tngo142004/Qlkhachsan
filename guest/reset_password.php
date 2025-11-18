<?php
require_once 'connect.php';

if (!isset($_GET['token'])) {
    die("Thiếu token!");
}

$token = $_GET['token'];

// Kiểm tra token còn hạn không
$stmt = $conn->prepare("SELECT * FROM nguoidung WHERE reset_token=? AND reset_expires > NOW()");
$stmt->bind_param("s", $token);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    die("Liên kết không hợp lệ hoặc đã hết hạn.");
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đặt lại mật khẩu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
  <h3>Đặt lại mật khẩu</h3>
  <form action="reset_password_submit.php" method="POST">
    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
    <label class="form-label">Mật khẩu mới</label>
    <input type="password" name="password" class="form-control" required>
    <button class="btn btn-success mt-3">Cập nhật mật khẩu</button>
  </form>
</body>
</html>
