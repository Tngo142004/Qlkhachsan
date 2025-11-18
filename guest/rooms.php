<?php
require_once 'controller.php';
require_once 'connect.php';
require_once 'model.php';
// --- Xử lý bộ lọc ---
$filters = [];
if (!empty($_GET['loai_phong'])) {
    $filters['loai_phong'] = $_GET['loai_phong'];
}
if (!empty($_GET['so_nguoi'])) {
    $filters['so_nguoi'] = $_GET['so_nguoi'];
}
if (!empty($_GET['so_giuong'])) {
    $filters['so_giuong'] = $_GET['so_giuong'];
}

// --- Phân trang ---
$roomsPerPage = 16; // số phòng mỗi trang
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $roomsPerPage;

// Lấy tổng số phòng để tính tổng trang
$totalRooms = $roomModel->countRooms($filters); // bạn cần viết hàm countRooms trong model
$totalPages = ceil($totalRooms / $roomsPerPage);

// Lấy danh sách phòng theo trang
$rooms = $roomModel->getRoomsPaginated($filters, $roomsPerPage, $offset);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Aurora Hotel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/styles.css" type="text/css">
  <link rel="stylesheet" href="../css/nav.css" type="text/css">
  <link rel="stylesheet" href="../css/footer.css" type="text/css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<?php include('nav.php'); ?>

<div class="banner">
  <div class="banner-overlay">
    <h1 class="mb-3">Trải nghiệm kỳ nghỉ tuyệt vời</h1>
    <p>Combo khách sạn - vé máy bay - đưa đón sân bay giá tốt nhất</p>
    <form class="search-form shadow mt-4" method="GET">
      <div>
        <label class="form-label">Loại phòng</label>
        <select class="form-select" name="loai_phong">
          <option value="">-- Bất kỳ --</option>
          <option value="Suite" <?= ($_GET['loai_phong'] ?? '') == 'Suite' ? 'selected' : '' ?>>Suite</option>
          <option value="VIP" <?= ($_GET['loai_phong'] ?? '') == 'VIP' ? 'selected' : '' ?>>VIP</option>
          <option value="Cao cấp" <?= ($_GET['loai_phong'] ?? '') == 'Cao cấp' ? 'selected' : '' ?>>Cao cấp</option>
          <option value="Tiêu chuẩn" <?= ($_GET['loai_phong'] ?? '') == 'Tiêu chuẩn' ? 'selected' : '' ?>>Tiêu chuẩn</option>
        </select>
        <input type="date" class="form-control" name="ngay_nhan" required value="<?= $_GET['ngay_nhan'] ?? '' ?>">
        <input type="date" class="form-control" name="ngay_tra" required value="<?= $_GET['ngay_tra'] ?? '' ?>">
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
          <img src="../uploads/<?= htmlspecialchars($room['hinh_anh']) ?>" 
               class="card-img-top" 
               alt="<?= htmlspecialchars($room['ten_phong']) ?>" 
               style="height: 180px; object-fit: cover;">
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
            <form action="xacnhandatphong.php" method="POST">
              <input type="hidden" name="room_id" value="<?= $room['id_phong'] ?>">
              <input type="hidden" name="ngay_nhan" value="<?= $_GET['ngay_nhan'] ?? '' ?>">
              <input type="hidden" name="ngay_tra" value="<?= $_GET['ngay_tra'] ?? '' ?>">
              <button type="submit" class="btn btn-warning w-100">Đặt phòng</button>
            </form>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Pagination -->
  <nav>
    <ul class="pagination justify-content-center">
      <?php if ($page > 1): ?>
        <li class="page-item">
          <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">&laquo;</a>
        </li>
      <?php endif; ?>

      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
          <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>">
            <?= $i ?>
          </a>
        </li>
      <?php endfor; ?>

      <?php if ($page < $totalPages): ?>
        <li class="page-item">
          <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">&raquo;</a>
        </li>
      <?php endif; ?>
    </ul>
  </nav>
</div>

<?php include('footer.php'); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
