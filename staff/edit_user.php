<?php
require_once 'connect.php';

// Lấy ID từ URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    echo "<script>alert('ID không hợp lệ!'); window.location='ds_user.php';</script>";
    exit;
}

// Lấy thông tin người dùng
$sql = "SELECT * FROM nguoi_dung WHERE id_nguoidung = $id AND loai = 'Nguoi_dung'";
$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    echo "<script>alert('Người dùng không tồn tại!'); window.location='ds_user.php';</script>";
    exit;
}

$user = $result->fetch_assoc();

// Cập nhật khi submit
if (isset($_POST['update_user'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $sdt = trim($_POST['so_dien_thoai']);
    $diachi = trim($_POST['dia_chi']);
    $trangthai = $_POST['trang_thai'];

    $update_sql = "UPDATE nguoi_dung 
                   SET username = ?, email = ?, so_dien_thoai = ?, dia_chi = ?, trang_thai = ? 
                   WHERE id_nguoidung = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("sssssi", $username, $email, $sdt, $diachi, $trangthai, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Cập nhật thành công!'); window.location='ds_user.php';</script>";
    } else {
        echo "<script>alert('Lỗi khi cập nhật!');</script>";
    }
}
?>

<h2>Sửa thông tin người dùng</h2>
<form method="post">
    <label>Tên đăng nhập:</label>
    <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required><br><br>

    <label>Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required><br><br>

    <label>Số điện thoại:</label>
    <input type="text" name="so_dien_thoai" value="<?= htmlspecialchars($user['so_dien_thoai']) ?>" required><br><br>

    <label>Địa chỉ:</label>
    <input type="text" name="dia_chi" value="<?= htmlspecialchars($user['dia_chi']) ?>" required><br><br>

    <label>Trạng thái:</label>
    <select name="trang_thai">
        <option value="Hoat_dong" <?= $user['trang_thai'] === 'Hoat_dong' ? 'selected' : '' ?>>Hoạt động</option>
        <option value="Khoa" <?= $user['trang_thai'] === 'Khoa' ? 'selected' : '' ?>>Khóa</option>
    </select><br><br>

    <button type="submit" name="update_user">Cập nhật</button>
</form>
