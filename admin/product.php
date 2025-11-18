<?php include('controller.php') ?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Thêm Phòng Mới</title>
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
    <div id="page-content-wrapper" class="p-4">
      <h2 class="mb-4">Thêm Phòng Mới</h2>
      <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label for="ten_phong" class="form-label">Tên phòng</label>
          <input type="text" class="form-control" id="ten_phong" name="ten_phong" required>
        </div>

        <div class="mb-3">
          <label for="loai_phong" class="form-label">Loại phòng</label>
          <input type="text" class="form-control" id="loai_phong" name="loai_phong" required>
        </div>

        <div class="mb-3">
          <label for="gia" class="form-label">Giá / đêm</label>
          <input type="number" class="form-control" id="gia" name="gia" required>
        </div>

        <div class="mb-3">
          <label for="hinh_anh" class="form-label">Hình ảnh</label>
          <input type="file" class="form-control" id="hinh_anh" name="hinh_anh" required>
        </div>

        <div class="mb-3">
          <label for="mo_ta" class="form-label">Mô tả</label>
          <textarea class="form-control" id="mo_ta" name="mo_ta" rows="4" required></textarea>
        </div>

        <div class="mb-3">
          <label for="trang_thai" class="form-label">Trạng thái</label>
          <select class="form-select" name="trang_thai" required>
            <option value="Trống">Trống</option>
            <option value="Đã đặt">Đang thuê</option>
            <option value="Đang bảo trì">Đang bảo trì</option>
          </select>
        </div>

        <div class="mb-3">
          <label for="so_nguoi_toi_da" class="form-label">Số người tối đa</label>
          <input type="number" class="form-control" id="so_nguoi_toi_da" name="so_nguoi_toi_da" required>
        </div>
        <div class="mb-3">
          <label for="so_giuong" class="form-label">Số giường</label>
          <input type="number" class="form-control" id="so_giuong" name="so_giuong" required>
        </div>

        <button type="submit" name="add_room" class="btn btn-success">Thêm phòng</button>
      </form>
    </div>
  </div>
</body>
</html>
