<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'connect.php'; // file kết nối DB

// Kiểm tra quyền nhân viên hoặc admin
if (!isset($_SESSION['user_role']) || !in_array($_SESSION['user_role'], ['Nhan_vien', 'Admin'])) {
    echo "<script>alert('Bạn không có quyền truy cập!'); window.location='../admin/login.php';</script>";
    exit;
}

// Lấy dữ liệu doanh thu
$sql = "
    SELECT 
        dp.id_datphong,
        nd.username,
        r.ten_phong,
        r.loai_phong,
        r.gia,
        dp.ngay_nhan,
        dp.ngay_tra,
        dp.trang_thai,
        DATEDIFF(dp.ngay_tra, dp.ngay_nhan) AS so_ngay,
        (DATEDIFF(dp.ngay_tra, dp.ngay_nhan) * r.gia) AS tong_tien
    FROM dat_phong dp
    INNER JOIN rooms r ON dp.id_phong = r.id_phong
    INNER JOIN nguoi_dung nd ON dp.id_nguoidung = nd.id_nguoidung
    WHERE dp.trang_thai = 'Da_duyet'
    ORDER BY dp.ngay_nhan DESC
";

$result = $conn->query($sql);

// Tính tổng doanh thu và gom dữ liệu cho biểu đồ
$tong_doanh_thu = 0;
$rows = [];
$doanh_thu_theo_phong = [];
$doanh_thu_theo_loai = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $tong_doanh_thu += $row['tong_tien'];
        $rows[] = $row;

        // Doanh thu theo phòng
        $doanh_thu_theo_phong[$row['ten_phong']] = ($doanh_thu_theo_phong[$row['ten_phong']] ?? 0) + $row['tong_tien'];

        // Doanh thu theo loại phòng
        $doanh_thu_theo_loai[$row['loai_phong']] = ($doanh_thu_theo_loai[$row['loai_phong']] ?? 0) + $row['tong_tien'];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Doanh thu khách sạn</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: #f5f7fa; font-family: Arial, sans-serif; }
        .header { background: linear-gradient(90deg,#007bff,#00c6ff); color: white; padding: 15px; text-align: center; font-weight: bold; }
        h1, h2 { color: #333; text-align: center; margin: 20px 0; }
        .card { margin-top: 20px; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        .card-header { font-weight: bold; font-size: 18px; background: #007bff; color: white; }
        .total-box { background: #28a745; color: white; font-size: 20px; padding: 15px; border-radius: 8px; margin: 15px 0; text-align: center; }
        th { text-align: center; }
        td { text-align: center; }
    </style>
</head>
<body>
    <div class="header">📊 Doanh thu khách sạn</div>
    <div class="container">

        <!-- Phần 1: Bảng doanh thu -->
        <div class="card">
            <div class="card-header">Danh sách đặt phòng đã duyệt</div>
            <div class="card-body">
                <div class="total-box">
                    Tổng doanh thu: <b><?php echo number_format($tong_doanh_thu, 0, ',', '.'); ?> VND</b>
                </div>

                <table class="table table-bordered table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Khách hàng</th>
                            <th>Phòng</th>
                            <th>Loại phòng</th>
                            <th>Giá/ngày</th>
                            <th>Ngày nhận</th>
                            <th>Ngày trả</th>
                            <th>Số ngày</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($rows)): ?>
                            <?php foreach ($rows as $r): ?>
                                <tr>
                                    <td><?php echo $r['id_datphong']; ?></td>
                                    <td><?php echo $r['username']; ?></td>
                                    <td><?php echo $r['ten_phong']; ?></td>
                                    <td><?php echo $r['loai_phong']; ?></td>
                                    <td><?php echo number_format($r['gia'], 0, ',', '.'); ?> VND</td>
                                    <td><?php echo $r['ngay_nhan']; ?></td>
                                    <td><?php echo $r['ngay_tra']; ?></td>
                                    <td><?php echo $r['so_ngay']; ?></td>
                                    <td><b><?php echo number_format($r['tong_tien'], 0, ',', '.'); ?> VND</b></td>
                                    <td><span class="badge bg-success"><?php echo $r['trang_thai']; ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="10">Chưa có dữ liệu doanh thu</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Phần 2: Biểu đồ -->
        <div class="card">
            <div class="card-header">Phân tích doanh thu bằng biểu đồ</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <h5 class="text-center">📊 Doanh thu theo từng phòng</h5>
                        <canvas id="barChart"></canvas>
                    </div>
                    <div class="col-md-6 mb-4">
    <h5 class="text-center">🥧 Tỷ lệ doanh thu theo loại phòng</h5>
    <div style="max-width:400px; margin:auto;">
        <canvas id="pieChart" height="300"></canvas>
    </div>
</div>
                </div>
            </div>
        </div>

    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    // Doanh thu theo phòng (biểu đồ cột)
    const barCtx = document.getElementById('barChart').getContext('2d');
    new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_keys($doanh_thu_theo_phong)); ?>,
            datasets: [{
                label: 'Doanh thu (VND)',
                data: <?php echo json_encode(array_values($doanh_thu_theo_phong)); ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString() + ' VND';
                        }
                    }
                }
            }
        }
    });

    // Doanh thu theo loại phòng (biểu đồ tròn)
    const pieCtx = document.getElementById('pieChart').getContext('2d');
new Chart(pieCtx, {
    type: 'pie',
    data: {
        labels: <?php echo json_encode(array_keys($doanh_thu_theo_loai)); ?>,
        datasets: [{
            data: <?php echo json_encode(array_values($doanh_thu_theo_loai)); ?>,
            backgroundColor: [
                '#007bff', '#28a745', '#ffc107', '#dc3545', '#17a2b8'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false   // Cho phép thu nhỏ canvas
    }
});

    </script>
</body>
</html>
