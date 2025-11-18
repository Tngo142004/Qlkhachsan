<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/helpers.php'; // để dùng current_user_id()


// Lấy id người dùng (nếu có đăng nhập)
$id_nguoidung = current_user_id();


if (isset($_POST['submit_review']) && $id_nguoidung) {
    $diem = (int) $_POST['diem'];
    $binh_luan = mysqli_real_escape_string($conn, $_POST['binh_luan']);

    $sql = "INSERT INTO danh_gia (id_nguoidung, diem, binh_luan, trang_thai, ngay_tao) 
            VALUES ('$id_nguoidung', $diem, '$binh_luan', 0, NOW())";

    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success'>Cảm ơn bạn đã đánh giá!</div>";
    } else {
        $message = "<div class='alert alert-danger'> Lỗi: " . mysqli_error($conn) . "</div>";
    }
}
?>
<?php include __DIR__ . '/nav.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Đánh giá khách hàng - Aurora Hotel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/styles.css">
  <link rel="stylesheet" href="../css/nav.css">
  <link rel="stylesheet" href="../css/footer.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="container py-5">
  <h2 class="text-center mb-4">Đánh giá khách hàng</h2>

  <!-- Thông báo sau khi gửi -->
  <?php if (!empty($message)) echo $message; ?>

  <!-- Form đánh giá -->
  <?php if ($id_nguoidung): ?>
    <div class="card mb-4 shadow-sm">
      <div class="card-body">
        <h5 class="card-title">Để lại đánh giá</h5>
        <form method="post" action="">
          <div class="mb-3">
            <label class="form-label">Điểm (1-5)</label>
            <select name="diem" class="form-select" required>
              <option value="5">⭐️⭐️⭐️⭐️⭐️</option>
              <option value="4">⭐️⭐️⭐️⭐️</option>
              <option value="3">⭐️⭐️⭐️</option>
              <option value="2">⭐️⭐️</option>
              <option value="1">⭐️</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Bình luận</label>
            <textarea name="binh_luan" class="form-control" rows="3" required></textarea>
          </div>
          <button type="submit" name="submit_review" class="btn btn-primary">Gửi</button>
        </form>
      </div>
    </div>
  <?php else: ?>
    <p class="text-center">⚠️ Vui lòng <a href="login.php">đăng nhập</a> để đánh giá.</p>
  <?php endif; ?>

  <!-- Danh sách đánh giá -->
  <?php
  $sql = "SELECT dg.*, nd.username 
          FROM danh_gia dg 
          JOIN nguoi_dung nd ON dg.id_nguoidung = nd.id_nguoidung
          WHERE dg.trang_thai = 1
          ORDER BY dg.ngay_tao DESC";

  $result = mysqli_query($conn, $sql);

  if (mysqli_num_rows($result) > 0) {
      echo '<div class="list-group">';
      while ($row = mysqli_fetch_assoc($result)) {
          echo '<div class="list-group-item">';
          echo '<h6>' . e($row['username']) . ' - ' . str_repeat("⭐", $row['diem']) . '</h6>';
          echo '<p>' . nl2br(e($row['binh_luan'])) . '</p>';
          echo '<small class="text-muted">Ngày: ' . $row['ngay_tao'] . '</small>';
          echo '</div>';
      }
      echo '</div>';
  } else {
      echo "<p class='text-center'>Chưa có đánh giá nào.</p>";
  }
  ?>
</div>

<?php include __DIR__ . '/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
