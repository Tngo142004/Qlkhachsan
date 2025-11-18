<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php';

function make_mailer(): PHPMailer {
    $mail = new PHPMailer(true);
    // SMTP Gmail
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'hotel.main@gmail.com'; // đổi
    $mail->Password = 'APP_PASSWORD_HERE';    // dùng App Password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->CharSet = 'UTF-8';
    $mail->setFrom('hotel.main@gmail.com', 'Aurora Hotel');
    return $mail;
}
