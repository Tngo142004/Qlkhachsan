<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'connect.php';
require_once 'model.php';

// Xử lý khi gửi trả lời
if (isset($_POST['reply_submit'])) {
    $id_hotro = $_POST['id_hotro'] ?? null;
    $id_nguoidung = $_SESSION['id_nguoidung'] ?? null; // admin trả lời
    $noi_dung = $_POST['noi_dung'] ?? '';

    if ($id_hotro && $noi_dung) {
        $stmt = $conn->prepare("INSERT INTO tra_loi_ho_tro (id_hotro, id_nguoidung, noi_dung, ngay_tra_loi) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iis", $id_hotro, $id_nguoidung, $noi_dung);

        if ($stmt->execute()) {
            // Cập nhật trạng thái đã trả lời
            $conn->query("UPDATE ho_tro SET trang_thai = 'Đã trả lời' WHERE id_hotro = $id_hotro");

            $_SESSION['message'] = "Trả lời thành công!";
        } else {
            $_SESSION['message'] = "Trả lời thất bại!";
        }
    } else {
        $_SESSION['message'] = "Vui lòng nhập nội dung trả lời!";
    }

    header("Location: tra_loi_ho_tro.php");
    exit;
}

// Lấy danh sách yêu cầu hỗ trợ
$result = $conn->query("SELECT * FROM yeu_cau_ho_tro ORDER BY ngay_tao DESC");
?>


<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Trả lời hỗ trợ</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h3 class="mb-4">Danh sách yêu cầu hỗ trợ</h3>

    <?php if (!empty($_SESSION['message'])): ?>
        <div class="alert alert-info">
            <?= $_SESSION['message']; unset($_SESSION['message']); ?>
        </div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Tiêu đề</th>
                <th>Nội dung</th>
                <th>Trạng thái</th>
                <th>Ngày tạo</th>
                <th>Trả lời</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['ho_ten']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['tieu_de']) ?></td>
                <td><?= nl2br(htmlspecialchars($row['noi_dung'])) ?></td>
                <td><?= htmlspecialchars($row['trang_thai']) ?></td>
                <td><?= $row['ngay_tao'] ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="id_hotro" value="<?= $row['id_hotro'] ?>">
                        <textarea name="noi_dung" class="form-control mb-2" rows="2" required></textarea>
                        <button type="submit" name="reply_submit" class="btn btn-sm btn-success">Gửi trả lời</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
