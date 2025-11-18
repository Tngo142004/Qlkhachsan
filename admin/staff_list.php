<?php
require_once 'connect.php';
$result = $conn->query("SELECT * FROM nguoi_dung WHERE loai = 'Nhan_vien'");
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<h2 class="text-center text-primary mt-3">Danh sách nhân viên</h2>

<table class="table table-bordered table-hover align-middle shadow-sm mt-3">
  <thead class="table-dark text-center">
    <tr>
      <th>ID</th>
      <th>Tên</th>
      <th>Email</th>
      <th>Số điện thoại</th>
      <th>Địa chỉ</th>
      <th>Trạng thái</th>
      <th>Ngày tạo</th>
      <th>Hành động</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td class="text-center"><?= $row['id_nguoidung'] ?></td>
        <td><?= htmlspecialchars($row['username']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['so_dien_thoai']) ?></td>
        <td><?= htmlspecialchars($row['dia_chi']) ?></td>
        <td class="text-center">
  <?php
    $status = $row['trang_thai'];
    $badgeClass = ($status == 'Hoạt động') ? 'bg-success' : 'bg-danger';
  ?>
  <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($status) ?></span>
</td>

        <td><?= $row['ngay_tao'] ?></td>
        <td class="text-center">
          <a href="edit_staff.php?id=<?= $row['id_nguoidung'] ?>" class="btn btn-sm btn-warning">Sửa</a>
          <a href="delete_staff.php?id=<?= $row['id_nguoidung'] ?>" 
             class="btn btn-sm btn-danger"
             onclick="return confirm('Bạn có chắc muốn xóa nhân viên này?');">
             Xóa
          </a>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
