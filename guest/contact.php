<?php
session_start();
require_once 'connect.php';
require_once 'model.php';

// --- Controller xử lý khi submit ---
if (isset($_POST['contact_submit'])) {
    $id_nguoidung = $_SESSION['id_nguoidung'] ?? null; 
    $ho_ten   = $_POST['ho_ten'] ?? '';
    $email    = $_POST['email'] ?? '';
    $tieu_de  = $_POST['tieu_de'] ?? '';
    $noi_dung = $_POST['noi_dung'] ?? '';

    if ($ho_ten && $email && $tieu_de && $noi_dung) {
        $contactModel = new Contact($conn); 
        if ($contactModel->addContact($ho_ten, $email, $tieu_de, $noi_dung)) {
            $_SESSION['message'] = "Gửi yêu cầu thành công!";
        } else {
            $_SESSION['message'] = "Gửi yêu cầu thất bại!";
        }
    } else {
        $_SESSION['message'] = "Vui lòng nhập đầy đủ thông tin!";
    }

    header("Location: contact.php");
    exit;
}
?>

<?php include __DIR__ . '/nav.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Liên hệ hỗ trợ</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/styles.css" type="text/css">
<link rel="stylesheet" href="../css/nav.css" type="text/css">
<link rel="stylesheet" href="../css/footer.css" type="text/css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
  
<body>

<div class="container-fluid py-4">
  <div class="row">
    <div class="col-lg-8 mx-auto">
      <h3 class="text-center mb-4">Liên hệ hỗ trợ</h3>

      <?php if (!empty($_SESSION['message'])): ?>
        <div class="alert alert-info text-center">
          <?= $_SESSION['message']; unset($_SESSION['message']); ?>
        </div>
      <?php endif; ?>

      <form method="POST" class="bg-light p-4 rounded shadow-sm">
        <div class="mb-3">
          <label class="form-label">Họ tên</label>
          <input name="ho_ten" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Chủ đề</label>
          <input name="tieu_de" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Nội dung</label>
          <textarea name="noi_dung" class="form-control" rows="6" required></textarea>
        </div>
        <button type="submit" name="contact_submit" class="btn btn-primary w-100">Gửi yêu cầu</button>
      </form>
    </div>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
