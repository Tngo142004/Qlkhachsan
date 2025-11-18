<?php
require_once 'connect.php';

// Lấy danh sách phòng chưa được đặt hoặc đã trả
$sql = "SELECT r.id_phong, r.ten_phong, r.loai_phong, r.gia
        FROM rooms r
        WHERE r.id_phong NOT IN (
            SELECT dp.id_phong
            FROM dat_phong dp
            WHERE dp.trang_thai = 'Đã duyệt'
              AND NOW() BETWEEN dp.ngay_nhan AND dp.ngay_tra
        )";

$result = $conn->query($sql);
?>
<div class="container mt-4">
    <h2 class="text-center">Danh sách phòng trống</h2>
    <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
            <tr>
                <th>ID Phòng</th>
                <th>Tên phòng</th>
                <th>Loại phòng</th>
                <th>Giá</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id_phong'] ?></td>
                        <td><?= htmlspecialchars($row['ten_phong']) ?></td>
                        <td><?= htmlspecialchars($row['loai_phong']) ?></td>
                        <td><?= number_format($row['gia'], 0, ',', '.') ?> VND</td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">Không có phòng trống</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
