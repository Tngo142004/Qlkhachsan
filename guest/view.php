<?php
require_once '../admin/model.php';
$model = new RoomModel();

// Kiểm tra ngày đến và ngày đi có được chọn hay chưa
if (empty($_GET['ngay_den']) || empty($_GET['ngay_di'])) {
    echo "<script>alert('Vui lòng chọn ngày đến và ngày đi.'); window.location.href='index.php';</script>";
    exit();
}

$filters = [
    'loai_phong' => $_GET['loai_phong'] ?? '',
    'so_nguoi' => $_GET['so_nguoi'] ?? '',
    'so_giuong' => $_GET['so_giuong'] ?? ''
];
$rooms = $model->getrooms($filters);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Aurora Hotel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body, html { margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
    .banner { background: url('../uploads/bannner1.jpg') no-repeat center center; background-size: cover; height: 500px; position: relative; color: white; }
    .banner-overlay { background-color: rgba(0, 0, 0, 0.45); height: 100%; display: flex; flex-direction: column; justify-content: center; text-align: center; padding: 0 1rem; }
    .search-form { max-width: 960px; margin: 2rem auto 0 auto; background: rgba(255, 255, 255, 0.9); border-radius: 10px; padding: 1.5rem; display: flex; flex-wrap: wrap; gap: 1rem; }
    .search-form input, .search-form select { width: 100%; }
    @media (min-width: 768px) { .search-form > div { flex: 1; } }
    .search-form .btn { background-color: #FF9900; color: #fff; padding: 0.75rem 1.5rem; }
    .navbar { background-color: violet !important; }
    footer { font-size: 0.9rem; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="../uploads/logo1.png" alt="Logo" width="40" height="40" class="me-2">
      <strong>Aurora Hotel</strong>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="#">Trang chủ</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Phòng</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Ưu đãi</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Đăng nhập</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Đăng ký</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="banner">
  <div class="banner-overlay">
    <h1 class="mb-3">Trải nghiệm kỳ nghỉ tuyệt vời</h1>
    <p>Combo khách sạn - vé máy bay - đưa đón sân bay giá tốt nhất</p>
    <form class="search-form shadow mt-4"  method="GET">
      <div>
        <label class="form-label">Loại phòng</label>
        <select class="form-select" name="loai_phong">
          <option value="">-- Bất kỳ --</option>
          <option value="Suite" <?= ($_GET['loai_phong'] ?? '') == 'Suite' ? 'selected' : '' ?>>Suite</option>
          <option value="VIP" <?= ($_GET['loai_phong'] ?? '') == 'VIP' ? 'selected' : '' ?>>VIP</option>
          <option value="Cao cấp" <?= ($_GET['loai_phong'] ?? '') == 'Cao cấp' ? 'selected' : '' ?>>Cao cấp</option>
          <option value="Tiêu chuẩn" <?= ($_GET['loai_phong'] ?? '') == 'Tiêu chuẩn' ? 'selected' : '' ?>>Tiêu chuẩn</option>
        </select>
        <input type="date" class="form-control" name="ngay_den" required value="<?= $_GET['ngay_den'] ?? '' ?>">
        <input type="date" class="form-control" name="ngay_di" required value="<?= $_GET['ngay_di'] ?? '' ?>">
        <input type="number" class="form-control" name="so_nguoi" min="1" max="10" value="<?= $_GET['so_nguoi'] ?? '' ?>">
        <select class="form-select" name="so_giuong">
          <option value="">-- Bất kỳ --</option>
          <option value="1" <?= ($_GET['so_giuong'] ?? '') == '1' ? 'selected' : '' ?>>1 giường</option>
          <option value="2" <?= ($_GET['so_giuong'] ?? '') == '2' ? 'selected' : '' ?>>2 giường</option>
          <option value="3" <?= ($_GET['so_giuong'] ?? '') == '3' ? 'selected' : '' ?>>3 giường</option>
          <option value="4" <?= ($_GET['so_giuong'] ?? '') == '4' ? 'selected' : '' ?>>4 giường</option>
          <option value="5" <?= ($_GET['so_giuong'] ?? '') == '5' ? 'selected' : '' ?>>Giường đôi</option>
        </select>
      </div>
      <div class="d-flex align-items-end">
        <button type="submit" class="btn">Tìm</button>
      </div>
    </form>
  </div>
</div>

<div class="container my-5">
  <h2 class="text-center mb-4">Danh sách phòng</h2>
  <div class="row">
    <?php foreach ($rooms as $room): ?>
      <div class="col-md-3 mb-4">
        <div class="card h-100 shadow-sm">
          <img src="../uploads/<?= htmlspecialchars($room['hinh_anh']) ?>" class="card-img-top" alt="<?= htmlspecialchars($room['ten_phong']) ?>" style="height: 180px; object-fit: cover;">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($room['ten_phong']) ?></h5>
            <p class="card-text">
              <strong>Loại:</strong> <?= htmlspecialchars($room['loai_phong']) ?><br>
              <strong>Giá:</strong> <?= number_format($room['gia']) ?> VND<br>
              <strong>Trạng thái:</strong> <?= htmlspecialchars($room['trang_thai']) ?><br>
              <strong>Số người tối đa:</strong> <?= htmlspecialchars($room['so_nguoi_toi_da']) ?><br>
              <strong>Số giường:</strong> <?= htmlspecialchars($room['so_giuong']) ?><br>
            </p>
            <p class="card-text"><?= htmlspecialchars($room['mo_ta']) ?></p>
            <form action="datphong.php" method="POST">
              <input type="hidden" name="room_id" value="<?= $room['id'] ?>">
              <input type="hidden" name="ngay_den" value="<?= $_GET['ngay_den'] ?>">
              <input type="hidden" name="ngay_di" value="<?= $_GET['ngay_di'] ?>">
              <button type="submit" class="btn btn-warning w-100">Đặt phòng</button>
            </form>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<footer class="bg-light pt-5 pb-3 mt-5 border-top">
  <div class="container">
    <div class="d-flex justify-content-start align-items-center mt-4">
      <img src="images/vietnam-flag.png" alt="VN Flag" width="25" class="me-2">
      <span>VND</span>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
