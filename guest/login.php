<?php
session_start();
require_once('controller.php');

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
            header("Location: rooms.php");
        }
        exit;
    } else {
        echo "<script>alert('Sai tài khoản hoặc mật khẩu!'); window.location='login.php';</script>";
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
    <link rel="stylesheet" type="text/css" href="../css/auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background-image: url('../uploads/banner_contact.jpg');
    /* Thay đổi đường dẫn ảnh nếu cần */
    background-size: cover; /* Đảm bảo ảnh phủ hết toàn bộ nền */
    background-position: center; /* Căn giữa ảnh */
    background-repeat: no-repeat; /* Không lặp ảnh */
}
    </style>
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
                <div class="forgot-pass"><a href="quenmatkhau.php">Forgot Password?</a></div>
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
            <input type="text" name="txtuser" placeholder="Tên tài khoản" required>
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
