<?php
session_start();
require_once('controller.php');

if (isset($_POST['login_submit'])) {
    $username = $_POST['txtuser'] ?? '';
    $password = $_POST['txtpass'] ?? '';

    // Gọi hàm đăng nhập (đã sửa trước đó để trả về mảng người dùng nếu đúng)
    $user = $controller->login_admin($username, $password);

   if ($user) {
    if ($user['trang_thai'] === 'Hoat_dong') {
        // Lưu session
        $_SESSION['user_id'] = $user['id_nguoidung'];
        $_SESSION['user_name'] = $user['username'];
        $_SESSION['user_role'] = $user['loai'];

        // Phân quyền điều hướng
        switch ($user['loai']) {
            case 'Admin':
                header("Location: admin_dashboard.php");
                break;
            case 'Nhan_vien':
                header("Location: staff_dashboard.php");
                break;
            case 'Nguoi_dung':
                header("Location: rooms.php");
                break;
            default:
                $error = "Loại tài khoản không hợp lệ.";
        }
        exit();
    } else {
        $error = "Tài khoản của bạn đang bị khóa.";
    }
} else {
    $error = "Tài khoản hoặc mật khẩu không đúng!";
}

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animated Login & Registration Form</title>
    <link rel="stylesheet" href="../css/auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>
    <div class="wrapper">
        <img src="../uploads/img.png" alt="">
        <h2 class="text-right">Welcome</h2>

        <!-- LOGIN FORM -->
        <div class="form-wrapper login">
            <form method="post" action="">
                <h2>Login</h2>
                <div class="input-box">
                    <span class="icon"><ion-icon name="mail"></ion-icon></span>
                    <input type="text" name="txtuser" placeholder="Username" required>
                </div>
                <div class="input-box">
                    <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
                    <input type="password" name="txtpass" placeholder="Password" required>
                </div>
                <div class="forgot-pass"><a href="#">Forgot Password?</a></div>
                <button type="submit" name="login_submit">Login</button>
                <div class="sign-link">
                    <p>Don't have an account? <a href="#" onclick="registerActive()">Register</a></p>
                </div>
            </form>
        </div>

        
        <!-- REGISTER FORM -->
<div class="form-wrapper register">
    <form method="post" action="">
        <h2>Đăng ký tài khoản</h2>

        <div class="input-box">
            <span class="icon"><ion-icon name="person"></ion-icon></span>
            <input type="text" name="txtuser" placeholder="Họ và tên" required>
        </div>

        <div class="input-box">
            <span class="icon"><ion-icon name="call"></ion-icon></span>
            <input type="text" name="txtsdt" placeholder="Số điện thoại" required>
        </div>

        <div class="input-box">
            <span class="icon"><ion-icon name="home"></ion-icon></span>
            <input type="text" name="txtdiachi" placeholder="Địa chỉ" required>
        </div>

        <div class="input-box">
            <span class="icon"><ion-icon name="mail"></ion-icon></span>
            <input type="email" name="txtemail" placeholder="Email" required>
        </div>

        <div class="input-box">
            <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
            <input type="password" name="txtpass" placeholder="Mật khẩu" required>
        </div>

        <div class="input-box">
            <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
            <input type="password" name="txtrepass" placeholder="Nhập lại mật khẩu" required>
        </div>
        <div class="input-box">
    <span class="icon"><ion-icon nam    e="people"></ion-icon></span>
    <select name="txtloai" required>
        <option value="" disabled selected>Chọn loại tài khoản</option>
        <option value="Admin">Admin</option>
        <option value="Nguoi_dung">Người dùng</option>
    </select>
</div>

        <button type="submit" name="register_submit">Đăng ký</button>

        <div class="sign-link">
            <p>Đã có tài khoản? <a href="#" onclick="loginActive()">Đăng nhập</a></p>
        </div>
    </form>
</div>


    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <script src="../js/scripts.js"></script>
</body>
</html>
