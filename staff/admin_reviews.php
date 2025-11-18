<?php
session_start();
require_once 'connect.php';
// TODO: kiểm tra quyền admin
if (isset($_POST['act'], $_POST['id'])) {
  $id = (int)$_POST['id'];
  if ($_POST['act']==='approve') $conn->query("UPDATE reviews SET status='approved' WHERE id={$id}");
  if ($_POST['act']==='reject')  $conn->query("UPDATE reviews SET status='rejected' WHERE id={$id}");
  header("Location: admin_reviews.php"); exit;
}
$pending = $conn->query("SELECT * FROM reviews WHERE status='pending' ORDER BY created_at DESC");
?>
<!DOCTYPE html><html lang="vi"><head>
<meta charset="utf-8"><title>Duyệt đánh giá</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="container py-4">
<h3>Đánh giá chờ duyệt</h3>
<table class="table table-bordered">
<thead><tr><th>#</th><th>Điểm</th><th>Bình luận</th><th>Thời gian</th><th>Hành động</th></tr></thead>
<tbody>
<?php while($r=$pending->fetch_assoc()): ?>
<tr>
  <td><?= $r['id'] ?></td>
  <td><?= (int)$r['rating'] ?></td>
  <td><?= nl2br(htmlspecialchars($r['comment'])) ?></td>
  <td><?= $r['created_at'] ?></td>
  <td>
    <form method="POST" class="d-inline">
      <input type="hidden" name="id" value="<?= $r['id'] ?>">
      <button name="act" value="approve" class="btn btn-success btn-sm">Duyệt</button>
      <button name="act" value="reject"  class="btn btn-danger btn-sm">Từ chối</button>
    </form>
  </td>
</tr>
<?php endwhile; ?>
</tbody></table>
</body></html>
