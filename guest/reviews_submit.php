<?php
session_start();
require_once 'connect.php';
require_once 'helpers.php'; // chứa auto_moderate()

$rating  = (int)($_POST['rating'] ?? 0);
$comment = trim($_POST['comment'] ?? '');
$user_id = $_SESSION['user_id'] ?? null;

function auto_moderate($text): bool {
  $bad = ['tục1','tục2','spam link','http://']; // ví dụ
  $lower = mb_strtolower($text, 'UTF-8');
  foreach($bad as $w){
    if (mb_strpos($lower, $w) !== false) return false; // reject
  }
  return true; // pass
}
if ($rating < 1 || $rating > 5) exit("<script>alert('Điểm 1-5');history.back();</script>");

$status = auto_moderate($comment) ? 'approved' : 'pending';
$stmt = $conn->prepare("INSERT INTO reviews (user_id, rating, comment, status) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiss", $user_id, $rating, $comment, $status);
$stmt->execute();

$msg = ($status==='approved') ? 'Đánh giá đã được đăng.' : 'Đánh giá đang chờ duyệt.';
echo "<script>alert('$msg');window.location='reviews.php';</script>";
?>