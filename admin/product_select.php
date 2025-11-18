<?php
require_once 'model.php'; // Đường dẫn đến class RoomModel

$roomModel = new RoomModel();
$rooms = $roomModel->getAllRooms();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Danh sách phòng</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="css/styles.css" type="text/css">
  <link rel="stylesheet" href="css/auth.css" type="text/css">
  <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            min-height: 100vh;
            margin: 0;
        }
        .sidebar {
            background: #0066cc;
            color: #fff;
            padding: 20px;
            width: 220px;
        }
        .sidebar h2 {
            font-size: 18px;
            margin-bottom: 20px;
        }
        .sidebar a {
            display: block;
            color: #fff;
            text-decoration: none;
            padding: 8px 0;
        }
        .sidebar a:hover {
            text-decoration: underline;
        }
        .content {
            flex: 1;
            padding: 20px;
        }
        .logout {
            margin-top: 20px;
            display: inline-block;
            background: red;
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
        }
    </style>
</head>
<body>


    <!-- Nội dung chính -->
    <main class="col-md-10 p-4">
      <h2 class="mb-4">Danh sách phòng</h2>
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
          <tr>
            <th>Tên phòng</th>
            <th>Loại phòng</th>
            <th>Giá</th>
            <th>Ảnh</th>
            <th>Mô tả</th>
            <th>Trạng thái</th>
            <th>Số người tối đa</th>
            <th>Số giường</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($rooms as $room): ?>
          <tr>
            <td><?= htmlspecialchars($room['ten_phong']) ?></td>
            <td><?= htmlspecialchars($room['loai_phong']) ?></td>
            <td><?= number_format($room['gia'], 0, ',', '.') ?> đ</td>
            <td>
              <?php if (!empty($room['hinh_anh'])): ?>
                <img src="../uploads/<?= htmlspecialchars($room['hinh_anh']) ?>" width="100" alt="Hình phòng">
              <?php else: ?>
                <span>Không có ảnh</span>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($room['mo_ta']) ?></td>
            <td><?= htmlspecialchars($room['trang_thai']) ?></td>
            <td><?= htmlspecialchars($room['so_nguoi_toi_da']) ?></td>
            <td><?= htmlspecialchars($room['so_giuong']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </main>
  </div>
</div>
</body>
</html>
