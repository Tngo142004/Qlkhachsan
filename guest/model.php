<?php
require_once('connect.php');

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

    // Cập nhật người dùng
    public function updateUser($id, $username, $email, $sdt, $diachi, $loai, $trangthai) {
        $stmt = $this->conn->prepare("UPDATE nguoi_dung 
            SET username = ?, email = ?, so_dien_thoai = ?, dia_chi = ?, loai = ?, trang_thai = ?, ngay_cap_nhat = NOW()
            WHERE id_nguoidung = ?");
        $stmt->bind_param("ssssssi", $username, $email, $sdt, $diachi, $loai, $trangthai, $id);
        return $stmt->execute();
    }

    // Lấy toàn bộ người dùng
    public function getAllUser() {
        $result = $this->conn->query("SELECT * FROM nguoi_dung");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Lấy thông tin người dùng theo ID
    public function getUserById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM nguoi_dung WHERE id_nguoidung = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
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
        $stmt = $this->conn->prepare("SELECT mat_khau FROM nguoi_dung WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->bind_result($hashed);
        if ($stmt->fetch()) {
            return password_verify($password, $hashed);
        }
        return false;
    }
}

class RoomModel {
    private $conn;

    public function __construct($connection) {
        $this->conn = $connection;
    }

    // Thêm phòng mới
    public function addRoom($ten_phong, $loai_phong, $gia, $image, $mo_ta, $trang_thai, $so_nguoi_toi_da, $so_giuong) {
        $stmt = $this->conn->prepare("INSERT INTO phong (ten_phong, loai_phong, gia, hinh_anh, mo_ta, trang_thai, so_nguoi_toi_da, so_giuong)
                                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssisssii", $ten_phong, $loai_phong, $gia, $image, $mo_ta, $trang_thai, $so_nguoi_toi_da, $so_giuong);
        return $stmt->execute();
    }

    // Lấy tất cả phòng
    public function getAllRooms() {
        $result = $this->conn->query("SELECT * FROM rooms");
        $rooms = [];
        while ($row = $result->fetch_assoc()) {
            $rooms[] = $row;
        }
        return $rooms;
    }

    // Lọc phòng theo tiêu chí
    public function getRooms($filters = []) {
        $sql = "SELECT * FROM rooms WHERE trang_thai = 'trống'";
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
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rooms[] = $row;
            }
        }
        return $rooms;
    }

    // Đặt phòng
    public function datPhong($room_id, $user_id, $ngay_nhan, $ngay_tra) {
        $stmt = $this->conn->prepare("INSERT INTO dat_phong (id_phong, id_nguoidung, ngay_nhan, ngay_tra, trang_thai)
                                      VALUES (?, ?, ?, ?, 'Chờ xác nhận')");
        $stmt->bind_param("iiss", $room_id, $user_id, $ngay_nhan, $ngay_tra);
        return $stmt->execute();
    }

    // Lấy thông tin phòng theo ID
    public function getRoomById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM rooms WHERE id_phong = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
   

  public function getRoomsPaginated($filters, $limit, $offset): array {
        $sql = "SELECT * FROM rooms WHERE 1=1";
        // thêm điều kiện filters...
        $sql .= " LIMIT $limit OFFSET $offset";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    // Lấy danh sách đặt phòng của người dùng
    public function getBookingsByUser($user_id) {
        $stmt = $this->conn->prepare("
            SELECT p.ten_phong, p.loai_phong, d.ngay_nhan, d.ngay_tra, d.trang_thai
            FROM dat_phong d
            JOIN rooms p ON d.id_phong = p.id_phong
            WHERE d.id_nguoidung = ?
            ORDER BY d.ngay_nhan DESC
        ");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
     public function countRooms($filters = []): int {
    $sql = "SELECT COUNT(*) as total FROM rooms WHERE 1=1";

    if (!empty($filters['loai_phong'])) {
        $sql .= " AND loai_phong = '" . $this->conn->real_escape_string($filters['loai_phong']) . "'";
    }

    if (!empty($filters['so_nguoi'])) {
        $sql .= " AND so_nguoi_toi_da >= " . (int)$filters['so_nguoi'];
    }

    if (!empty($filters['so_giuong'])) {
        $sql .= " AND so_giuong = " . (int)$filters['so_giuong'];
    }

    $result = $this->conn->query($sql);
    $row = $result->fetch_assoc();

    return (int)$row['total'];
}

}


    

//lien he
class Contact {
    private $conn;

    public function __construct($connection) {
        $this->conn = $connection;
    }
    public function addContact($ho_ten, $email, $tieu_de, $noi_dung) {
    $stmt = $this->conn->prepare("INSERT INTO yeu_cau_ho_tro (id_nguoidung, ho_ten, email, tieu_de, noi_dung, trang_thai, ngay_tao) VALUES (?, ?, ?, ?, ?, 'Chưa trả lời', NOW())");
    $stmt->bind_param("issss", $_SESSION['id_nguoidung'], $ho_ten, $email, $tieu_de, $noi_dung);
    return $stmt->execute();
}


}

