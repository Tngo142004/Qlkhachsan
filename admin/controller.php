<?php
require_once('connect.php');
require_once('model.php');

// Khởi động session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Khởi tạo model
$userModel = new User_DOAN($conn);
$roomModel = new RoomModel();

// ------------------ ĐĂNG KÝ NGƯỜI DÙNG ------------------
if (isset($_POST['register_submit'])) {
    $username = trim($_POST['txtuser'] ?? '');
    $sdt = trim($_POST['txtsdt'] ?? '');
    $diachi = trim($_POST['txtdiachi'] ?? '');
    $email = trim($_POST['txtemail'] ?? '');
    $password = $_POST['txtpass'] ?? '';
    $repass = $_POST['txtrepass'] ?? '';

    if ($password !== $repass) {
        echo "<script>alert('Mật khẩu không khớp!'); window.history.back();</script>";
        exit;
    }

    if ($userModel->check_user_exists($username)) {
        echo "<script>alert('Tên đăng nhập đã tồn tại!'); window.history.back();</script>";
        exit;
    }

    if ($userModel->registerUser($username, $sdt, $diachi, $email, $password)) {
        echo "<script>alert('Đăng ký thành công!'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Đăng ký thất bại!'); window.history.back();</script>";
    }
}

// ------------------ ĐĂNG NHẬP PHÂN QUYỀN ------------------
if (isset($_POST['login_submit'])) {
    $username = trim($_POST['txtuser'] ?? '');
    $password = $_POST['txtpass'] ?? '';

    $loginUser = $userModel->login($username, $password);

    if ($loginUser) {
        if ($loginUser['trang_thai'] !== 'Hoat_dong') {
            echo "<script>alert('Tài khoản bị khóa!'); window.location='login.php';</script>";
            exit;
        }

        $_SESSION['user_id'] = $loginUser['id_nguoidung'];
        $_SESSION['username'] = $loginUser['username'];
        $_SESSION['user_role'] = $loginUser['loai'];

        if ($loginUser['loai'] === 'Admin') {
            header("Location: admin_dashboard.php");
        } elseif ($loginUser['loai'] === 'Nhan_vien') {
            header("Location:../staff/staff_dashboard.php");
        } else {
            header("Location: user_dashboard.php");
        }
        exit;
    } else {
        echo "<script>alert('Sai tài khoản hoặc mật khẩu!'); window.location='login.php';</script>";
    }
}

// ------------------ ADMIN TẠO NHÂN VIÊN ------------------
if (isset($_POST['create_staff']) && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'Admin') {
    $username = trim($_POST['username'] ?? '');
    $sdt = trim($_POST['so_dien_thoai'] ?? '');
    $diachi = trim($_POST['dia_chi'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($userModel->check_user_exists($username)) {
        echo "<script>alert('Tên đăng nhập đã tồn tại!'); window.history.back();</script>";
        exit;
    }

    if ($userModel->createStaff($username, $sdt, $diachi, $email, $password)) {
        echo "<script>alert('Tạo nhân viên thành công!'); window.location='staff_list.php';</script>";
    } else {
        echo "<script>alert('Tạo nhân viên thất bại!'); window.history.back();</script>";
    }
}

// ------------------ CẬP NHẬT THÔNG TIN USER ------------------
if (isset($_POST['update_user'])) {
    $id = intval($_POST['id_nguoidung'] ?? 0);
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sdt = trim($_POST['so_dien_thoai'] ?? '');
    $diachi = trim($_POST['dia_chi'] ?? '');
    $loai = $_POST['loai'] ?? '';
    $trangthai = $_POST['trang_thai'] ?? '';

    if ($userModel->updateUser($id, $username, $email, $sdt, $diachi, $loai, $trangthai)) {
        echo "<script>alert('Cập nhật thành công!'); window.location='ds_user.php';</script>";
    } else {
        echo "<script>alert('Cập nhật thất bại!'); window.history.back();</script>";
    }
}

// ------------------ THÊM PHÒNG ------------------
if (isset($_POST['add_room'])) {
    $TenPhong = trim($_POST['ten_phong'] ?? '');
    $LoaiPhong = $_POST['loai_phong'] ?? '';
    $Gia = floatval($_POST['gia'] ?? 0);
    $MoTa = $_POST['mo_ta'] ?? '';
    $TrangThai = $_POST['trang_thai'] ?? 'Trống';
    $SoNguoiToiDa = intval($_POST['so_nguoi_toi_da'] ?? 1);
    $SoGiuong = intval($_POST['so_giuong'] ?? 1);
    $HinhAnh = '';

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
            $HinhAnh = $file_name; // Lưu tên file thay vì đường dẫn tuyệt đối
        } else {
            echo "<script>alert('Tải ảnh thất bại.'); window.history.back();</script>";
            exit;
        }
    }

    if ($roomModel->addRoom($TenPhong, $LoaiPhong, $Gia, $HinhAnh, $MoTa, $TrangThai, $SoNguoiToiDa, $SoGiuong)) {
        echo "<script>alert('Thêm phòng thành công!'); window.location='product_select.php';</script>";
    } else {
        echo "<script>alert('Lỗi khi thêm phòng!'); window.location='room_add.php';</script>";
    }
}

// ------------------ ĐĂNG XUẤT ------------------
if (isset($_GET['logout'])) {
    session_destroy();
    echo "<script>alert('Đăng xuất thành công!'); window.location='index.php';</script>";
    exit;
}

//them nhan vien
if (isset($_POST['add_staff'])) {
    $username = $_POST['username'] ?? '';
    $email    = $_POST['email'] ?? '';
    $phone    = $_POST['phone'] ?? '';
    $province = $_POST['province'] ?? '';
    $address_detail = $_POST['address_detail'] ?? '';
    $address  = $province . ' - ' . $address_detail;
    $password = $_POST['password'] ?? '';
    $hashed   = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO nguoi_dung (username, email, so_dien_thoai, dia_chi, mat_khau, loai, trang_thai, ngay_tao) VALUES (?, ?, ?, ?, ?, 'Nhan_vien', 'Hoat_dong', NOW())");
    $stmt->bind_param("sssss", $username, $email, $phone, $address, $hashed);
    
    if ($stmt->execute()) {
        echo "<script>alert('Thêm nhân viên thành công!'); window.location='admin_dashboard.php?page=staff_list';</script>";
    } else {
        echo "<script>alert('Lỗi khi thêm nhân viên!');</script>";
    }
}
?>
