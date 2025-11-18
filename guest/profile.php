<?php
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/helpers.php';
require_login();
$uid = current_user_id();

// Lấy thông tin
$stmt = $conn->prepare("SELECT username,email,so_dien_thoai,dia_chi FROM nguoi_dung WHERE id_nguoidung=?");
$stmt->bind_param('i', $uid);
$stmt->execute();
$info = $stmt->get_result()->fetch_assoc();

// Cập nhật
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_profile'])) {
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    $stmt = $conn->prepare("UPDATE nguoi_dung SET email=?, so_dien_thoai=?, dia_chi=?, ngay_cap_nhat=NOW() WHERE id_nguoidung=?");
    $stmt->bind_param('sssi', $email, $phone, $address, $uid);
    $ok = $stmt->execute();
    if ($ok) {
        header('Location: ' . BASE_URL . '/guest/profile.php?updated=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hồ sơ cá nhân</title>
    <link rel="stylesheet" href="../css/styles.css" type="text/css">
    <link rel="stylesheet" href="../css/nav.css" type="text/css">
    <link rel="stylesheet" href="../css/footer.css" type="text/css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include __DIR__ . '/nav.php'; ?>

<div class="container my-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Hồ sơ cá nhân</h4>
            <button id="editBtn" class="btn btn-light btn-sm">Chỉnh sửa</button>
        </div>
        <div class="card-body">
            <?php if (isset($_GET['updated'])): ?>
                <div class="alert alert-success">Cập nhật thành công!</div>
            <?php endif; ?>

            <form method="post" id="profileForm">
                <div class="mb-3">
                    <label class="form-label"><strong>Tên đăng nhập:</strong></label>
                    <input type="text" class="form-control" value="<?= e($info['username'] ?? '') ?>" disabled>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email:</label>
                    <input id="email" type="email" name="email" class="form-control editable" 
                           value="<?= e($info['email'] ?? '') ?>" required disabled>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Số điện thoại:</label>
                    <input id="phone" type="text" name="phone" class="form-control editable" 
                           value="<?= e($info['so_dien_thoai'] ?? '') ?>" required disabled>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Địa chỉ:</label>
                    <input id="address" type="text" name="address" class="form-control editable" 
                           value="<?= e($info['dia_chi'] ?? '') ?>" required disabled>
                </div>

                <button type="submit" name="save_profile" id="saveBtn" class="btn btn-success d-none">Lưu thay đổi</button>
                <button type="button" id="cancelBtn" class="btn btn-secondary d-none">Hủy</button>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(function(){
    $("#editBtn").click(function(){
        $(".editable").prop("disabled", false);
        $("#saveBtn, #cancelBtn").removeClass("d-none");
        $(this).hide();
    });

    $("#cancelBtn").click(function(){
        $(".editable").prop("disabled", true);
        $("#saveBtn, #cancelBtn").addClass("d-none");
        $("#editBtn").show();
    });
});
</script>

</body>
</html>
