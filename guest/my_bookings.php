<?php
session_start();
require_once 'model.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Vui lòng đăng nhập để tiếp tục'); window.location.href='../admin/login.php';</script>";
    exit();
}

// Tạo model
$roomModel = new RoomModel($conn);

// Lấy danh sách đặt phòng của user hiện tại
$user_id = $_SESSION['user_id'];
$sql = "SELECT dp.id_datphong, r.ten_phong, r.loai_phong,
               dp.ngay_nhan, dp.ngay_tra, dp.phuong_thuc_tt, dp.trang_thai
        FROM dat_phong dp
        JOIN rooms r ON dp.id_phong = r.id_phong
        WHERE dp.id_nguoidung = ?
        ORDER BY dp.id_datphong DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đơn đặt phòng của tôi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/styles.css">
  <link rel="stylesheet" href="../css/nav.css">
  <link rel="stylesheet" href="../css/footer.css">
  <style>
    html, body {
      height: 100%;
    }
    body {
      display: flex;
      flex-direction: column;
    }
    main {
      flex: 1; /* đẩy footer xuống dưới */
    }
    </style>
</head>
<body>
<?php include 'nav.php'; ?>

<div class="container mt-4">
  <h3 class="mb-3">Đơn đặt phòng của tôi</h3>

  <table class="table table-bordered table-hover">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>Phòng</th>
        <th>Loại phòng</th>
        <th>Ngày nhận</th>
        <th>Ngày trả</th>
        <th>Phương thức thanh toán</th>
        <th>Trạng thái</th>
        <th>Thao tác</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result->num_rows > 0): ?>
        <?php $i=1; while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($row['ten_phong']) ?></td>
            <td><?= htmlspecialchars($row['loai_phong']) ?></td>
            <td><?= htmlspecialchars($row['ngay_nhan']) ?></td>
            <td><?= htmlspecialchars($row['ngay_tra']) ?></td>
            <td><?= htmlspecialchars($row['phuong_thuc_tt']) ?></td>
            <td>
              <?php if ($row['trang_thai'] === "Chờ xác nhận"): ?>
                <span class="badge bg-warning text-dark">Chờ xác nhận</span>
              <?php elseif ($row['trang_thai'] === "Đã duyệt"): ?>
                <span class="badge bg-success">Đã duyệt</span>
              <?php elseif ($row['trang_thai'] === "Đã hủy"): ?>
                <span class="badge bg-danger">Đã hủy</span>
              <?php else: ?>
                <span class="badge bg-secondary"><?= htmlspecialchars($row['trang_thai']) ?></span>
              <?php endif; ?>
            </td>
            <td>
              <?php if ($row['trang_thai'] === "Chờ xác nhận"): ?>
                <a href="cancel_booking.php?id=<?= $row['id_datphong'] ?>" 
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Bạn có chắc muốn hủy đơn này?');">
                  ❌ Hủy
                </a>
              <?php else: ?>
                --
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr>
          <td colspan="8" class="text-center">Bạn chưa có đơn đặt phòng nào</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include 'footer.php'; ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
