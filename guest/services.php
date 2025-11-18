<?php
// guest/services.php
require_once __DIR__ . '/helpers.php';
include __DIR__ . '/nav.php';
include __DIR__ . '/connect.php'; // file kết nối CSDL
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dịch vụ - Aurora Hotel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/styles.css" type="text/css">
  <link rel="stylesheet" href="../css/nav.css" type="text/css">
  <link rel="stylesheet" href="../css/footer.css" type="text/css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container py-5">
  <h2 class="text-center mb-4">Dịch vụ tại Aurora Hotel</h2>
  <p class="text-center mb-5">Tận hưởng các tiện ích và dịch vụ cao cấp được thiết kế để mang lại trải nghiệm tốt nhất cho bạn.</p>

  <div class="row g-4">
    <?php
    // Truy vấn dữ liệu dịch vụ
    $sql = "SELECT * FROM dich_vu WHERE trang_thai = 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="col-md-4">
              <div class="card h-100 shadow-sm">
                <img src="../uploads/<?php echo htmlspecialchars($row['hinh_anh']); ?>" 
                     class="card-img-top" alt="<?php echo htmlspecialchars($row['ten_dv']); ?>">
                <div class="card-body">
                  <h5 class="card-title"><?php echo htmlspecialchars($row['ten_dv']); ?></h5>
                  <p class="card-text"><?php echo htmlspecialchars($row['mo_ta_ngan']); ?></p>
                  <a href="service_detail.php?id=<?php echo $row['id_dv']; ?>" class="btn btn-primary">Xem chi tiết</a>

                </div>
              </div>
            </div>
            <?php
        }
    } else {
        echo "<p class='text-center'>Hiện chưa có dịch vụ nào được thêm.</p>";
    }
    ?>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
