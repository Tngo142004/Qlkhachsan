<?php
// reviews_manage.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/connect.php'; // phải tạo $conn bằng mysqli_connect(...) hoặc new mysqli(...)
mysqli_set_charset($conn, 'utf8mb4');

// Map trạng thái -> label hiển thị
$statusLabels = [
    0 => '<span class="badge bg-warning text-dark">Chờ duyệt</span>',
    1 => '<span class="badge bg-success">Đã duyệt</span>',
];

// ------------------ XỬ LÝ POST (toggle / delete) ------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['action']) && !empty($_POST['id_danhgia'])) {
        $id = (int) $_POST['id_danhgia'];
        $action = $_POST['action'];

        if ($action === 'toggle') {
            // Toggle bằng 1 - trang_thai (áp dụng khi trang_thai là số 0/1)
            $stmt = mysqli_prepare($conn, "UPDATE danh_gia SET trang_thai = 1 - trang_thai WHERE id_danhgia = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            if (mysqli_stmt_execute($stmt)) {
                // Lấy giá trị mới để thông báo
                $res = mysqli_query($conn, "SELECT trang_thai FROM danh_gia WHERE id_danhgia = $id LIMIT 1");
                $r = mysqli_fetch_assoc($res);
                $_SESSION['msg'] = ((int)$r['trang_thai'] === 1) ? "✅ Duyệt thành công!" : "❎ Bỏ duyệt thành công!";
            } else {
                $_SESSION['msg'] = "⚠️ Lỗi khi cập nhật trạng thái.";
            }
            mysqli_stmt_close($stmt);
        }

        if ($action === 'delete') {
            $stmt = mysqli_prepare($conn, "DELETE FROM danh_gia WHERE id_danhgia = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['msg'] = "🗑️ Xóa đánh giá thành công!";
            } else {
                $_SESSION['msg'] = "⚠️ Lỗi khi xóa đánh giá.";
            }
            mysqli_stmt_close($stmt);
        }
    }
    // Redirect về trang reviews của dashboard để tránh resubmit và giữ URL sạch
    header("Location: staff_dashboard.php?page=reviews");
    exit;
}

// ------------------ LẤY DỮ LIỆU ------------------
$sql = "SELECT dg.*, nd.username 
        FROM danh_gia dg 
        LEFT JOIN nguoi_dung nd ON dg.id_nguoidung = nd.id_nguoidung
        ORDER BY dg.ngay_tao DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="container py-4">
  <h2 class="mb-4">Quản lý đánh giá</h2>

  <!-- Flash message -->
  <?php if (!empty($_SESSION['msg'])): ?>
    <div class="alert alert-info alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($_SESSION['msg']); unset($_SESSION['msg']); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>Người dùng</th>
        <th>Điểm</th>
        <th>Bình luận</th>
        <th>Ngày tạo</th>
        <th>Trạng thái</th>
        <th>Hành động</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= htmlspecialchars($row['username'] ?? 'Khách') ?></td>
            <td><?= str_repeat("⭐", (int)$row['diem']) ?></td>
            <td><?= nl2br(htmlspecialchars($row['binh_luan'])) ?></td>
            <td><?= htmlspecialchars($row['ngay_tao']) ?></td>

            <?php
              // Chuẩn hóa trạng thái (nếu DB là số 0/1)
              $raw = $row['trang_thai'] ?? 0;
              $status = is_numeric($raw) ? (int)$raw : 0;
            ?>

            <td><?= $statusLabels[$status] ?? '<span class="badge bg-secondary">Không rõ</span>' ?></td>
            <td>
              <!-- Form toggle -->
              <form method="post" action="staff_dashboard.php?page=reviews" class="d-inline">
                <input type="hidden" name="id_danhgia" value="<?= (int)$row['id_danhgia'] ?>">
                <button type="submit" name="action" value="toggle" class="btn btn-sm btn-primary">
                  <?= $status === 1 ? 'Bỏ duyệt' : 'Duyệt' ?>
                </button>
              </form>

              <!-- Form delete -->
              <form method="post" action="staff_dashboard.php?page=reviews" class="d-inline"
                    onsubmit="return confirm('Bạn có chắc muốn xóa đánh giá này?');">
                <input type="hidden" name="id_danhgia" value="<?= (int)$row['id_danhgia'] ?>">
                <button type="submit" name="action" value="delete" class="btn btn-sm btn-danger">Xóa</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="6" class="text-center">Chưa có đánh giá.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
