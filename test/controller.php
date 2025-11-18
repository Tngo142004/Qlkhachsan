<?php
require_once('connect.php');
require_once('model.php');


// Khởi động session 1 lần duy nhất
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Khởi tạo các đối tượng model
$user = new User_DOAN($conn);
$room = new RoomModel();

// ------------------ XỬ LÝ ĐĂNG KÝ ------------------
if (isset($_POST['register_submit'])) {
    $username = $_POST['txtuser'] ?? '';
    $sdt = $_POST['txtsdt'] ?? '';
    $diachi = $_POST['txtdiachi'] ?? '';
    $email = $_POST['txtemail'] ?? '';
    $password = $_POST['txtpass'] ?? '';
    $repass = $_POST['txtrepass'] ?? '';
    $loai = $_POST['txtloai'] ?? 'Nguoi_dung'; // Mặc định là người dùng

    if ($password !== $repass) {
        $error = "Mật khẩu không khớp!";
    } else {
        // Mã hóa mật khẩu
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // Gọi hàm từ controller để thêm người dùng
        $result = $controller->register_user([
            'username' => $username,
            'email' => $email,
            'mat_khau' => $hashed,
            'so_dien_thoai' => $sdt,
            'dia_chi' => $diachi,
            'loai' => $loai,
            'trang_thai' => 'Hoat_dong'
        ]);

        if ($result) {
            $success = "Đăng ký thành công!";
        } else {
            $error = "Đăng ký thất bại! Email hoặc username có thể đã tồn tại.";
        }
    }
}

// ------------------ XỬ LÝ ĐĂNG NHẬP ------------------
if (isset($_POST['login_submit'])) {
    $username = $_POST['txtuser'] ?? '';
    $password = $_POST['txtpass'] ?? '';

    if ($user->login($username, $password)) {
        // Lấy thông tin người dùng
        $stmt = $conn->prepare("SELECT id_nguoidung, username FROM nguoi_dung WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->bind_result($user_id, $username_display);
        $stmt->fetch();
        $stmt->close();

        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $username_display;

        echo "<script>alert('Đăng nhập thành công!'); window.location='admin.php';</script>";
    } else {
        echo "<script>alert('Sai tài khoản hoặc mật khẩu!'); window.location='login.php';</script>";
    }
}

// ------------------ XỬ LÝ ĐĂNG XUẤT ------------------
if (isset($_GET['logout'])) {
    session_destroy();
    echo "<script>alert('Đăng xuất thành công!'); window.location='index.php';</script>";
    exit;
}

// ------------------ XỬ LÝ CẬP NHẬT NGƯỜI DÙNG ------------------
if (isset($_POST['update_user'])) {
    $id       = $_SESSION['user_id'] ?? 0;
    $username = $_POST['username'] ?? '';
    $email    = $_POST['email'] ?? '';
    $sdt      = $_POST['so_dien_thoai'] ?? '';
    $diachi   = $_POST['dia_chi'] ?? '';
    $loai     = $_POST['loai'] ?? '';
    $trangthai = $_POST['trang_thai'] ?? '';

    if ($user->updateUser($id, $username, $email, $sdt, $diachi, $loai, $trangthai)) {
        echo "<script>alert('Cập nhật thành công!'); window.location='ds_user.php';</script>";
    } else {
        echo "<script>alert('Cập nhật thất bại!'); window.history.back();</script>";
    }
}

// ------------------ XỬ LÝ THÊM PHÒNG ------------------
if (isset($_POST['add_room'])) {
    $TenPhong      = $_POST['ten_phong'] ?? '';
    $LoaiPhong     = $_POST['loai_phong'] ?? '';
    $Gia           = floatval($_POST['gia'] ?? 0);
    $MoTa          = $_POST['mo_ta'] ?? '';
    $TrangThai     = $_POST['trang_thai'] ?? 'trống';
    $SoNguoiToiDa  = intval($_POST['so_nguoi_toi_da'] ?? 0);
    $SoGiuong      = intval($_POST['so_giuong'] ?? 0);
    $HinhAnh       = '';

    if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] === 0) {
        $upload_dir = "../uploads/";
        $file_name = basename($_FILES['hinh_anh']['name']);
        $target_path = $upload_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_path, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($imageFileType, $allowed_types)) {
            echo "<script>alert('Định dạng ảnh không hợp lệ!'); window.history.back();</script>";
            exit;
        }

        if ($_FILES['hinh_anh']['size'] > 5 * 1024 * 1024) {
            echo "<script>alert('Ảnh quá lớn. Giới hạn 5MB.'); window.history.back();</script>";
            exit;
        }

        if (move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $target_path)) {
            $HinhAnh = $target_path;
        } else {
            echo "<script>alert('Tải ảnh thất bại.'); window.history.back();</script>";
            exit;
        }
    }

    if ($room->addRoom($TenPhong, $LoaiPhong, $Gia, $HinhAnh, $MoTa, $TrangThai, $SoNguoiToiDa, $SoGiuong)) {
        echo "<script>alert('Thêm phòng thành công!'); window.location='product_select.php';</script>";
    } else {
        echo "<script>alert('Lỗi khi thêm phòng!'); window.location='room_add.php';</script>";
    }
}
