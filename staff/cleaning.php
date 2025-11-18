<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Chỉ cho nhân viên vào
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Nhan_vien') {
    echo "<script>alert('Bạn không có quyền truy cập!'); window.location='../admin/login.php';</script>";
    exit;
}

// Kết nối CSDL
require_once __DIR__ . '../connect.php';

// Lấy username nhân viên đang đăng nhập
$username = $_SESSION['username'];

// Lấy id nhân viên từ bảng nguoi_dung
$sql_nv = "SELECT id_nguoidung FROM nguoi_dung WHERE username = '$username' AND loai = 'Nhan_vien'";
$res_nv = $conn->query($sql_nv);
$nhanvien = $res_nv ? $res_nv->fetch_assoc() : null;
$id_nv = $nhanvien ? $nhanvien['id_nguoidung'] : 0;

// Lấy danh sách công việc dọn phòng
$sql = "SELECT d.id_don, r.ten_phong, r.loai_phong, d.ngay_yeu_cau, d.ngay_hoan_thanh, d.trang_thai, d.ghi_chu
        FROM don_phong d
        JOIN rooms r ON d.id_phong = r.id_phong
        WHERE d.id_nhanvien = $id_nv
        ORDER BY d.ngay_yeu_cau DESC";
$rs = $conn->query($sql);
?>

<h2 class="table-title">Danh sách công việc dọn phòng</h2>
<table border="1" cellpadding="8" cellspacing="0" style="width:100%;border-collapse:collapse;background:#fff;box-shadow:0 2px 6px rgba(0,0,0,0.1)">
  <thead>
    <tr style="background:#0d6efd;color:#fff">
      <th>ID</th>
      <th>Phòng</th>
      <th>Loại phòng</th>
      <th>Ngày yêu cầu</th>
      <th>Ngày hoàn thành</th>
      <th>Trạng thái</th>
      <th>Ghi chú</th>
      <th>Hành động</th>
    </tr>
  </thead>
  <tbody>
  <?php if ($rs && $rs->num_rows): while($row = $rs->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id_don'] ?></td>
      <td><?= htmlspecialchars($row['ten_phong']) ?></td>
      <td><?= htmlspecialchars($row['loai_phong']) ?></td>
      <td><?= $row['ngay_yeu_cau'] ?></td>
      <td><?= $row['ngay_hoan_thanh'] ?: '-' ?></td>
      <td><?= $row['trang_thai'] ?></td>
      <td><?= htmlspecialchars($row['ghi_chu']) ?></td>
      <td>
        <?php if ($row['trang_thai'] === 'Chờ xử lý'): ?>
          <a href="xuly_donphong.php?id=<?= $row['id_don'] ?>&action=start" class="btn-approve">Bắt đầu</a>
        <?php elseif ($row['trang_thai'] === 'Đang dọn'): ?>
          <a href="xuly_donphong.php?id=<?= $row['id_don'] ?>&action=done" class="btn-approve">Hoàn thành</a>
        <?php else: ?>
          -
        <?php endif; ?>
      </td>
    </tr>
  <?php endwhile; else: ?>
    <tr><td colspan="8" style="text-align:center">Bạn chưa có công việc dọn phòng nào.</td></tr>
  <?php endif; ?>
  </tbody>
</table>
