<?php
include('db.php'); // file kết nối DB

$sql = "SELECT * FROM rooms";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Danh sách phòng</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center mb-4">Danh sách phòng khách sạn</h2>

    <div class="row">
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="upload/<?php echo $row['image']; ?>" class="card-img-top" alt="Hình ảnh phòng">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $row['room_type']; ?></h5>
                        <p class="card-text">Giá: <?php echo number_format($row['price']); ?> VND</p>
                        <p class="card-text">Chi tiết: <?php echo $row['details']; ?></p>
                        <p class="card-text">Trạng thái: 
                            <?php 
                                if ($row['status'] == 'trống') {
                                    echo "<span class='text-success'>Trống</span>";
                                } else {
                                    echo "<span class='text-danger'>Đã đặt</span>";
                                }
                            ?>
                        </p>
                        <a href="booking_form.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">Đặt ngay</a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>
