<?php
// guest/help.php
require_once __DIR__ . '/helpers.php';

?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Trợ giúp - Aurora Hotel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <!-- <link rel="stylesheet" href="css/footer.css" type="text/css"> -->
  <style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #fff;
    color: #333;
  }
  /* Navbar gradient hồng nhẹ */
.navbar {
  background: linear-gradient(90deg, #fce4ec, #ffffff);
  border-bottom: none;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}
 .navbar-brand img {
  /* background: #ffe4ec; */
  /* background: #f3e5f5; */
  /* background: #f5f5f5; */
  background: linear-gradient(135deg, #ffffff, #ffe4ec); 
  /* background: #fffaf0; */
  border-radius: 50%;
  padding: 4px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.15);
  border: 2px solid #ff4081;
}

  .navbar-brand img {
  height: 50px;  
  width: 50px;   
  object-fit: contain; /* tránh méo */
  margin-right: 8px;   /* khoảng cách giữa logo và chữ */
  vertical-align: middle;
}

.navbar-brand strong {
  background: linear-gradient(45deg, #ec407a, #d81b60);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.navbar-nav .nav-link {
  color: #444;
  transition: all 0.3s ease;
}

.navbar-nav .nav-link:hover,
.navbar-nav .nav-link.active {
  color: #d81b60;
  font-weight: 500;
}

.btn-primary {
  background-color: #ec407a;
  border-color: #ec407a;
}

.btn-outline-primary {
  color: #ec407a;
  border-color: #ec407a;
}

.btn-outline-primary:hover {
  background-color: #ec407a;
  color: #fff;
}


  h1 {
    margin: 30px 0 20px;
    font-size: 28px;
    color: #d63384;
    font-weight: bold;
    text-align: center;
  }

  /* FAQ item */
  .faq-item {
    margin-bottom: 15px;
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #f3c6dc;
    box-shadow: 0 4px 8px rgba(214, 51, 132, 0.15);
    transition: all 0.3s ease;
  }
  .faq-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 12px rgba(214, 51, 132, 0.25);
  }
  .faq-item h3 {
    margin: 0;
    padding: 15px 20px;
    font-size: 18px;
    background: linear-gradient(135deg, #d63384, #f06292);
    color: #fff;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: background 0.3s;
  }
  .faq-item h3:hover {
    background: linear-gradient(135deg, #b82b6e, #e91e63);
  }
  .faq-item p {
    display: none;
    padding: 15px 20px;
    line-height: 1.6;
    background: #fff;
    color: #444;
  }
  .faq-item.active p {
    display: block;
    animation: fadeIn 0.3s ease;
  }
  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
  }
  .faq-item h3 span {
    font-weight: bold;
    font-size: 20px;
  }

  /* Contact box */
  .contact-box {
    margin-top: 30px;
    padding: 20px;
    background: #fef0f6;
    border-left: 6px solid #d63384;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(214, 51, 132, 0.15);
  }
  .contact-box h3 {
    margin-top: 0;
    color: #d63384;
    font-weight: bold;
  }
  .contact-box a {
    color: #d63384;
    text-decoration: none;
    font-weight: bold;
  }
  .contact-box a:hover {
    text-decoration: underline;
  }
  .footer-decor {
  position: relative; /* quan trọng: để con absolute bám theo footer */
}

.footer-decor .icon {
  position: absolute;
  width: 30px;
  height: 30px;
}
 /* Footer */
footer {
  background: #f8f9fa; /* xám nhạt */
  padding-top: 40px;
  padding-bottom: 20px;
  margin-top: 50px;
  border-top: 1px solid #ddd;
  color: #333;
}

footer h6 {
  font-weight: 600;
  margin-bottom: 15px;
  color: #444;
}

footer a {
  text-decoration: none;
  color: #555;
}

footer a:hover {
  color: #e91e63;
}

.social-icons a {
  margin-left: 15px;
  color: #555;
  font-size: 18px;
  transition: color 0.3s;
}

.social-icons a:hover {
  color: #e91e63;
}


.icon1 {
  left: 50px;
  top: 10px;
}
.icon2 {
  right: 100px;
  bottom: 20px;
}
.icon3 {
  left: 200px;
  bottom: 5px;
}
  
</style>

</head>
<body>
  <?php include __DIR__ . '/nav.php'; ?>
  <header>🌸 Aurora Hotel - Trợ giúp</header>
  <div class="container">
    <h1>❓ Câu hỏi thường gặp</h1>

    <div class="faq-item">
      <h3 onclick="toggleFaq(this)">👉 Làm sao để đặt phòng? <span>+</span></h3>
      <p>Bạn chọn ngày nhận phòng, ngày trả phòng, loại phòng rồi nhấn <b>Tìm</b>. Sau đó, làm theo hướng dẫn để hoàn tất đặt phòng.</p>
    </div>

    <div class="faq-item">
      <h3 onclick="toggleFaq(this)">👉 Tôi có thể hủy đặt phòng không? <span>+</span></h3>
      <p>Bạn có thể vào mục <b>Đơn đặt của tôi</b> và chọn <b>Hủy</b> nếu phòng chưa được xác nhận.</p>
    </div>

    <div class="faq-item">
      <h3 onclick="toggleFaq(this)">👉 Tôi liên hệ với khách sạn bằng cách nào? <span>+</span></h3>
      <p>Bạn có thể vào mục <a href="contact.php">Liên hệ chúng tôi</a> hoặc gọi hotline: <b>0123 456 789</b>.</p>
    </div>

    <div class="contact-box">
      <h3>📞 Cần hỗ trợ thêm?</h3>
      <p>Đừng ngần ngại liên hệ với chúng tôi qua:</p>
      <ul>
        <li>Hotline: <b>0123 456 789</b></li>
        <li>Email: <a href="mailto:support@aurorahotel.vn">support@aurorahotel.vn</a></li>
        <li>Trang <a href="contact.php">Liên hệ chúng tôi</a></li>
      </ul>
    </div>
  </div>
  <script>
document.querySelectorAll('.faq-question').forEach(item => {
  item.addEventListener('click', () => {
    item.parentElement.classList.toggle('active');
  });
});
</script>
  <script>
    function toggleFaq(el) {
      const item = el.parentElement;
      item.classList.toggle("active");
      const sign = el.querySelector("span");
      sign.textContent = item.classList.contains("active") ? "−" : "+";
    }
  </script>
  
  <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
