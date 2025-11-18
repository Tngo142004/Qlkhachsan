<?php
require_once 'connect.php';
// Lấy danh sách tất cả người dùng
$sql = "SELECT id_nguoidung, username, email, so_dien_thoai, dia_chi, loai, trang_thai, ngay_tao 
        FROM nguoi_dung 
        WHERE loai = 'Nguoi_dung'
        ORDER BY ngay_tao DESC";
$result = $conn->query($sql);
?>

<h2>Danh sách người dùng</h2>

<table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse: collapse;">
    <thead>
        <tr style="background-color:#0066cc; color:white;">
            <th>ID</th>
            <th>Tên đăng nhập</th>
            <th>Email</th>
            <th>SĐT</th>
            <th>Địa chỉ</th>
            <th>Loại tài khoản</th>
            <th>Trạng thái</th>
            <th>Ngày tạo</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id_nguoidung'] ?></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['so_dien_thoai']) ?></td>
                    <td><?= htmlspecialchars($row['dia_chi']) ?></td>
                    <td><?= htmlspecialchars($row['loai']) ?></td>
                    <td><?= htmlspecialchars($row['trang_thai']) ?></td>
                    <td><?= $row['ngay_tao'] ?></td>
                    <td>
                        <a href="edit_user.php?id=<?= $row['id_nguoidung'] ?>" style="color:blue;">Sửa</a> | 
                        <a href="delete_user.php?id=<?= $row['id_nguoidung'] ?>" style="color:red;" onclick="return confirm('Bạn có chắc muốn xóa?');">Xóa</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="9" style="text-align:center;">Không có người dùng nào.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
