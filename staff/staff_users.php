<?php
require_once 'connect.php';

$sql = "SELECT id_nguoidung, username, email, so_dien_thoai, dia_chi, trang_thai, ngay_tao
        FROM nguoi_dung
        WHERE loai = 'Nguoi_dung'
        ORDER BY ngay_tao DESC";
$rs = $conn->query($sql);
?>
<h2>Danh sach user</h2>
<table border="1" cellpadding="8" cellspacing="0" style="width:100%;border-collapse:collapse">
  <thead>
    <tr style="background:#0d6efd;color:#fff">
      <th>ID</th><th>Username</th><th>Email</th><th>SDT</th><th>Dia chi</th><th>Trang thai</th><th>Ngay tao</th>
    </tr>
  </thead>
  <tbody>
  <?php if ($rs && $rs->num_rows): while($row = $rs->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id_nguoidung'] ?></td>
      <td><?= htmlspecialchars($row['username']) ?></td>
      <td><?= htmlspecialchars($row['email']) ?></td>
      <td><?= htmlspecialchars($row['so_dien_thoai']) ?></td>
      <td><?= htmlspecialchars($row['dia_chi']) ?></td>
      <td><?= htmlspecialchars($row['trang_thai']) ?></td>
      <td><?= $row['ngay_tao'] ?></td>
    </tr>
  <?php endwhile; else: ?>
    <tr><td colspan="7" style="text-align:center">Khong co user</td></tr>
  <?php endif; ?>
  </tbody>
</table>
