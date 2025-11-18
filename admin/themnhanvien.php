<?php
require_once 'connect.php';
require_once 'model.php';
require_once 'controller.php';

?>

<!-- CSS Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
  <div class="card shadow-lg rounded-3">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0">➕ Thêm nhân viên</h4>
    </div>
    <div class="card-body">
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Tên nhân viên</label>
          <input type="text" name="username" class="form-control" placeholder="Nhập tên nhân viên" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" placeholder="Nhập email" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Số điện thoại</label>
          <input type="text" name="phone" class="form-control" placeholder="Nhập số điện thoại" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Địa chỉ</label>
          <div class="input-group">
              <select name="province" class="form-select" required>
                  <option value="">-- Tỉnh/Thành --</option>
                  <option value="Hà Nội">Hà Nội</option>
                  <option value="TP Hồ Chí Minh">TP Hồ Chí Minh</option>
                  <option value="Đà Nẵng">Đà Nẵng</option>
              </select>
              <input type="text" name="address_detail" class="form-control" placeholder="Số nhà, đường..." required>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Mật khẩu</label>
          <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu" required>
        </div>
        <div class="d-flex justify-content-end">
          <button type="submit" name="add_staff" class="btn btn-success px-4">Thêm nhân viên</button>
        </div>
      </form>
    </div>
  </div>
</div>
