<?php
require_once 'connect.php';

// Chỉ cho phép nhân viên truy cập
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Nhan_vien') {
    echo "<script>alert('Bạn không có quyền truy cập!'); window.location='../admin/login.php';</script>";
    exit;
}

// Lấy danh sách đặt phòng
$sql = "SELECT dp.id_datphong, dp.id_phong, r.ten_phong,
               dp.id_nguoidung, u.username,
               dp.ngay_nhan, dp.ngay_tra, dp.trang_thai
        FROM dat_phong dp
        JOIN rooms r ON dp.id_phong = r.id_phong
        JOIN nguoi_dung u ON dp.id_nguoidung = u.id_nguoidung
        ORDER BY dp.ngay_nhan DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Duyệt đặt phòng</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
        background: #f8f9fa;
    }
    h1 {
        margin: 30px 0;
        font-weight: bold;
        text-align: center;
        color: #333;
    }
    .table-wrapper {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        margin-bottom: 40px;
    }
    table th, table td {
        text-align: center;
        vertical-align: middle !important;
    }
    table th {
        background: #e9ecef;
    }
    .btn-sm {
        min-width: 70px;
    }
  </style>
</head>
<body>

<div class="container">
    <h1>Duyệt đặt phòng</h1>

    <div class="table-wrapper">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Phòng</th>
                        <th>Người đặt</th>
                        <th>Ngày nhận</th>
                        <th>Ngày trả</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id_datphong'] ?></td>
                                <td><?= htmlspecialchars($row['ten_phong']) ?></td>
                                <td><?= htmlspecialchars($row['username']) ?></td>
                                <td><?= $row['ngay_nhan'] ?></td>
                                <td><?= $row['ngay_tra'] ?></td>
                                <td>
                                    <span class="badge 
                                        <?= $row['trang_thai'] == 'Đã duyệt' ? 'bg-success' : 
                                            ($row['trang_thai'] == 'Đã hủy' ? 'bg-danger' : 'bg-secondary') ?>">
                                        <?= htmlspecialchars($row['trang_thai']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a class="btn btn-success btn-sm" href="approve_booking.php?id=<?= $row['id_datphong'] ?>">
                                        <i class="fa fa-check"></i> Duyệt
                                    </a>
                                    <a class="btn btn-danger btn-sm ms-2" href="reject_booking.php?id=<?= $row['id_datphong'] ?>">
                                        <i class="fa fa-times"></i> Hủy
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center">Không có đặt phòng nào.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
