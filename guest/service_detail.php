<?php
// guest/service_detail.php
include __DIR__ . '/connect.php'; // kết nối CSDL
include __DIR__ . '/nav.php';

// Lấy id dịch vụ từ URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT * FROM dich_vu WHERE id_dv = $id AND trang_thai = 'hoat_dong'";
$result = mysqli_query($conn, $sql);
$service = mysqli_fetch_assoc($result);

if (!$service) {
    echo "<div class='container py-5'><h3>Dịch vụ không tồn tại hoặc đã ngừng hoạt động.</h3></div>";
    include __DIR__ . '/footer.php';
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($service['ten_dv']); ?> - Aurora Hotel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/styles.css" type="text/css">
  <link rel="stylesheet" href="../css/nav.css" type="text/css">
  <link rel="stylesheet" href="../css/footer.css" type="text/css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container py-5">
  <div class="row">
    <div class="col-md-6">
      <img src="../uploads/<?php echo htmlspecialchars($service['hinh_anh']); ?>" 
           class="img-fluid rounded shadow-sm" 
           alt="<?php echo htmlspecialchars($service['ten_dv']); ?>">
    </div>
    <div class="col-md-6">
      <h2><?php echo htmlspecialchars($service['ten_dv']); ?></h2>
      <p class="text-muted"><?php echo htmlspecialchars($service['mo_ta_ngan']); ?></p>
      <hr>
      <p><?php echo nl2br(htmlspecialchars($service['mo_ta_chi_tiet'])); ?></p>
      <a href="services.php" class="btn btn-secondary mt-3">← Quay lại danh sách dịch vụ</a>
    </div>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
