<?php
session_start();
require_once 'model.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Vui lòng đăng nhập để tiếp tục'); window.location.href='../admin/login.php';</script>";
    exit();
}

// Tạo object model
$userModel = new User_DOAN($conn);
$roomModel = new RoomModel($conn);

// Biến lưu dữ liệu
$room = null;
$user = null;
$room_id = '';
$ngay_nhan = '';
$ngay_tra = '';

// Nếu xác nhận đặt phòng (submit form lần 2)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_booking'])) {
    $room_id   = $_POST['room_id'] ?? '';
    $ngay_nhan = $_POST['ngay_nhan'] ?? '';
    $ngay_tra  = $_POST['ngay_tra'] ?? '';
    $payment   = $_POST['payment_method'] ?? '';

    if (empty($room_id) || empty($ngay_nhan) || empty($ngay_tra) || empty($payment)) {
        echo "<script>alert('Vui lòng nhập đầy đủ thông tin!'); history.back();</script>";
        exit();
    }

    // Lấy dữ liệu phòng và user
    $room = $roomModel->getRoomById($room_id);
    $user = $userModel->getUserById($_SESSION['user_id']);

    if (!$room || !$user) {
        echo "<script>alert('Không tìm thấy dữ liệu phòng hoặc người dùng.'); history.back();</script>";
        exit();
    }

    // Mapping phương thức thanh toán sang tiếng Việt
    $map_payment = [
        'tienmat'     => 'Thanh toán tại quầy',
        'chuyenkhoan' => 'Chuyển khoản ngân hàng',
        'the'         => 'Thẻ tín dụng/ghi nợ',
        'momo'        => 'Ví MoMo'
    ];
    $payment_text = $map_payment[$payment] ?? 'Không rõ';

    // Lưu vào DB
    $stmt = $conn->prepare("INSERT INTO dat_phong (id_nguoidung, id_phong, ngay_nhan, ngay_tra, phuong_thuc_tt, trang_thai) 
                            VALUES (?, ?, ?, ?, ?, 'Chờ xác nhận')");
    $stmt->bind_param("iisss", $_SESSION['user_id'], $room_id, $ngay_nhan, $ngay_tra, $payment_text);

    if ($stmt->execute()) {
        echo "<script>alert('Đặt phòng thành công!'); window.location.href='my_bookings.php';</script>";
        exit();
    } else {
        echo "<script>alert('Có lỗi xảy ra khi đặt phòng!'); history.back();</script>";
        exit();
    }
}
// Nếu chỉ mới từ rooms.php sang (submit lần 1)
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_id   = $_POST['room_id'] ?? '';
    $ngay_nhan = $_POST['ngay_nhan'] ?? '';
    $ngay_tra  = $_POST['ngay_tra'] ?? '';

    if (empty($room_id) || empty($ngay_nhan) || empty($ngay_tra)) {
        echo "<script>alert('Vui lòng nhập đầy đủ thông tin!'); history.back();</script>";
        exit();
    }

    $room = $roomModel->getRoomById($room_id);
    $user = $userModel->getUserById($_SESSION['user_id']);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Xác nhận đặt phòng</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/styles.css">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/styles.css" type="text/css">
  <link rel="stylesheet" href="../css/nav.css" type="text/css">
  <link rel="stylesheet" href="../css/footer.css" type="text/css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php include 'nav.php'; ?>

<div class="container mt-4">
  <div class="booking-container p-4 shadow rounded bg-light">
    <h3 class="mb-3">Xác nhận đặt phòng</h3>

    <p><strong>Phòng:</strong> <?= $room['ten_phong'] ?> - <?= $room['loai_phong'] ?></p>
    <p><strong>Giá:</strong> <?= number_format($room['gia']) ?> VND</p>
    <p><strong>Ngày nhận:</strong> <?= $ngay_nhan ?> | <strong>Ngày trả:</strong> <?= $ngay_tra ?></p>
    <hr>
    <p><strong>Khách hàng:</strong> <?= $user['username'] ?> | <?= $user['email'] ?></p>

    <form action="xacnhandatphong.php" method="POST">
      <input type="hidden" name="room_id" value="<?= $room_id ?>">
      <input type="hidden" name="ngay_nhan" value="<?= $ngay_nhan ?>">
      <input type="hidden" name="ngay_tra" value="<?= $ngay_tra ?>">

      <div class="mb-3">
        <label for="payment_method" class="form-label">Phương thức thanh toán</label>
        <select name="payment_method" id="payment_method" class="form-select" required>
          <option value="">-- Chọn phương thức --</option>
          <option value="tienmat">💵 Thanh toán tại quầy</option>
          <option value="chuyenkhoan">🏦 Chuyển khoản ngân hàng</option>
          <option value="the">💳 Thẻ tín dụng/ghi nợ</option>
          <option value="momo">📱 Ví MoMo</option>
        </select>
      </div>

      <button type="submit" name="confirm_booking" class="btn btn-success">
        ✅ Xác nhận đặt phòng
      </button>
    </form>
  </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
