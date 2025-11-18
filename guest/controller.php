<?php
require_once('connect.php');
require_once('model.php');


// Khởi động session 1 lần duy nhất
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Khởi tạo các đối tượng model
$user = new User_DOAN($conn);
$roomModel = new RoomModel($conn); // truyền $conn vào đây

// ------------------ XỬ LÝ ĐĂNG KÝ ------------------
if (isset($_POST['register_submit'])) {
    $username = $_POST['txtuser'] ?? '';
    $phone    = $_POST['txtsdt'] ?? '';
    $address  = $_POST['txtdiachi'] ?? '';
    $email    = $_POST['txtemail'] ?? '';
    $password = $_POST['txtpass'] ?? '';
    $repass   = $_POST['txtrepass'] ?? '';

    if ($password !== $repass) {
        echo "<script>alert('Mật khẩu không khớp!'); window.location='index.php';</script>";
        exit;
    }

    if ($user->check_user_exists($username)) {
        echo "<script>alert('Tên tài khoản đã tồn tại!'); window.location='login.php';</script>";
        exit;
    }

    if ($user->register($username, $phone, $address, $email, $password)) {
        echo "<script>alert('Đăng ký thành công!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Đăng ký thất bại!'); window.location='login.php';</script>";
    }
}

// ------------------ XỬ LÝ ĐĂNG NHẬP ------------------
if (isset($_POST['login_submit'])) {
    $username = $_POST['txtuser'] ?? '';
    $password = $_POST['txtpass'] ?? '';

    // Kiểm tra đăng nhập
    $stmt = $conn->prepare("SELECT id_nguoidung, username, loai, trang_thai, mat_khau 
                            FROM nguoi_dung WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $userData = $result->fetch_assoc();
    $stmt->close();

    // Nếu tồn tại user và mật khẩu đúng
    if ($userData && password_verify($password, $userData['mat_khau'])) {

        // Kiểm tra trạng thái tài khoản
        if ($userData['trang_thai'] !== 'Hoat_dong') {
            echo "<script>alert('Tài khoản đã bị khóa!'); window.location='login.php';</script>";
            exit;
        }

        // Lưu session
        $_SESSION['user_id'] = $userData['id_nguoidung'];
        $_SESSION['username'] = $userData['username'];
        $_SESSION['user_role'] = $userData['loai'];

        // Điều hướng theo loại tài khoản
        if ($userData['loai'] === 'Admin') {
            header("Location: admin_dashboard.php");
        } elseif ($userData['loai'] === 'Nhan_vien') {
            header("Location: /Qlkhachsan/staff/staff_dashboard.php");
        } else {
            header("Location: rooms.php");
        }
        exit;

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
// ------------------ Liên hệ------------------
if (isset($_POST['contact_submit'])) {
    $id_nguoidung = $_SESSION['id_nguoidung'] ?? null; // nếu có đăng nhập thì lưu, không thì NULL
    $ho_ten   = $_POST['ho_ten'] ?? '';
    $email    = $_POST['email'] ?? '';
    $tieu_de  = $_POST['tieu_de'] ?? '';
    $noi_dung = $_POST['noi_dung'] ?? '';

    if ($ho_ten && $email && $tieu_de && $noi_dung) {
        $contactModel = new Contact($conn);
        if ($contactModel->addContact($ho_ten, $email, $tieu_de, $noi_dung)) {
            echo "<script>alert('Gửi yêu cầu thành công!'); window.location='../views/contact_form.php';</script>";
        } else {
            echo "<script>alert('Gửi yêu cầu thất bại!'); window.location='../views/contact_form.php';</script>";
        }
    }
}
