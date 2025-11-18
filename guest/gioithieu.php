<?php include 'header.php'; ?>

<style>
    .hero-container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 90vh;
        background: linear-gradient(to bottom, #e3f2fd, #ffffff);
        padding: 40px 0;
    }

    .hero-box {
        width: 1000px;
        height: 550px;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 40px 60px rgba(0, 0, 0, 0.2);
        position: relative;
        transition: 0.3s;
    }

    .hero-box:hover {
        transform: translateY(-10px);
        box-shadow: 0 60px 90px rgba(0, 0, 0, 0.25);
    }

    .hero-background {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: brightness(0.9);
    }

    .hero-text {
        position: absolute;
        top: 35%;
        width: 100%;
        text-align: center;
        font-size: 48px;
        font-weight: bold;
        color: white;
        text-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
    }

    .hero-btn {
        position: absolute;
        bottom: 40px;
        left: 50%;
        transform: translateX(-50%);
        border: 2px solid white;
        background: transparent;
        color: white;
        padding: 12px 30px;
        border-radius: 30px;
        cursor: pointer;
        transition: 0.3s ease;
    }

    .hero-btn:hover {
        background: white;
        color: black;
    }
</style>

<div class="hero-container">
    <div class="hero-box">
        <img src="../uploads/resort_background.jpg" alt="Resort Background" class="hero-background">
        <div class="hero-text">Chúng tôi mang đến kỳ nghỉ hoàn hảo cho bạn</div>
        <button class="hero-btn" onclick="window.location.href='lienhe.php'">Liên hệ ngay</button>
    </div>
</div>

<?php include 'footer.php'; ?>
