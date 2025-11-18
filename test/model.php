<?php
require_once ('connect.php');
class User_DOAN {
    private $conn;

    public function __construct($connection) {
        $this->conn = $connection;
    }

    // Kiểm tra tài khoản đã tồn tại chưa
    public function check_user_exists($username) {
        $stmt = $this->conn->prepare("SELECT id_nguoidung FROM nguoi_dung WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }
    public function updateUser($id, $username, $email, $sdt, $diachi, $loai, $trangthai) {
    $sql = "UPDATE nguoi_dung 
            SET username = ?, email = ?, so_dien_thoai = ?, dia_chi = ?, loai = ?, trang_thai = ?, ngay_cap_nhat = NOW() 
            WHERE id_nguoidung = ?";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([$username, $email, $sdt, $diachi, $loai, $trangthai, $id]);
}
    public function getalluser() {
        $sql = "SELECT * FROM nguoi_dung";
        $result = $this->conn->query($sql);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        return []; // Trả về mảng rỗng nếu không có dữ liệu
    }
    // Lấy thông tin người dùng theo ID
    public function getUserById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM nguoi_dung WHERE id_nguoidung = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Đăng ký người dùng mới
    public function register($username, $phone, $address, $email, $password) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO nguoi_dung (username, so_dien_thoai, dia_chi, email, mat_khau) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $username, $phone, $address, $email, $hashed);
        return $stmt->execute();
    }

    // Đăng nhập
    public function login($username, $password) {
    $stmt = $this->conn->prepare("SELECT id_nguoidung, username, mat_khau, loai, trang_thai FROM nguoi_dung WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['mat_khau'])) {
            // Đăng nhập thành công, trả về thông tin người dùng (trừ mật khẩu)
            unset($user['mat_khau']); 
            return $user;
        }
    }

    // Sai mật khẩu hoặc không tìm thấy người dùng
    return false;
}

}
class RoomModel {
    private $conn;

    public function __construct() {
        global $conn; // dùng biến kết nối chung
        $this->conn = $conn;
    }

   public function addRoom($ten_phong, $loai_phong, $gia, $image, $mo_ta, $trang_thai, $so_nguoi_toi_da, $so_giuong) {
    $stmt = $this->conn->prepare("INSERT INTO rooms (ten_phong, loai_phong, gia, hinh_anh, mo_ta, trang_thai, so_nguoi_toi_da, so_giuong)
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)"); // thiếu dấu ? ở bản cũ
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
public function datPhong($room_id, $user_id, $ngay_nhan, $ngay_tra) {
    $sql = "INSERT INTO dat_phong (id_phong, id_khach_hang, ngay_nhan, ngay_tra, trang_thai)
            VALUES (?, ?, ?, ?, 'Chờ xác nhận')";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([$room_id, $user_id, $ngay_nhan, $ngay_tra]);
}



    
    
}
