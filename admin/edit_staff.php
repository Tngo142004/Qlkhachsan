<?php
require_once 'connect.php';

// Lấy ID nhân viên từ URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    echo "<script>alert('ID không hợp lệ!'); window.location='staff_list.php';</script>";
    exit;
}

// Lấy thông tin nhân viên
$sql = "SELECT * FROM nguoi_dung WHERE id_nguoidung = $id AND loai = 'Nhan_vien'";
$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    echo "<script>alert('Nhân viên không tồn tại!'); window.location='staff_list.php';</script>";
    exit;
}

$staff = $result->fetch_assoc();

// Cập nhật khi submit form
if (isset($_POST['update_staff'])) {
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
        echo "<script>alert('Cập nhật nhân viên thành công!'); window.location='staff_list.php';</script>";
    } else {
        echo "<script>alert('Lỗi khi cập nhật!');</script>";
    }
}
?>

<h2>Sửa thông tin nhân viên</h2>
<form method="post">
    <label>Tên nhân viên:</label>
    <input type="text" name="username" value="<?= htmlspecialchars($staff['username']) ?>" required><br><br>

    <label>Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($staff['email']) ?>" required><br><br>

    <label>Số điện thoại:</label>
    <input type="text" name="so_dien_thoai" value="<?= htmlspecialchars($staff['so_dien_thoai']) ?>" required><br><br>

    <label>Địa chỉ:</label>
    <input type="text" name="dia_chi" value="<?= htmlspecialchars($staff['dia_chi']) ?>" required><br><br>

    <label>Trạng thái:</label>
    <select name="trang_thai">
        <option value="Hoat_dong" <?= $staff['trang_thai'] === 'Hoat_dong' ? 'selected' : '' ?>>Hoạt động</option>
        <option value="Khoa" <?= $staff['trang_thai'] === 'Khoa' ? 'selected' : '' ?>>Khóa</option>
    </select><br><br>

    <button type="submit" name="update_staff">Cập nhật</button>
</form>
