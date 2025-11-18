<?php
require_once 'connect.php'; // file kết nối DB
require_once 'model.php';   // file model

// --- Giới hạn tổng số phòng random ---
$total_random = 32;

// --- Cấu hình phân trang ---
$limit = 6; // số phòng hiển thị mỗi trang
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// --- Lấy 32 phòng ngẫu nhiên trước ---
$all_sql = "SELECT * FROM rooms ORDER BY RAND() LIMIT $total_random";
$all_result = $conn->query($all_sql);

$rooms = [];
if ($all_result && $all_result->num_rows > 0) {
    while ($row = $all_result->fetch_assoc()) {
        $rooms[] = $row;
    }
}

// --- Tính phân trang cho 32 phòng này ---
$total_rooms = count($rooms);
$total_pages = ceil($total_rooms / $limit);

// --- Cắt mảng theo trang ---
$rooms_page = array_slice($rooms, $offset, $limit);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Danh sách phòng</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .room-card img {
        height: 200px;
        object-fit: cover;
        width: 100%;
    }
    .btn-book {
        display: inline-block;
        background-color: #ffc107; /* vàng */
        color: #000;
        font-weight: bold;
        text-align: center;
        padding: 10px;
        border-radius: 8px;
        text-decoration: none;
        transition: background-color 0.3s ease;
    }
    .btn-book:hover {
        background-color: #f8bbd0; /* hồng nhạt */
        color: #000;
    }
  </style>
  <link rel="stylesheet" href="../css/styles.css" type="text/css">
  <link rel="stylesheet" href="../css/nav.css" type="text/css">
  <link rel="stylesheet" href="../css/footer.css" type="text/css">
</head>
<body>
<?php include('nav.php'); ?>
<div class="container my-4">
  <h2 class="text-center mb-4">Danh sách phòng đặc trưng</h2>
  <div class="row g-4">
    <?php if (!empty($rooms_page)): ?>
        <?php foreach ($rooms_page as $row): ?>
          <div class="col-md-4">
            <div class="card room-card shadow-sm">
              <img src="../uploads/<?php echo htmlspecialchars($row['hinh_anh']); ?>" class="card-img-top" alt="Ảnh phòng">
              <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($row['ten_phong']); ?></h5>
                <p class="card-text"><?php echo htmlspecialchars($row['mo_ta']); ?></p>
                <p class="text-danger fw-bold"><?php echo number_format($row['gia']); ?> VNĐ/đêm</p>
                <a href="xacnhandatphong.php?id=<?php echo $row['id_phong']; ?>" class="btn-book w-100">Đặt phòng</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-center">Không có phòng nào.</p>
    <?php endif; ?>
  </div>

  <!-- Phân trang -->
  <nav aria-label="Page navigation" class="mt-4">
    <ul class="pagination justify-content-center">
      <?php if ($page > 1): ?>
        <li class="page-item">
          <a class="page-link" href="?page=<?php echo $page - 1; ?>">Trước</a>
        </li>
      <?php endif; ?>

      <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
          <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
        </li>
      <?php endfor; ?>

      <?php if ($page < $total_pages): ?>
        <li class="page-item">
          <a class="page-link" href="?page=<?php echo $page + 1; ?>">Tiếp</a>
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
