<?php
require_once ('connect.php');

class User_DOAN {
    private $conn;

    public function __construct($connection) {
        $this->conn = $connection;
    }

    // Kiểm tra username đã tồn tại
    public function check_user_exists($username) {
        $stmt = $this->conn->prepare("SELECT id_nguoidung FROM nguoi_dung WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }

    // Cập nhật thông tin người dùng
    public function updateUser($id, $username, $email, $sdt, $diachi, $loai, $trangthai) {
        $sql = "UPDATE nguoi_dung 
                SET username = ?, email = ?, so_dien_thoai = ?, dia_chi = ?, loai = ?, trang_thai = ?, ngay_cap_nhat = NOW() 
                WHERE id_nguoidung = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssssi", $username, $email, $sdt, $diachi, $loai, $trangthai, $id);
        return $stmt->execute();
    }

    // Lấy tất cả user
    public function getalluser() {
        $sql = "SELECT * FROM nguoi_dung";
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Lấy thông tin user theo ID
    public function getUserById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM nguoi_dung WHERE id_nguoidung = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Đăng ký người dùng (mặc định Nguoi_dung)
    public function registerUser($username, $phone, $address, $email, $password) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $loai = 'Nguoi_dung';
        $trangthai = 'Hoat_dong';
        $stmt = $this->conn->prepare("INSERT INTO nguoi_dung (username, so_dien_thoai, dia_chi, email, mat_khau, loai, trang_thai) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $username, $phone, $address, $email, $hashed, $loai, $trangthai);
        return $stmt->execute();
    }

    // Tạo nhân viên (chỉ Admin gọi)
    public function createStaff($username, $phone, $address, $email, $password) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $loai = 'Nhan_vien';
        $trangthai = 'Hoat_dong';
        $stmt = $this->conn->prepare("INSERT INTO nguoi_dung (username, so_dien_thoai, dia_chi, email, mat_khau, loai, trang_thai) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $username, $phone, $address, $email, $hashed, $loai, $trangthai);
        return $stmt->execute();
    }

    // Đăng nhập trả về thông tin user
    public function login($username, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM nguoi_dung WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['mat_khau'])) {
                unset($user['mat_khau']); 
                return $user; // Có đầy đủ 'loai' và 'trang_thai'
            }
        }
        return false;
    }
}

class RoomModel {
    private $conn;

    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }

    public function addRoom($ten_phong, $loai_phong, $gia, $image, $mo_ta, $trang_thai, $so_nguoi_toi_da, $so_giuong) {
        $stmt = $this->conn->prepare("INSERT INTO rooms (ten_phong, loai_phong, gia, hinh_anh, mo_ta, trang_thai, so_nguoi_toi_da, so_giuong)
                                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssisssii", $ten_phong, $loai_phong, $gia, $image, $mo_ta, $trang_thai, $so_nguoi_toi_da, $so_giuong);
        return $stmt->execute();
    }

    public function getAllRooms() {
        $sql = "SELECT * FROM rooms";
        $result = $this->conn->query($sql);
        $rooms = [];
        while ($row = $result->fetch_assoc()) {
            $rooms[] = $row;
        }
        return $rooms;
    }

    public function getrooms($filters = []) {
        $sql = "SELECT * FROM rooms WHERE 1=1";

        if (!empty($filters['loai_phong'])) {
            $loai = $this->conn->real_escape_string($filters['loai_phong']);
            $sql .= " AND loai_phong = '$loai'";
        }

        if (!empty($filters['so_nguoi'])) {
            $nguoi = (int)$filters['so_nguoi'];
            $sql .= " AND so_nguoi_toi_da >= $nguoi";
        }

        if (!empty($filters['so_giuong'])) {
            $giuong = (int)$filters['so_giuong'];
            $sql .= " AND so_giuong = $giuong";
        }

        $result = $this->conn->query($sql);
        $rooms = [];
        while ($row = $result->fetch_assoc()) {
            $rooms[] = $row;
        }
        return $rooms;
    }
}
